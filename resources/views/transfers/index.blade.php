@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="animate-fade-up flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-700">Riwayat</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Transfer Masuk</h1>
                <p class="mt-2 text-sm text-slate-500">Semua transfer dari orang tua yang sudah dicatat.</p>
            </div>
            <a href="{{ route('transfers.create') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-emerald-200 transition hover:bg-emerald-600">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Catat Transfer</span>
            </a>
        </div>

        <div class="animate-fade-up stagger-1 overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50/80 text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Tanggal</th>
                            <th class="px-5 py-4 font-semibold">Nominal</th>
                            <th class="px-5 py-4 font-semibold">Catatan</th>
                            <th class="px-5 py-4 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($transfers as $transfer)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                                            <i class="bi bi-arrow-down-circle"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-slate-900">{{ $transfer->transfer_date->format('d M Y') }}</p>
                                            <p class="text-xs text-slate-500">{{ $transfer->transfer_date->translatedFormat('l') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-900">Rp {{ number_format($transfer->amount, 0, ',', '.') }}</td>
                                <td class="px-5 py-4 text-slate-500">{{ $transfer->note ?: '-' }}</td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('transfers.show', $transfer) }}" class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">
                                        <span>Detail</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-14 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-50 text-slate-400">
                                        <i class="bi bi-inbox text-2xl"></i>
                                    </div>
                                    <p class="mt-4 text-sm font-medium text-slate-700">Belum ada data transfer</p>
                                    <p class="mt-1 text-sm text-slate-500">Mulai catat transfer pertama dari orang tua.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
