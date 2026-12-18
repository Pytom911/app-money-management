<?php

namespace App\Http\Controllers;

use App\Models\Allocation;
use App\Models\Transaction;
use App\Models\Transfer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category');

        $transactions = Transaction::query()
            ->with(['allocation.transfer'])
            ->when($category, function ($query) use ($category) {
                $query->whereHas('allocation', fn ($q) => $q->where('category', $category));
            })
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        return view('transactions.index', [
            'transactions' => $transactions,
            'selectedCategory' => $category,
            'categories' => $this->spendableCategories(),
        ]);
    }

    public function create(): View
    {
        $latestTransfer = $this->latestTransfer();
        $allocations = $this->allocationsForTransfer($latestTransfer);

        return view('transactions.create', [
            'latestTransfer' => $latestTransfer,
            'allocations' => $allocations,
            'categories' => $this->spendableCategories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);

        $latestTransfer = $this->latestTransfer();
        if (! $latestTransfer) {
            return back()
                ->withInput()
                ->withErrors(['category' => 'Belum ada transfer masuk. Catat transfer terlebih dahulu.']);
        }

        $allocation = $this->allocationFor($latestTransfer, $validated['category']);
        if (! $allocation) {
            return back()->withInput()->withErrors(['category' => 'Alokasi kategori tidak ditemukan untuk periode aktif.']);
        }

        $this->ensureSufficientBalance($allocation, (int) $validated['amount'], null, $validated['category']);

        Transaction::create([
            'allocation_id' => $allocation->id,
            'transaction_date' => $validated['transaction_date'],
            'amount' => (int) $validated['amount'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dicatat.');
    }

    public function edit(Transaction $transaction): View
    {
        $transaction->load('allocation.transfer');
        $transfer = $transaction->allocation?->transfer ?? $this->latestTransfer();
        $allocations = $this->allocationsForTransfer($transfer);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'latestTransfer' => $transfer,
            'allocations' => $allocations,
            'categories' => $this->spendableCategories(),
        ]);
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $transaction->loadMissing('allocation.transfer');

        $transfer = $transaction->allocation?->transfer;
        if (! $transfer) {
            return back()->withInput()->withErrors(['category' => 'Transfer periode transaksi tidak ditemukan.']);
        }

        $allocation = $this->allocationFor($transfer, $validated['category']);
        if (! $allocation) {
            return back()->withInput()->withErrors(['category' => 'Alokasi kategori tidak ditemukan untuk periode transaksi ini.']);
        }

        $this->ensureSufficientBalance($allocation, (int) $validated['amount'], $transaction->id, $validated['category']);

        $transaction->update([
            'allocation_id' => $allocation->id,
            'transaction_date' => $validated['transaction_date'],
            'amount' => (int) $validated['amount'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'category' => ['required', 'in:jajan,kebutuhan_pokok,investasi'],
            'transaction_date' => ['required', 'date'],
            'amount' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function latestTransfer(): ?Transfer
    {
        return Transfer::query()
            ->orderByDesc('transfer_date')
            ->orderByDesc('id')
            ->first();
    }

    private function allocationsForTransfer(?Transfer $transfer)
    {
        if (! $transfer) {
            return collect();
        }

        $transfer->loadMissing(['allocations.transactions']);

        return $transfer->allocations
            ->whereIn('category', array_keys($this->spendableCategories()))
            ->keyBy('category');
    }

    private function allocationFor(Transfer $transfer, string $category): ?Allocation
    {
        return Allocation::query()
            ->where('transfer_id', $transfer->id)
            ->where('category', $category)
            ->first();
    }

    private function ensureSufficientBalance(Allocation $allocation, int $amount, ?int $ignoreTransactionId, string $category): void
    {
        $spentQuery = $allocation->transactions();
        if ($ignoreTransactionId) {
            $spentQuery->where('id', '!=', $ignoreTransactionId);
        }

        $spent = (int) $spentQuery->sum('amount');
        $remaining = $allocation->allocated_amount - $allocation->swept_out_amount - $spent;

        if ($amount > $remaining) {
            throw ValidationException::withMessages([
                'amount' => 'Saldo tidak cukup. Sisa saldo ' . $this->label($category) . ': Rp ' . number_format($remaining, 0, ',', '.') . '.',
            ]);
        }
    }

    private function spendableCategories(): array
    {
        return [
            Allocation::CATEGORY_JAJAN => 'Jajan',
            Allocation::CATEGORY_KEBUTUHAN_POKOK => 'Kebutuhan Pokok',
            Allocation::CATEGORY_INVESTASI => 'Investasi',
        ];
    }

    private function label(string $category): string
    {
        return $this->spendableCategories()[$category] ?? ucfirst($category);
    }
}
