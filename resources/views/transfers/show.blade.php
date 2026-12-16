@extends('layouts.app')

@section('content')
    @php
        $labels = [
            'jajan' => 'Jajan',
            'forex' => 'Forex',
            'kebutuhan_pokok' => 'Kebutuhan Pokok',
            'tabungan' => 'Tabungan',
        ];
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500">Detail transfer</p>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Transfer {{ $transfer->transfer_date->format('d M Y') }}</h1>
            <p class="mt-2 text-sm text-slate-600">Nominal: <span class="font-medium text-slate-900">Rp {{ number_format($transfer->amount, 0, ',', '.') }}</span>{{ $transfer->note ? ' • ' . $transfer->note : '' }}</p>
        </div>
        <a href="{{ route('transfers.index') }}" class="text-sm font-medium text-slate-700 underline decoration-slate-300 underline-offset-4 hover:decoration-slate-900">Kembali ke riwayat</a>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Alokasi Dana</h2>
            </div>
            <div class="overflow-x-auto px-5 py-4">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-slate-500">
                        <tr>
                            <th class="py-2 pr-4 font-medium">Kategori</th>
                            <th class="py-2 pr-4 font-medium">Jatah</th>
                            <th class="py-2 pr-4 font-medium">Terpakai</th>
                            <th class="py-2 pr-4 font-medium">Disapu</th>
                            <th class="py-2 font-medium">Sisa</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($transfer->allocations as $allocation)
                            @php
                                $spent = (int) $allocation->transactions->sum('amount');
                                $remaining = $allocation->allocated_amount - $allocation->swept_out_amount - $spent;
                            @endphp
                            <tr>
                                <td class="py-2 pr-4 text-slate-700">{{ $labels[$allocation->category] ?? $allocation->category }}</td>
                                <td class="py-2 pr-4 text-slate-700">Rp {{ number_format($allocation->allocated_amount, 0, ',', '.') }}</td>
                                <td class="py-2 pr-4 text-slate-700">Rp {{ number_format($spent, 0, ',', '.') }}</td>
                                <td class="py-2 pr-4 text-slate-700">Rp {{ number_format($allocation->swept_out_amount, 0, ',', '.') }}</td>
                                <td class="py-2 font-medium {{ $remaining < 0 ? 'text-rose-600' : 'text-slate-900' }}">Rp {{ number_format($remaining, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Log Tabungan (Periode Ini)</h2>
            </div>
            <div class="px-5 py-4">
                @if ($transfer->savingsMovements->isEmpty())
                    <p class="text-sm text-slate-600">Belum ada log tabungan untuk transfer ini.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($transfer->savingsMovements as $movement)
                            <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                                <div>
                                    <p class="text-sm font-medium text-slate-900">{{ $movement->description ?: $movement->type }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $movement->type }}</p>
                                </div>
                                <p class="text-sm font-semibold text-emerald-700">+ Rp {{ number_format($movement->amount, 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-6 rounded-xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="text-base font-semibold text-slate-900">Transaksi pada Periode Ini</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-medium">Tanggal</th>
                        <th class="px-5 py-3 font-medium">Kategori</th>
                        <th class="px-5 py-3 font-medium">Nominal</th>
                        <th class="px-5 py-3 font-medium">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
                        $periodTransactions = $transfer->allocations->flatMap->transactions->sortByDesc('transaction_date')->sortByDesc('id');
                    @endphp
                    @forelse ($periodTransactions as $transaction)
                        <tr>
                            <td class="px-5 py-3 text-slate-700">{{ $transaction->transaction_date->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $labels[$transaction->allocation->category] ?? $transaction->allocation->category }}</td>
                            <td class="px-5 py-3 font-medium text-slate-900">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $transaction->description ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
