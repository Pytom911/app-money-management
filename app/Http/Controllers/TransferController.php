<?php

namespace App\Http\Controllers;

use App\Models\Transfer;
use App\Services\TransferAllocationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransferController extends Controller
{
    public function __construct(private TransferAllocationService $allocationService)
    {
    }

    public function index(): View
    {
        $transfers = Transfer::query()
            ->with('allocations')
            ->orderByDesc('transfer_date')
            ->orderByDesc('id')
            ->get();

        return view('transfers.index', [
            'transfers' => $transfers,
        ]);
    }

    public function create(): View
    {
        return view('transfers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'transfer_date' => ['required', 'date'],
            'amount' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $transfer = $this->allocationService->createTransfer(
            $validated['transfer_date'],
            (int) $validated['amount'],
            $validated['note'] ?? null,
        );

        return redirect()
            ->route('transfers.show', $transfer)
            ->with('success', 'Transfer berhasil dicatat dan dana sudah dialokasikan.');
    }

    public function show(Transfer $transfer): View
    {
        $transfer->load([
            'allocations.transactions' => fn ($query) => $query->orderByDesc('transaction_date')->orderByDesc('id'),
            'savingsMovements.sourceTransfer',
        ]);

        return view('transfers.show', [
            'transfer' => $transfer,
        ]);
    }
}
