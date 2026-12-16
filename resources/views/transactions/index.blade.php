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
            <p class="text-sm font-medium text-slate-500">Riwayat</p>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Transaksi Pengeluaran</h1>
            <p class="mt-2 text-sm text-slate-600">Catatan pengeluaran untuk jajan, kebutuhan pokok, dan forex.</p>
        </div>
        <a href="{{ route('transactions.create') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Catat Transaksi</a>
    </div>

    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-4">
        <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="w-full sm:max-w-xs">
                <label for="category" class="block text-sm font-medium text-slate-700">Filter kategori</label>
                <select id="category" name="category" class="mt-2 block w-full rounded-md border border-slate-300 px-3 py-2 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $value => $label)
                        <option value="{{ $value }}" @selected($selectedCategory === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Filter</button>
                <a href="{{ route('transactions.index') }}" class="inline-flex items-center rounded-md px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Reset</a>
            </div>
        </form>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-medium">Tanggal</th>
                        <th class="px-5 py-3 font-medium">Kategori</th>
                        <th class="px-5 py-3 font-medium">Nominal</th>
                        <th class="px-5 py-3 font-medium">Keterangan</th>
                        <th class="px-5 py-3 font-medium">Periode TF</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td class="px-5 py-3 text-slate-700">{{ $transaction->transaction_date->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $labels[$transaction->allocation->category] ?? $transaction->allocation->category }}</td>
                            <td class="px-5 py-3 font-medium text-slate-900">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $transaction->description ?: '-' }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $transaction->allocation->transfer->transfer_date->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
