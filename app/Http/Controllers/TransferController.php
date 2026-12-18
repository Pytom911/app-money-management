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
            'isLatest' => $this->allocationService->isLatestTransfer($transfer),
        ]);
    }

    public function edit(Transfer $transfer): RedirectResponse|View
    {
        if (! $this->allocationService->isLatestTransfer($transfer)) {
            return redirect()
                ->route('transfers.show', $transfer)
                ->withErrors(['transfer' => 'Hanya transfer terbaru yang bisa diedit agar alokasi tetap konsisten.']);
        }

        return view('transfers.edit', [
            'transfer' => $transfer,
        ]);
    }

    public function update(Request $request, Transfer $transfer): RedirectResponse
    {
        if (! $this->allocationService->isLatestTransfer($transfer)) {
            return redirect()
                ->route('transfers.show', $transfer)
                ->withErrors(['transfer' => 'Hanya transfer terbaru yang bisa diedit agar alokasi tetap konsisten.']);
        }

        $validated = $request->validate([
            'transfer_date' => ['required', 'date'],
            'amount' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $this->allocationService->updateLatestTransfer(
            $transfer,
            $validated['transfer_date'],
            (int) $validated['amount'],
            $validated['note'] ?? null,
        );

        return redirect()
            ->route('transfers.show', $transfer)
            ->with('success', 'Transfer berhasil diperbarui dan alokasi dihitung ulang.');
    }

    public function destroy(Transfer $transfer): RedirectResponse
    {
        if (! $this->allocationService->isLatestTransfer($transfer)) {
            return redirect()
                ->route('transfers.show', $transfer)
                ->withErrors(['transfer' => 'Hanya transfer terbaru yang bisa dihapus agar riwayat alokasi tetap konsisten.']);
        }

        $this->allocationService->deleteLatestTransfer($transfer);

        return redirect()
            ->route('transfers.index')
            ->with('success', 'Transfer terbaru berhasil dihapus dan sweep periode sebelumnya dipulihkan.');
    }
}
