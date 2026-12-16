@extends('layouts.app')

@section('content')
    <div class="max-w-2xl">
        <p class="text-sm font-medium text-slate-500">Transfer masuk</p>
        <h1 class="mt-1 text-2xl font-semibold text-slate-900">Catat Transfer</h1>
        <p class="mt-2 text-sm text-slate-600">Masukkan tanggal dan nominal transfer. Sistem akan mengalokasikan dana otomatis (jajan, forex, kebutuhan pokok, tabungan) dan menyapu sisa periode sebelumnya ke tabungan.</p>

        <form action="{{ route('transfers.store') }}" method="POST" class="mt-8 space-y-5 rounded-xl border border-slate-200 bg-white p-6">
            @csrf

            <div>
                <label for="transfer_date" class="block text-sm font-medium text-slate-700">Tanggal transfer</label>
                <input type="date" id="transfer_date" name="transfer_date" value="{{ old('transfer_date', now()->toDateString()) }}" required
                    class="mt-2 block w-full rounded-md border border-slate-300 px-3 py-2 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            </div>

            <div>
                <label for="amount" class="block text-sm font-medium text-slate-700">Nominal transfer (Rp)</label>
                <input type="number" id="amount" name="amount" value="{{ old('amount', 350000) }}" min="1" step="1" required
                    class="mt-2 block w-full rounded-md border border-slate-300 px-3 py-2 shadow-sm focus:border-slate-900 focus:ring-slate-900">
                <p class="mt-2 text-xs text-slate-500">Default 350.000. Jika lebih, kelebihannya otomatis masuk tabungan. Jika kurang, jajan dihilangkan dulu lalu kebutuhan pokok ditekan.</p>
            </div>

            <div>
                <label for="note" class="block text-sm font-medium text-slate-700">Catatan (opsional)</label>
                <input type="text" id="note" name="note" value="{{ old('note') }}" maxlength="255" placeholder="Contoh: Transfer dari Ayah"
                    class="mt-2 block w-full rounded-md border border-slate-300 px-3 py-2 shadow-sm focus:border-slate-900 focus:ring-slate-900">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Simpan Transfer</button>
                <a href="{{ route('dashboard') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Batal</a>
            </div>
        </form>
    </div>
@endsection
