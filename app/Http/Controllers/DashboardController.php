<?php

namespace App\Http\Controllers;

use App\Models\Allocation;
use App\Models\SavingsMovement;
use App\Models\Transfer;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $latestTransfer = Transfer::query()
            ->with(['allocations.transactions'])
            ->orderByDesc('transfer_date')
            ->orderByDesc('id')
            ->first();

        $allocations = $latestTransfer ? $latestTransfer->allocations->keyBy('category') : collect();

        $categorySummary = collect([
            Allocation::CATEGORY_JAJAN,
            Allocation::CATEGORY_KEBUTUHAN_POKOK,
            Allocation::CATEGORY_INVESTASI,
            Allocation::CATEGORY_TABUNGAN,
        ])->mapWithKeys(function (string $category) use ($allocations) {
            $allocation = $allocations->get($category);
            $spent = $allocation ? (int) $allocation->transactions->sum('amount') : 0;
            $allocated = $allocation ? (int) $allocation->allocated_amount : 0;
            $sweptOut = $allocation ? (int) $allocation->swept_out_amount : 0;
            $remaining = $allocated - $sweptOut - $spent;

            return [$category => [
                'allocated' => $allocated,
                'spent' => $spent,
                'swept_out' => $sweptOut,
                'remaining' => $remaining,
            ]];
        });

        $totalSavingsAllocated = (int) Allocation::query()
            ->where('category', Allocation::CATEGORY_TABUNGAN)
            ->sum('allocated_amount');

        $totalSavingsSweeps = (int) SavingsMovement::query()
            ->whereIn('type', [
                SavingsMovement::TYPE_SWEEP_JAJAN,
                SavingsMovement::TYPE_SWEEP_KEBUTUHAN_POKOK,
                SavingsMovement::TYPE_SWEEP_INVESTASI,
            ])
            ->sum('amount');

        $totalSavings = $totalSavingsAllocated + $totalSavingsSweeps;

        $recentTransactions = $latestTransfer
            ? $latestTransfer->allocations
                ->flatMap->transactions
                ->sortByDesc('transaction_date')
                ->sortByDesc('id')
                ->take(10)
                ->values()
            : collect();

        return view('dashboard', [
            'latestTransfer' => $latestTransfer,
            'categorySummary' => $categorySummary,
            'totalSavings' => $totalSavings,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
