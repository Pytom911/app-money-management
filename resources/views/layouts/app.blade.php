<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Money Management' }}</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F4FAF8] font-sans text-slate-800 antialiased">
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -left-24 top-0 h-72 w-72 rounded-full bg-emerald-200/40 blur-3xl"></div>
        <div class="absolute right-0 top-24 h-80 w-80 rounded-full bg-cyan-200/35 blur-3xl"></div>
        <div class="absolute bottom-24 left-1/3 h-72 w-72 rounded-full bg-teal-100/60 blur-3xl"></div>
    </div>

    <div class="min-h-screen pb-24 md:pb-0">
        <header class="sticky top-0 z-30 border-b border-emerald-100/80 bg-[#F4FAF8]/85 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-4 sm:px-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-500 text-white shadow-sm shadow-emerald-200">
                        <i class="bi bi-wallet2 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold leading-tight text-slate-900">Money Management</p>
                        <p class="text-xs text-slate-500">Kelola uang dengan tenang</p>
                    </div>
                </a>

                <nav class="hidden items-center gap-1 rounded-2xl bg-white/90 p-1 shadow-sm ring-1 ring-slate-100 md:flex">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                        <i class="bi bi-grid-fill"></i><span>Dashboard</span>
                    </a>
                    <a href="{{ route('transfers.index') }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium transition {{ request()->routeIs('transfers.*') ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                        <i class="bi bi-arrow-down-circle-fill"></i><span>Transfer</span>
                    </a>
                    <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium transition {{ request()->routeIs('transactions.*') ? 'bg-emerald-500 text-white shadow-sm' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                        <i class="bi bi-receipt"></i><span>Transaksi</span>
                    </a>
                </nav>

                <div class="flex items-center gap-2">
                    <a href="{{ route('transactions.create') }}" class="hidden items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-slate-800 md:inline-flex">
                        <i class="bi bi-plus-lg"></i>
                        <span>Catat Transaksi</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white/90 px-3 py-2.5 text-sm font-medium text-slate-600 shadow-sm transition hover:bg-rose-50 hover:text-rose-600">
                            <i class="bi bi-box-arrow-right"></i>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8">
            @if (session('success'))
                <div class="animate-fade-up mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                    <i class="bi bi-check-circle-fill mt-0.5 text-emerald-500"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="animate-fade-up mb-5 rounded-2xl border border-rose-200 bg-rose-50/90 px-4 py-3 text-sm text-rose-800 shadow-sm">
                    <div class="flex items-start gap-3">
                        <i class="bi bi-exclamation-circle-fill mt-0.5 text-rose-500"></i>
                        <div>
                            <p class="font-medium">Terjadi kesalahan</p>
                            <ul class="mt-1.5 list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200/80 bg-white/95 px-4 pb-[max(env(safe-area-inset-bottom),0.75rem)] pt-2 backdrop-blur md:hidden">
            <div class="mx-auto grid max-w-lg grid-cols-3 gap-2">
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 rounded-2xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-500 hover:bg-slate-50' }}">
                    <i class="bi {{ request()->routeIs('dashboard') ? 'bi-grid-fill' : 'bi-grid' }} text-xl"></i>
                    <span>Home</span>
                </a>
                <a href="{{ route('transfers.index') }}" class="flex flex-col items-center gap-1 rounded-2xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('transfers.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-500 hover:bg-slate-50' }}">
                    <i class="bi {{ request()->routeIs('transfers.*') ? 'bi-arrow-down-circle-fill' : 'bi-arrow-down-circle' }} text-xl"></i>
                    <span>Transfer</span>
                </a>
                <a href="{{ route('transactions.index') }}" class="flex flex-col items-center gap-1 rounded-2xl px-3 py-2 text-xs font-medium transition {{ request()->routeIs('transactions.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-500 hover:bg-slate-50' }}">
                    <i class="bi {{ request()->routeIs('transactions.*') ? 'bi-receipt-cutoff' : 'bi-receipt' }} text-xl"></i>
                    <span>Transaksi</span>
                </a>
            </div>
        </nav>
    </div>
</body>
</html>
