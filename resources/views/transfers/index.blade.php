@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500">Riwayat</p>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Transfer Masuk</h1>
            <p class="mt-2 text-sm text-slate-600">Daftar transfer dari orang tua dan nominal yang tercatat.</p>
        </div>
        <a href="{{ route('transfers.create') }}" class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Catat Transfer</a>
    </div>

    <div class="mt-8 overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-3 font-medium">Tanggal</th>
                        <th class="px-5 py-3 font-medium">Nominal</th>
                        <th class="px-5 py-3 font-medium">Catatan</th>
                        <th class="px-5 py-3 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transfers as $transfer)
                        <tr>
                            <td class="px-5 py-3 text-slate-900">{{ $transfer->transfer_date->format('d M Y') }}</td>
                            <td class="px-5 py-3 font-medium text-slate-900">Rp {{ number_format($transfer->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $transfer->note ?: '-' }}</td>
                            <td class="px-5 py-3">
                                <a href="{{ route('transfers.show', $transfer) }}" class="font-medium text-slate-900 underline decoration-slate-300 underline-offset-4 hover:decoration-slate-900">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada data transfer.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
