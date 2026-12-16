<?php

namespace App\Services;

use App\Models\Allocation;
use App\Models\SavingsMovement;
use App\Models\Transfer;
use Illuminate\Support\Facades\DB;

class TransferAllocationService
{
    /**
     * Buat transfer baru, sweep sisa periode sebelumnya, dan alokasikan dana.
     */
    public function createTransfer(string $transferDate, int $amount, ?string $note = null): Transfer
    {
        return DB::transaction(function () use ($transferDate, $amount, $note) {
            $previousTransfer = Transfer::query()
                ->orderByDesc('transfer_date')
                ->orderByDesc('id')
                ->first();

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

    /**
     * Sweep sisa jajan, kebutuhan pokok, dan forex dari transfer sebelumnya ke tabungan.
     */
    public function sweepPreviousTransfer(Transfer $previousTransfer): void
    {
        $sweepCategories = [
            Allocation::CATEGORY_JAJAN => SavingsMovement::TYPE_SWEEP_JAJAN,
            Allocation::CATEGORY_KEBUTUHAN_POKOK => SavingsMovement::TYPE_SWEEP_KEBUTUHAN_POKOK,
            Allocation::CATEGORY_FOREX => SavingsMovement::TYPE_SWEEP_FOREX,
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
     * - >= 350000: jajan 20000, forex 100000, pokok 100000, tabungan 130000 + kelebihan
     * - < 350000: jajan dihilangkan dulu, lalu kebutuhan pokok ditekan; forex & tabungan diprioritaskan
     */
    public function calculateAllocations(int $amount): array
    {
        $forex = 100000;
        $baseSavings = 130000;
        $basePokok = 100000;
        $baseJajan = 20000;
        $baseTotal = $forex + $baseSavings + $basePokok + $baseJajan; // 350000

        if ($amount >= $baseTotal) {
            return [
                Allocation::CATEGORY_JAJAN => $baseJajan,
                Allocation::CATEGORY_FOREX => $forex,
                Allocation::CATEGORY_KEBUTUHAN_POKOK => $basePokok,
                Allocation::CATEGORY_TABUNGAN => $baseSavings + ($amount - $baseTotal),
            ];
        }

        // Di bawah 350000: jajan dikurangi dulu sampai 0, lalu pokok ditekan.
        $jajan = max(0, $amount - 330000);
        $pokok = max(0, min($basePokok, $amount - 230000));

        // Jika nominal sangat kecil (< 230000), tabungan lalu forex ikut tertekan.
        $remainingAfterPokok = $amount - $jajan - $pokok;
        $forex = min(100000, max(0, $remainingAfterPokok));
        $tabungan = max(0, $remainingAfterPokok - $forex);

        return [
            Allocation::CATEGORY_JAJAN => $jajan,
            Allocation::CATEGORY_FOREX => $forex,
            Allocation::CATEGORY_KEBUTUHAN_POKOK => $pokok,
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
            Allocation::CATEGORY_FOREX => 'Forex',
            Allocation::CATEGORY_KEBUTUHAN_POKOK => 'Kebutuhan Pokok',
            Allocation::CATEGORY_TABUNGAN => 'Tabungan',
            default => ucfirst($category),
        };
    }
}
