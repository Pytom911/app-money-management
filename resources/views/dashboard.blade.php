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
            'jajan' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'bar' => 'bg-amber-400', 'ring' => 'ring-amber-100'],
            'investasi' => ['bg' => 'bg-sky-50', 'text' => 'text-sky-600', 'bar' => 'bg-sky-400', 'ring' => 'ring-sky-100'],
            'kebutuhan_pokok' => ['bg' => 'bg-violet-50', 'text' => 'text-violet-600', 'bar' => 'bg-violet-400', 'ring' => 'ring-violet-100'],
            'tabungan' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'bar' => 'bg-emerald-400', 'ring' => 'ring-emerald-100'],
        ];
    @endphp

    <div class="space-y-6">
        <section class="animate-fade-up">
            <p class="text-sm font-medium text-emerald-700">Halo 👋</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Dashboard Keuangan</h1>
            <p class="mt-2 text-sm text-slate-500">Pantau alokasi transfer, pengeluaran, dan tabunganmu.</p>
        </section>

        <section class="grid gap-4 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="animate-fade-up stagger-1 relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-500 p-6 text-white shadow-lg shadow-emerald-200/60">
                <div class="absolute -right-6 -top-6 h-32 w-32 rounded-full bg-white/10"></div>
                <div class="absolute bottom-0 right-10 h-24 w-24 rounded-full bg-white/10"></div>
                <div class="relative">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-emerald-50/90">Total Tabungan</p>
                            <p class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Rp {{ number_format($totalSavings, 0, ',', '.') }}</p>
                            <p class="mt-3 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs text-white/90 backdrop-blur">
                                <i class="bi bi-shield-check"></i>
                                <span>Akumulasi tabungan + sisa otomatis</span>
                            </p>
                        </div>
                        <div class="hidden h-16 w-16 items-center justify-center rounded-2xl bg-white/15 backdrop-blur sm:flex">
                            <i class="bi bi-piggy-bank-fill text-3xl"></i>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('transfers.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:bg-emerald-50">
                            <i class="bi bi-plus-circle-fill"></i>
                            <span>Catat Transfer</span>
                        </a>
                        <a href="{{ route('transactions.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-700/25 px-4 py-2.5 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-emerald-700/35">
                            <i class="bi bi-receipt"></i>
                            <span>Catat Transaksi</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="animate-fade-up stagger-2 rounded-3xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Periode Aktif</p>
                        <p class="mt-1 text-xs text-slate-500">Transfer terbaru yang sedang dipakai</p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                        <i class="bi bi-calendar2-week"></i>
                    </div>
                </div>

                @if ($latestTransfer)
                    <div class="mt-5 space-y-4">
                        <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                            <div>
                                <p class="text-xs text-slate-500">Tanggal transfer</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">{{ $latestTransfer->transfer_date->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-slate-500">Nominal</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">Rp {{ number_format($latestTransfer->amount, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <a href="{{ route('transfers.show', $latestTransfer) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 transition hover:text-emerald-800">
                            <span>Lihat detail periode</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                @else
                    <div class="mt-5 rounded-2xl bg-slate-50 px-4 py-5 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-slate-400 shadow-sm">
                            <i class="bi bi-inbox text-xl"></i>
                        </div>
                        <p class="mt-3 text-sm font-medium text-slate-700">Belum ada transfer</p>
                        <p class="mt-1 text-xs text-slate-500">Catat transfer pertama untuk mulai mengatur alokasi.</p>
                    </div>
                @endif
            </div>
        </section>

        <section>
            <div class="mb-4 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Kategori Periode Aktif</h2>
                    <p class="text-sm text-slate-500">Sisa saldo tiap pos pengeluaran.</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($categorySummary as $key => $summary)
                    @php
                        $style = $styles[$key] ?? ['bg' => 'bg-slate-50', 'text' => 'text-slate-600', 'bar' => 'bg-slate-400', 'ring' => 'ring-slate-100'];
                        $allocated = max((int) $summary['allocated'], 0);
                        $spent = max((int) $summary['spent'], 0);
                        $usedPercent = $allocated > 0 ? min(100, ($spent / $allocated) * 100) : 0;
                    @endphp
                    <div class="animate-fade-up stagger-{{ min($loop->iteration, 5) }} rounded-3xl border border-slate-100 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-2xl {{ $style['bg'] }} {{ $style['text'] }} ring-1 {{ $style['ring'] }}">
                                    <i class="bi {{ $icons[$key] ?? 'bi-wallet2' }} text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $labels[$key] ?? $key }}</p>
                                    <p class="text-xs text-slate-500">Jatah Rp {{ number_format($summary['allocated'], 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Sisa</p>
                            <p class="mt-1 text-2xl font-bold {{ $summary['remaining'] < 0 ? 'text-rose-600' : 'text-slate-900' }}">
                                Rp {{ number_format($summary['remaining'], 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="mt-4">
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span>Terpakai Rp {{ number_format($summary['spent'], 0, ',', '.') }}</span>
                                <span>{{ number_format($usedPercent, 0) }}%</span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $style['bar'] }} transition-all duration-500" style="width: {{ $usedPercent }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="animate-fade-up stagger-3 rounded-3xl border border-slate-100 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Transaksi Terbaru</h2>
                    <p class="text-sm text-slate-500">Pengeluaran terakhir di periode aktif.</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">
                    <span>Lihat semua</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="px-5 py-4 sm:px-6">
                @if ($recentTransactions->isEmpty())
                    <div class="py-10 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-50 text-slate-400">
                            <i class="bi bi-receipt text-2xl"></i>
                        </div>
                        <p class="mt-4 text-sm font-medium text-slate-700">Belum ada transaksi</p>
                        <p class="mt-1 text-sm text-slate-500">Pengeluaran yang kamu catat akan muncul di sini.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($recentTransactions as $transaction)
                            @php
                                $key = $transaction->allocation->category;
                                $style = $styles[$key] ?? ['bg' => 'bg-slate-50', 'text' => 'text-slate-600', 'ring' => 'ring-slate-100'];
                            @endphp
                            <div class="flex items-center justify-between gap-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl {{ $style['bg'] }} {{ $style['text'] }} ring-1 {{ $style['ring'] }}">
                                        <i class="bi {{ $icons[$key] ?? 'bi-wallet2' }}"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $labels[$key] ?? $key }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">
                                            {{ $transaction->transaction_date->format('d M Y') }}{{ $transaction->description ? ' • ' . $transaction->description : '' }}
                                        </p>
                                    </div>
                                </div>
                                <p class="text-sm font-bold text-slate-900">- Rp {{ number_format($transaction->amount, 0, ',', '.') }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
