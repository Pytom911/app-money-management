<?php

namespace App\Http\Controllers;

use App\Models\Allocation;
use App\Models\Transaction;
use App\Models\Transfer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $latestTransfer = Transfer::query()
            ->with(['allocations.transactions'])
            ->orderByDesc('transfer_date')
            ->orderByDesc('id')
            ->first();

        $allocations = collect();
        if ($latestTransfer) {
            $allocations = $latestTransfer->allocations
                ->whereIn('category', array_keys($this->spendableCategories()))
                ->keyBy('category');
        }

        return view('transactions.create', [
            'latestTransfer' => $latestTransfer,
            'allocations' => $allocations,
            'categories' => $this->spendableCategories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:jajan,kebutuhan_pokok,investasi'],
            'transaction_date' => ['required', 'date'],
            'amount' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $latestTransfer = Transfer::query()
            ->orderByDesc('transfer_date')
            ->orderByDesc('id')
            ->first();

        if (! $latestTransfer) {
            return back()
                ->withInput()
                ->withErrors(['category' => 'Belum ada transfer masuk. Catat transfer terlebih dahulu.']);
        }

        $allocation = Allocation::query()
            ->where('transfer_id', $latestTransfer->id)
            ->where('category', $validated['category'])
            ->first();

        if (! $allocation) {
            return back()
                ->withInput()
                ->withErrors(['category' => 'Alokasi kategori tidak ditemukan untuk periode aktif.']);
        }

        $spent = (int) $allocation->transactions()->sum('amount');
        $remaining = $allocation->allocated_amount - $allocation->swept_out_amount - $spent;
        $amount = (int) $validated['amount'];

        if ($amount > $remaining) {
            return back()
                ->withInput()
                ->withErrors(['amount' => 'Saldo tidak cukup. Sisa saldo ' . $this->label($validated['category']) . ': Rp ' . number_format($remaining, 0, ',', '.') . '.']);
        }

        Transaction::create([
            'allocation_id' => $allocation->id,
            'transaction_date' => $validated['transaction_date'],
            'amount' => $amount,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dicatat.');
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
