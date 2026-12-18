<?php

namespace App\Services;

use App\Models\Allocation;
use App\Models\SavingsMovement;
use App\Models\Transfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferAllocationService
{
    /**
     * Buat transfer baru, sweep sisa periode sebelumnya, dan alokasikan dana.
     */
    public function createTransfer(string $transferDate, int $amount, ?string $note = null): Transfer
    {
        return DB::transaction(function () use ($transferDate, $amount, $note) {
            $previousTransfer = $this->latestTransfer();

            if ($previousTransfer) {
                $this->sweepPreviousTransfer($previousTransfer);
            }

            $transfer = Transfer::create([
                'transfer_date' => $transferDate,
                'amount' => $amount,
                'note' => $note,
            ]);

            $allocations = $this->calculateAllocations($amount);

            foreach ($allocations as $category => $allocatedAmount) {
                Allocation::create([
                    'transfer_id' => $transfer->id,
                    'category' => $category,
                    'allocated_amount' => $allocatedAmount,
                    'swept_out_amount' => 0,
                ]);
            }

            $this->recordAllocationSavingsMovements($transfer, $amount);

            return $transfer;
        });
    }

    public function latestTransfer(): ?Transfer
    {
        return Transfer::query()
            ->orderByDesc('transfer_date')
            ->orderByDesc('id')
            ->first();
    }

    public function isLatestTransfer(Transfer $transfer): bool
    {
        $latest = $this->latestTransfer();

        return $latest !== null && $latest->id === $transfer->id;
    }

    public function updateLatestTransfer(Transfer $transfer, string $transferDate, int $amount, ?string $note = null): Transfer
    {
        return DB::transaction(function () use ($transfer, $transferDate, $amount, $note) {
            $transfer->update([
                'transfer_date' => $transferDate,
                'amount' => $amount,
                'note' => $note,
            ]);

            $allocations = $this->calculateAllocations($amount);

            foreach ($allocations as $category => $allocatedAmount) {
                $allocation = $transfer->allocations()->firstOrCreate(
                    ['category' => $category],
                    ['allocated_amount' => $allocatedAmount, 'swept_out_amount' => 0]
                );

                $spent = (int) $allocation->transactions()->sum('amount');
                $remaining = $allocatedAmount - $allocation->swept_out_amount - $spent;

                if ($remaining < 0) {
                    throw ValidationException::withMessages([
                        'amount' => 'Nominal baru terlalu kecil. Alokasi ' . $this->categoryLabel($category) . ' tidak cukup untuk transaksi yang sudah tercatat.',
                    ]);
                }

                $allocation->update(['allocated_amount' => $allocatedAmount]);
            }

            $transfer->savingsMovements()
                ->whereIn('type', [SavingsMovement::TYPE_ALLOCATION_BASE, SavingsMovement::TYPE_ALLOCATION_EXTRA])
                ->delete();

            $this->recordAllocationSavingsMovements($transfer->fresh(), $amount);

            return $transfer->fresh();
        });
    }

    public function deleteLatestTransfer(Transfer $transfer): void
    {
        DB::transaction(function () use ($transfer) {
            $previousTransfer = Transfer::query()
                ->where(function ($query) use ($transfer) {
                    $query->where('transfer_date', '<', $transfer->transfer_date)
                        ->orWhere(function ($q) use ($transfer) {
                            $q->where('transfer_date', '=', $transfer->transfer_date)
                                ->where('id', '<', $transfer->id);
                        });
                })
                ->orderByDesc('transfer_date')
                ->orderByDesc('id')
                ->first();

            if ($previousTransfer) {
                $this->undoSweep($previousTransfer);
            }

            $transfer->delete();
        });
    }

    public function undoSweep(Transfer $transfer): void
    {
        $transfer->allocations()
            ->whereIn('category', [
                Allocation::CATEGORY_JAJAN,
                Allocation::CATEGORY_KEBUTUHAN_POKOK,
                Allocation::CATEGORY_INVESTASI,
            ])
            ->update(['swept_out_amount' => 0]);

        $transfer->savingsMovements()
            ->whereIn('type', [
                SavingsMovement::TYPE_SWEEP_JAJAN,
                SavingsMovement::TYPE_SWEEP_KEBUTUHAN_POKOK,
                SavingsMovement::TYPE_SWEEP_INVESTASI,
            ])
            ->delete();
    }

    /**
     * Sweep sisa jajan, kebutuhan pokok, dan investasi dari transfer sebelumnya ke tabungan.
     */
    public function sweepPreviousTransfer(Transfer $previousTransfer): void
    {
        $sweepCategories = [
            Allocation::CATEGORY_JAJAN => SavingsMovement::TYPE_SWEEP_JAJAN,
            Allocation::CATEGORY_KEBUTUHAN_POKOK => SavingsMovement::TYPE_SWEEP_KEBUTUHAN_POKOK,
            Allocation::CATEGORY_INVESTASI => SavingsMovement::TYPE_SWEEP_INVESTASI,
        ];

        $allocations = $previousTransfer->allocations()
            ->whereIn('category', array_keys($sweepCategories))
            ->withSum('transactions', 'amount')
            ->get();

        foreach ($allocations as $allocation) {
            $spent = (int) ($allocation->transactions_sum_amount ?? 0);
            $remaining = $allocation->allocated_amount - $allocation->swept_out_amount - $spent;

            if ($remaining <= 0) {
                continue;
            }

            $allocation->update([
                'swept_out_amount' => $allocation->swept_out_amount + $remaining,
            ]);

            SavingsMovement::create([
                'transfer_id' => $previousTransfer->id,
                'source_transfer_id' => $previousTransfer->id,
                'type' => $sweepCategories[$allocation->category],
                'source_category' => $allocation->category,
                'amount' => $remaining,
                'description' => 'Sisa ' . $this->categoryLabel($allocation->category) . ' otomatis masuk tabungan saat transfer baru.',
            ]);
        }
    }

    /**
     * Hitung alokasi berdasarkan nominal transfer.
     *
     * Aturan:
     * - >= 350000: jajan 20000, kebutuhan pokok 100000, investasi 100000, tabungan 130000 + kelebihan
     * - < 350000: tabungan prioritas (130000), jajan 0, sisa dibagi kebutuhan 60% dan investasi 40%
     * - Jika nominal < 130000: seluruh nominal masuk tabungan (prioritas)
     */
    public function calculateAllocations(int $amount): array
    {
        $baseJajan = 20000;
        $baseKebutuhan = 100000;
        $baseInvestasi = 100000;
        $baseTabungan = 130000;
        $baseTotal = $baseJajan + $baseKebutuhan + $baseInvestasi + $baseTabungan; // 350000

        if ($amount >= $baseTotal) {
            return [
                Allocation::CATEGORY_JAJAN => $baseJajan,
                Allocation::CATEGORY_KEBUTUHAN_POKOK => $baseKebutuhan,
                Allocation::CATEGORY_INVESTASI => $baseInvestasi,
                Allocation::CATEGORY_TABUNGAN => $baseTabungan + ($amount - $baseTotal),
            ];
        }

        $tabungan = min($baseTabungan, $amount);
        $pool = $amount - $tabungan; // sisa untuk kebutuhan & investasi (jajan = 0)
        $kebutuhan = (int) round($pool * 0.6);
        $investasi = $pool - $kebutuhan;

        return [
            Allocation::CATEGORY_JAJAN => 0,
            Allocation::CATEGORY_KEBUTUHAN_POKOK => $kebutuhan,
            Allocation::CATEGORY_INVESTASI => $investasi,
            Allocation::CATEGORY_TABUNGAN => $tabungan,
        ];
    }

    public function recordAllocationSavingsMovements(Transfer $transfer, int $amount): void
    {
        $baseSavings = 130000;
        $baseTotal = 350000;

        $savingsAllocation = $transfer->allocations()
            ->where('category', Allocation::CATEGORY_TABUNGAN)
            ->first();

        if (! $savingsAllocation) {
            return;
        }

        $baseAmount = min($baseSavings, $savingsAllocation->allocated_amount);

        if ($baseAmount > 0) {
            SavingsMovement::create([
                'transfer_id' => $transfer->id,
                'source_transfer_id' => null,
                'type' => SavingsMovement::TYPE_ALLOCATION_BASE,
                'source_category' => Allocation::CATEGORY_TABUNGAN,
                'amount' => $baseAmount,
                'description' => 'Alokasi tabungan wajib dari transfer.',
            ]);
        }

        $extraAmount = $amount > $baseTotal ? ($amount - $baseTotal) : 0;
        if ($extraAmount > 0) {
            SavingsMovement::create([
                'transfer_id' => $transfer->id,
                'source_transfer_id' => null,
                'type' => SavingsMovement::TYPE_ALLOCATION_EXTRA,
                'source_category' => null,
                'amount' => $extraAmount,
                'description' => 'Kelebihan nominal transfer otomatis masuk tabungan.',
            ]);
        }
    }

    public function categoryLabel(string $category): string
    {
        return match ($category) {
            Allocation::CATEGORY_JAJAN => 'Jajan',
            Allocation::CATEGORY_INVESTASI => 'Investasi',
            Allocation::CATEGORY_KEBUTUHAN_POKOK => 'Kebutuhan Pokok',
            Allocation::CATEGORY_TABUNGAN => 'Tabungan',
            default => ucfirst($category),
        };
    }
}
