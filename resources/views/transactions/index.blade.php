@extends('layouts.app')

@section('content')
    @php
        $labels = [
            'jajan' => 'Jajan',
            'investasi' => 'Investasi',
            'kebutuhan_pokok' => 'Kebutuhan Pokok',
            'tabungan' => 'Tabungan',
        ];
        $icons = [
            'jajan' => 'bi-cup-hot-fill',
            'investasi' => 'bi-graph-up-arrow',
            'kebutuhan_pokok' => 'bi-basket2-fill',
        ];
        $styles = [
            'jajan' => 'bg-amber-50 text-amber-600 ring-amber-100',
            'investasi' => 'bg-sky-50 text-sky-600 ring-sky-100',
            'kebutuhan_pokok' => 'bg-violet-50 text-violet-600 ring-violet-100',
        ];
    @endphp

    <div class="space-y-6">
        <div class="animate-fade-up flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-700">Riwayat</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Transaksi Pengeluaran</h1>
                <p class="mt-2 text-sm text-slate-500">Catatan pengeluaran jajan, kebutuhan pokok, dan Investasi.</p>
            </div>
            <a href="{{ route('transactions.create') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-emerald-200 transition hover:bg-emerald-600">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Catat Transaksi</span>
            </a>
        </div>

        <div class="animate-fade-up stagger-1 rounded-3xl border border-slate-100 bg-white p-4 shadow-sm sm:p-5">
            <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="w-full sm:max-w-xs">
                    <label for="category" class="block text-sm font-semibold text-slate-700">Filter kategori</label>
                    <div class="relative mt-2">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="bi bi-funnel"></i></span>
                        <select id="category" name="category" class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition focus:border-emerald-400 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}" @selected($selectedCategory === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                        <i class="bi bi-search"></i><span>Terapkan</span>
                    </button>
                    <a href="{{ route('transactions.index') }}" class="inline-flex items-center rounded-2xl px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Reset</a>
                </div>
            </form>
        </div>

        <div class="animate-fade-up stagger-2 overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50/80 text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Tanggal</th>
                            <th class="px-5 py-4 font-semibold">Kategori</th>
                            <th class="px-5 py-4 font-semibold">Nominal</th>
                            <th class="px-5 py-4 font-semibold">Keterangan</th>
                            <th class="px-5 py-4 font-semibold">Periode TF</th>
                            <th class="px-5 py-4 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($transactions as $transaction)
                            @php $key = $transaction->allocation->category; @endphp
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-4 text-slate-600">{{ $transaction->transaction_date->format('d M Y') }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-semibold ring-1 {{ $styles[$key] ?? 'bg-slate-50 text-slate-600 ring-slate-100' }}">
                                        <i class="bi {{ $icons[$key] ?? 'bi-wallet2' }}"></i>
                                        {{ $labels[$key] ?? $key }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-900">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                                <td class="px-5 py-4 text-slate-500">{{ $transaction->description ?: '-' }}</td>
                                <td class="px-5 py-4 text-slate-500">{{ $transaction->allocation->transfer->transfer_date->format('d M Y') }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('transactions.edit', $transaction) }}" class="inline-flex items-center rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                            Edit
                                        </a>
                                        <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-100">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-14 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-50 text-slate-400">
                                        <i class="bi bi-receipt text-2xl"></i>
                                    </div>
                                    <p class="mt-4 text-sm font-medium text-slate-700">Belum ada transaksi</p>
                                    <p class="mt-1 text-sm text-slate-500">Catat pengeluaran pertamamu di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
