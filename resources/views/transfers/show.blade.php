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
            'tabungan' => 'bi-piggy-bank-fill',
        ];
        $styles = [
            'jajan' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'ring' => 'ring-amber-100'],
            'investasi' => ['bg' => 'bg-sky-50', 'text' => 'text-sky-600', 'ring' => 'ring-sky-100'],
            'kebutuhan_pokok' => ['bg' => 'bg-violet-50', 'text' => 'text-violet-600', 'ring' => 'ring-violet-100'],
            'tabungan' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'ring' => 'ring-emerald-100'],
        ];
    @endphp

    <div class="space-y-6">
        <div class="animate-fade-up flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('transfers.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-emerald-700">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke riwayat</span>
                </a>
                <p class="mt-4 text-sm font-medium text-emerald-700">Detail transfer</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Transfer {{ $transfer->transfer_date->format('d M Y') }}</h1>
                <p class="mt-2 text-sm text-slate-500">Nominal <span class="font-semibold text-slate-800">Rp {{ number_format($transfer->amount, 0, ',', '.') }}</span>{{ $transfer->note ? ' • ' . $transfer->note : '' }}</p>
            </div>

            @if ($isLatest)
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('transfers.edit', $transfer) }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                        <i class="bi bi-pencil-square"></i>
                        <span>Edit</span>
                    </a>
                    <form action="{{ route('transfers.destroy', $transfer) }}" method="POST" onsubmit="return confirm('Hapus transfer terbaru ini? Sweep periode sebelumnya akan dipulihkan dan data transfer ini akan dihapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-2.5 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                            <i class="bi bi-trash3"></i>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($transfer->allocations as $allocation)
                @php
                    $spent = (int) $allocation->transactions->sum('amount');
                    $remaining = $allocation->allocated_amount - $allocation->swept_out_amount - $spent;
                    $style = $styles[$allocation->category] ?? ['bg' => 'bg-slate-50', 'text' => 'text-slate-600', 'ring' => 'ring-slate-100'];
                @endphp
                <div class="animate-fade-up stagger-{{ min($loop->iteration, 5) }} rounded-3xl border border-slate-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl {{ $style['bg'] }} {{ $style['text'] }} ring-1 {{ $style['ring'] }}">
                            <i class="bi {{ $icons[$allocation->category] ?? 'bi-wallet2' }} text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $labels[$allocation->category] ?? $allocation->category }}</p>
                            <p class="text-xs text-slate-500">Jatah Rp {{ number_format($allocation->allocated_amount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <p class="mt-5 text-xs font-medium uppercase tracking-wide text-slate-400">Sisa</p>
                    <p class="mt-1 text-2xl font-bold {{ $remaining < 0 ? 'text-rose-600' : 'text-slate-900' }}">Rp {{ number_format($remaining, 0, ',', '.') }}</p>
                    <div class="mt-4 space-y-2 text-xs text-slate-500">
                        <div class="flex justify-between"><span>Terpakai</span><span class="font-medium text-slate-700">Rp {{ number_format($spent, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span>Disapu ke tabungan</span><span class="font-medium text-slate-700">Rp {{ number_format($allocation->swept_out_amount, 0, ',', '.') }}</span></div>
                    </div>
                </div>
            @endforeach
        </section>

        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="animate-fade-up stagger-2 rounded-3xl border border-slate-100 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <h2 class="text-lg font-bold text-slate-900">Transaksi Periode Ini</h2>
                    <p class="mt-1 text-sm text-slate-500">Pengeluaran yang tercatat pada transfer ini.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-slate-50/80 text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Tanggal</th>
                                <th class="px-5 py-3 font-semibold">Kategori</th>
                                <th class="px-5 py-3 font-semibold">Nominal</th>
                                <th class="px-5 py-3 font-semibold">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @php
                                $periodTransactions = $transfer->allocations->flatMap->transactions->sortByDesc('transaction_date')->sortByDesc('id');
                            @endphp
                            @forelse ($periodTransactions as $transaction)
                                <tr>
                                    <td class="px-5 py-3 text-slate-600">{{ $transaction->transaction_date->format('d M Y') }}</td>
                                    <td class="px-5 py-3">
                                        <span class="inline-flex items-center gap-2 rounded-full bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700">
                                            <i class="bi {{ $icons[$transaction->allocation->category] ?? 'bi-wallet2' }}"></i>
                                            {{ $labels[$transaction->allocation->category] ?? $transaction->allocation->category }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 font-semibold text-slate-900">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3 text-slate-500">{{ $transaction->description ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada transaksi pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="animate-fade-up stagger-3 rounded-3xl border border-slate-100 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <h2 class="text-lg font-bold text-slate-900">Log Tabungan</h2>
                    <p class="mt-1 text-sm text-slate-500">Jejak tabungan dari periode ini.</p>
                </div>
                <div class="px-5 py-4 sm:px-6">
                    @if ($transfer->savingsMovements->isEmpty())
                        <p class="py-6 text-center text-sm text-slate-500">Belum ada log tabungan untuk transfer ini.</p>
                    @else
                        <div class="space-y-3">
                            @foreach ($transfer->savingsMovements as $movement)
                                <div class="flex items-start justify-between gap-4 rounded-2xl bg-emerald-50/60 px-4 py-3">
                                    <div class="flex items-start gap-3">
                                        <div class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-white text-emerald-600 shadow-sm">
                                            <i class="bi bi-arrow-down-left-circle"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-slate-900">{{ $movement->description ?: $movement->type }}</p>
                                            <p class="mt-1 text-xs text-slate-500">{{ str_replace('_', ' ', $movement->type) }}</p>
                                        </div>
                                    </div>
                                    <p class="shrink-0 text-sm font-bold text-emerald-700">+ Rp {{ number_format($movement->amount, 0, ',', '.') }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
