@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">
        <div class="animate-fade-up">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-emerald-700">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
            <p class="mt-4 text-sm font-medium text-emerald-700">Transfer masuk</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Catat Transfer</h1>
            <p class="mt-2 text-sm text-slate-500">Sistem akan mengalokasikan dana otomatis dan menyapu sisa periode sebelumnya ke tabungan.</p>
        </div>

        <div class="animate-fade-up stagger-1 rounded-3xl border border-emerald-100 bg-gradient-to-br from-emerald-50 to-white p-5 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-500 text-white">
                    <i class="bi bi-magic"></i>
                </div>
                <div class="text-sm text-slate-600">
                    <p class="font-semibold text-slate-900">Alokasi otomatis</p>
                    <p class="mt-1">Default 350.000: Jajan 20k, Kebutuhan Pokok 100k, Investasi 100k, Tabungan 130k. Kelebihan nominal masuk tabungan.</p>
                </div>
            </div>
        </div>

        <form action="{{ route('transfers.store') }}" method="POST" class="animate-fade-up stagger-2 space-y-5 rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="transfer_date" class="block text-sm font-semibold text-slate-700">Tanggal transfer</label>
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="bi bi-calendar-event"></i></span>
                    <input type="date" id="transfer_date" name="transfer_date" value="{{ old('transfer_date', now()->toDateString()) }}" required
                        class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition focus:border-emerald-400 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                </div>
            </div>

            <div>
                <label for="amount" class="block text-sm font-semibold text-slate-700">Nominal transfer</label>
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-semibold text-slate-400">Rp</span>
                    <input type="number" id="amount" name="amount" value="{{ old('amount', 350000) }}" min="1" step="1" required
                        class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-sm text-slate-900 outline-none transition focus:border-emerald-400 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                </div>
                <p class="mt-2 text-xs text-slate-500">Jika kurang dari 350.000: tabungan prioritas (130k), jajan dihilangkan, sisa dibagi kebutuhan 60% dan investasi 40%.</p>
            </div>

            <div>
                <label for="note" class="block text-sm font-semibold text-slate-700">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400"><i class="bi bi-pencil-square"></i></span>
                    <input type="text" id="note" name="note" value="{{ old('note') }}" maxlength="255" placeholder="Contoh: Transfer dari Ayah"
                        class="block w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-emerald-400 focus:bg-white focus:ring-4 focus:ring-emerald-100">
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-2xl px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-emerald-200 transition hover:bg-emerald-600">
                    <i class="bi bi-check2-circle"></i>
                    <span>Simpan Transfer</span>
                </button>
            </div>
        </form>
    </div>
@endsection
