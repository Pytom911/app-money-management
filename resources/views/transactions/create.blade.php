@extends('layouts.app')

@section('content')
    @php
        $labels = [
            'jajan' => 'Jajan',
            'forex' => 'Forex',
            'kebutuhan_pokok' => 'Kebutuhan Pokok',
        ];
    @endphp

    <div class="max-w-2xl">
        <p class="text-sm font-medium text-slate-500">Pengeluaran</p>
        <h1 class="mt-1 text-2xl font-semibold text-slate-900">Catat Transaksi</h1>
        <p class="mt-2 text-sm text-slate-600">Catat pengeluaran untuk jajan, kebutuhan pokok, atau forex. Jika saldo kategori tidak cukup, transaksi akan ditolak.</p>

        @if (! $latestTransfer)
            <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                Belum ada transfer aktif. Catat transfer masuk dulu sebelum mencatat transaksi.
            </div>
        @endif

        <div class="mt-6 grid gap-3 sm:grid-cols-3">
            @foreach ($categories as $key => $label)
                @php
                    $allocation = $allocations->get($key);
                    $spent = $allocation ? (int) $allocation->transactions->sum('amount') : 0;
                    $remaining = $allocation ? ($allocation->allocated_amount - $allocation->swept_out_amount - $spent) : 0;
                @endphp
                <div class="rounded-lg border border-slate-200 bg-white p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $label }}</p>
                    <p class="mt-2 text-lg font-semibold {{ $remaining <= 0 ? 'text-rose-600' : 'text-slate-900' }}">Rp {{ number_format($remaining, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">Sisa saldo</p>
                </div>
            @endforeach
        </div>

        <form action="{{ route('transactions.store') }}" method="POST" class="mt-8 space-y-5 rounded-xl border border-slate-200 bg-white p-6">
            @csrf

            <div>
                <label for="category" class="block text-sm font-medium text-slate-700">Kategori</label>
                <select id="category" name="category" required class="mt-2 block w-full rounded-md border border-slate-300 px-3 py-2 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $value => $label)
                        <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="transaction_date" class="block text-sm font-medium text-slate-700">Tanggal transaksi</label>
                <input type="date" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" required
                    class="mt-2 block w-full rounded-md border border-slate-300 px-3 py-2 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            </div>

            <div>
                <label for="amount" class="block text-sm font-medium text-slate-700">Nominal (Rp)</label>
                <input type="number" id="amount" name="amount" value="{{ old('amount') }}" min="1" step="1" required
                    class="mt-2 block w-full rounded-md border border-slate-300 px-3 py-2 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Keterangan (opsional)</label>
                <input type="text" id="description" name="description" value="{{ old('description') }}" maxlength="255" placeholder="Contoh: Makan siang"
                    class="mt-2 block w-full rounded-md border border-slate-300 px-3 py-2 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Simpan Transaksi</button>
                <a href="{{ route('transactions.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Batal</a>
            </div>
        </form>
    </div>
@endsection
