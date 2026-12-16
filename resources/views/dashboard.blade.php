@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500">Ringkasan keuangan</p>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Dashboard</h1>
            <p class="mt-2 text-sm text-slate-600">Pantau alokasi dana transfer, sisa saldo kategori, dan total tabungan.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('transfers.create') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Catat Transfer Masuk</a>
            <a href="{{ route('transactions.create') }}" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Catat Transaksi</a>
        </div>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Total Tabungan</p>
            <p class="mt-2 text-2xl font-semibold text-emerald-700">Rp {{ number_format($totalSavings, 0, ',', '.') }}</p>
            <p class="mt-2 text-xs text-slate-500">Akumulasi alokasi tabungan + sweep sisa.</p>
        </div>

        @php
            $labels = [
                'jajan' => 'Jajan',
                'forex' => 'Forex',
                'kebutuhan_pokok' => 'Kebutuhan Pokok',
                'tabungan' => 'Tabungan (Periode Aktif)',
            ];
        @endphp

        @foreach ($categorySummary as $key => $summary)
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">{{ $labels[$key] ?? $key }}</p>
                <p class="mt-2 text-2xl font-semibold {{ $summary['remaining'] < 0 ? 'text-rose-600' : 'text-slate-900' }}">
                    Rp {{ number_format($summary['remaining'], 0, ',', '.') }}
                </p>
                <p class="mt-2 text-xs text-slate-500">Sisa dari Rp {{ number_format($summary['allocated'], 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Periode Aktif</h2>
            </div>
            <div class="px-5 py-4">
                @if ($latestTransfer)
                    <dl class="grid gap-3 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-slate-500">Tanggal transfer</dt>
                            <dd class="mt-1 font-medium text-slate-900">{{ $latestTransfer->transfer_date->format('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Nominal transfer</dt>
                            <dd class="mt-1 font-medium text-slate-900">Rp {{ number_format($latestTransfer->amount, 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="text-slate-500">
                                <tr>
                                    <th class="py-2 pr-4 font-medium">Kategori</th>
                                    <th class="py-2 pr-4 font-medium">Jatah</th>
                                    <th class="py-2 pr-4 font-medium">Terpakai</th>
                                    <th class="py-2 font-medium">Sisa</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($categorySummary as $key => $summary)
                                    <tr>
                                        <td class="py-2 pr-4 text-slate-700">{{ $labels[$key] ?? $key }}</td>
                                        <td class="py-2 pr-4 text-slate-700">Rp {{ number_format($summary['allocated'], 0, ',', '.') }}</td>
                                        <td class="py-2 pr-4 text-slate-700">Rp {{ number_format($summary['spent'], 0, ',', '.') }}</td>
                                        <td class="py-2 font-medium {{ $summary['remaining'] < 0 ? 'text-rose-600' : 'text-slate-900' }}">Rp {{ number_format($summary['remaining'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-sm text-slate-600">Belum ada transfer. Mulai dengan mencatat transfer masuk pertama.</p>
                    <a href="{{ route('transfers.create') }}" class="mt-4 inline-flex rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Catat Transfer Pertama</a>
                @endif
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Transaksi Terbaru</h2>
                <a href="{{ route('transactions.index') }}" class="text-sm font-medium text-slate-700 hover:text-slate-900">Lihat semua</a>
            </div>
            <div class="px-5 py-4">
                @if ($recentTransactions->isEmpty())
                    <p class="text-sm text-slate-600">Belum ada transaksi pengeluaran.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($recentTransactions as $transaction)
                            <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                                <div>
                                    <p class="text-sm font-medium text-slate-900">
                                        {{ $labels[$transaction->allocation->category] ?? $transaction->allocation->category }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $transaction->transaction_date->format('d M Y') }}{{ $transaction->description ? ' • ' . $transaction->description : '' }}
                                    </p>
                                </div>
                                <p class="text-sm font-semibold text-slate-900">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
