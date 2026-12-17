@extends('layouts.app')

@section('content')
    @php
        $labels = [
            'jajan' => 'Jajan',
            'investasi' => 'Investasi',
            'kebutuhan_pokok' => 'Kebutuhan Pokok',
        ];
        $icons = [
            'jajan' => 'bi-cup-hot-fill',
            'investasi' => 'bi-graph-up-arrow',
            'kebutuhan_pokok' => 'bi-basket2-fill',
        ];
        $styles = [
            'jajan' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'ring' => 'ring-amber-100', 'soft' => 'bg-amber-500'],
            'investasi' => ['bg' => 'bg-sky-50', 'text' => 'text-sky-600', 'ring' => 'ring-sky-100', 'soft' => 'bg-sky-500'],
            'kebutuhan_pokok' => ['bg' => 'bg-violet-50', 'text' => 'text-violet-600', 'ring' => 'ring-violet-100', 'soft' => 'bg-violet-500'],
        ];
    @endphp

    <div class="mx-auto max-w-2xl space-y-6">
        <div class="animate-fade-up">
            <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-emerald-700">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
            <p class="mt-4 text-sm font-medium text-emerald-700">Pengeluaran</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Catat Transaksi</h1>
            <p class="mt-2 text-sm text-slate-500">Pilih kategori, masukkan nominal, dan simpan. Sistem akan menolak jika saldo tidak cukup.</p>
        </div>

        @if (! $latestTransfer)
            <div class="animate-fade-up rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                <div class="flex items-start gap-3">
                    <i class="bi bi-info-circle-fill mt-0.5"></i>
                    <span>Belum ada transfer aktif. Catat transfer masuk dulu sebelum mencatat transaksi.</span>
                </div>
            </div>
        @endif

        <div class="animate-fade-up stagger-1 grid gap-3 sm:grid-cols-3">
            @foreach ($categories as $key => $label)
                @php
                    $allocation = $allocations->get($key);
                    $spent = $allocation ? (int) $allocation->transactions->sum('amount') : 0;
                    $remaining = $allocation ? ($allocation->allocated_amount - $allocation->swept_out_amount - $spent) : 0;
                    $style = $styles[$key] ?? ['bg' => 'bg-slate-50', 'text' => 'text-slate-600', 'ring' => 'ring-slate-100'];
                @endphp
                <div class="rounded-3xl border border-slate-100 bg-white p-4 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl {{ $style['bg'] }} {{ $style['text'] }} ring-1 {{ $style['ring'] }}">
                            <i class="bi {{ $icons[$key] ?? 'bi-wallet2' }}"></i>
                        </div>
                        <p class="text-sm font-semibold text-slate-900">{{ $label }}</p>
                    </div>
                    <p class="mt-4 text-xs font-medium uppercase tracking-wide text-slate-400">Sisa saldo</p>
                    <p class="mt-1 text-xl font-bold {{ $remaining <= 0 ? 'text-rose-600' : 'text-slate-900' }}">Rp {{ number_format($remaining, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>

        <form action="{{ route('transactions.store') }}" method="POST" class="animate-fade-up stagger-2 space-y-5 rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="category" class="block text-sm font-semibold text-slate-700">Kategori</label>
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="bi bi-tag"></i></span>
                    <select id="category" name="category" required class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition focus:border-emerald-400 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $value => $label)
                            <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="transaction_date" class="block text-sm font-semibold text-slate-700">Tanggal transaksi</label>
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="bi bi-calendar-event"></i></span>
                    <input type="date" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" required
                        class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition focus:border-emerald-400 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                </div>
            </div>

            <div>
                <label for="amount" class="block text-sm font-semibold text-slate-700">Nominal</label>
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-semibold text-slate-400">Rp</span>
                    <input type="number" id="amount" name="amount" value="{{ old('amount') }}" min="1" step="1" required placeholder="0"
                        class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-400 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700">Keterangan <span class="font-normal text-slate-400">(opsional)</span></label>
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="bi bi-pencil-square"></i></span>
                    <input type="text" id="description" name="description" value="{{ old('description') }}" maxlength="255" placeholder="Contoh: Makan siang"
                        class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-400 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center">
                <a href="{{ route('transactions.index') }}" class="inline-flex items-center justify-center rounded-2xl px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-emerald-200 transition hover:bg-emerald-600">
                    <i class="bi bi-check2-circle"></i>
                    <span>Simpan Transaksi</span>
                </button>
            </div>
        </form>
    </div>
@endsection
