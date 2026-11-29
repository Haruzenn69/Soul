<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Siswa') - Reksa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.theme-mode-head')
    <style>
        #sidebar-mobile { position: fixed; }
    </style>
    @include('partials.responsive-tables')
    @stack('styles')
    @yield('styles')
</head>
<body class="siswa-layout bg-white dark:bg-neutral-950 text-slate-800 dark:text-slate-200 font-sans antialiased min-h-screen md:flex selection:bg-sky-100 dark:selection:bg-sky-900 selection:text-sky-700 dark:selection:text-sky-300 overflow-x-hidden">
    @php
        $__siswaLayoutUser    = auth()->user()?->siswa;
        $__activeEkskulLayout = $__siswaLayoutUser ? $__siswaLayoutUser->resolveActiveEkskul() : null;
        $__sidebarTitle       = $__activeEkskulLayout ? 'Menu Siswa · ' . $__activeEkskulLayout->nama_ekskul : 'Menu Siswa';
        $__ekskulParam        = $__activeEkskulLayout ? ['ekskul' => $__activeEkskulLayout->id] : [];
    @endphp

    @php
        $__profileParam = array_merge($__ekskulParam, ['from' => 'siswa']);
    @endphp

    @include('partials.pill-sidebar', [
        'psTitle' => $__sidebarTitle,
        'psLogoBrand' => 'Reksa',
        'psDashboardUrl' => route('siswa.dashboard', $__ekskulParam),
        'psNotifUrl' => '',
        'psProfileUrl' => route('profile.edit', $__profileParam),
        'psItems' => [
            ['icon' => 'dashboard', 'label' => 'Dashboard', 'url' => route('siswa.dashboard', $__ekskulParam), 'is' => 'siswa.dashboard'],
            ['icon' => 'document', 'label' => 'Katalog Ekskul', 'url' => route('siswa.katalog'), 'is' => ['siswa.katalog', 'ekskul.detail']],
            ['icon' => 'calendar', 'label' => 'Presensi & Kegiatan', 'url' => route('siswa.presensi', $__ekskulParam), 'is' => 'siswa.presensi'],
            ['icon' => 'bars', 'label' => 'Rekap Absensi', 'url' => route('siswa.rekap', $__ekskulParam), 'is' => 'siswa.rekap'],
            ['icon' => 'user', 'label' => 'Profil Saya', 'url' => route('profile.edit', $__profileParam), 'is' => 'profile.edit'],
        ],
        'psMore' => [
            ['label' => 'Ajukan Keluar', 'url' => route('siswa.pengajuan-keluar', $__ekskulParam), 'is' => ['siswa.pengajuan-keluar', 'siswa.pengajuan-keluar.store']],
        ],
    ])

    <!-- MAIN CONTENT CONTAINER -->
    <div class="w-full flex-1 flex flex-col min-w-0 ps-page">

        <!-- TOP NAVBAR HEADER -->
        <header class="px-4 md:px-8 py-4 bg-white dark:bg-neutral-900 border-b border-sky-100 dark:border-neutral-800 flex items-center justify-between gap-3 md:gap-4 sticky top-0 z-30">
            <!-- KIRI: Hamburger (Mobile) + Logo + Search -->
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <button onclick="openSidebar()" aria-label="Buka menu navigasi" class="w-9 h-9 rounded-full bg-white dark:bg-neutral-800 border border-sky-100 dark:border-neutral-700 flex items-center justify-center text-slate-500 dark:text-slate-400 lg:hidden shadow-sm shrink-0">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>

                <div class="flex items-center gap-2 md:hidden shrink-0">
                    <div class="w-10 h-10 rounded-xl overflow-hidden flex items-center justify-center shadow-md shadow-sky-200 dark:shadow-sky-900">
                        <img src="{{ asset('images/logo-light-nobg.png') }}" alt="Reksa" class="w-full h-full object-contain ps-logo-img-light">
                        <img src="{{ asset('images/logo-dark-nobg.png') }}" alt="Reksa" class="w-full h-full object-contain ps-logo-img-dark">
                    </div>
                    <span class="font-extrabold text-sm tracking-tight text-slate-900 dark:text-white">Reksa</span>
                </div>

                @section('search')
                    <form method="GET" action="{{ route('siswa.katalog') }}" class="soul-search-wrap relative w-full max-w-md hidden sm:block">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="search" name="cari" data-soul-search value="{{ request('cari') }}" placeholder="Cari ekskul..." class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-neutral-800 border border-sky-100 dark:border-neutral-700 rounded-xl text-xs text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:outline-none focus:bg-white dark:focus:bg-neutral-800 focus:border-sky-400 focus:ring-4 focus:ring-sky-100 dark:focus:ring-sky-900/30 transition-all">
                    </form>
                @show
            </div>

            <!-- KANAN: Role Badge + Switch Dashboard + Notifikasi -->
            <div class="flex items-center gap-2 md:gap-3 shrink-0">
                <div class="bg-sky-50 dark:bg-sky-950/30 text-sky-700 dark:text-sky-300 border border-sky-100 dark:border-sky-900/50 px-3 py-1 rounded-lg text-xs font-semibold flex items-center gap-2 hidden sm:block">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> Siswa
                </div>

                @php
                    $__siswaCurrent   = auth()->user()?->siswa;
                    $__activeEkskuls  = $__siswaCurrent ? $__siswaCurrent->activeEkskuls() : collect();
                    $__hasMultiEkskul = $__activeEkskuls->count() >= 2;
                    $__ledEkskulSiswa = $__siswaCurrent?->ekskulDipimpin();
                    $__anggotaSubdivisiKetua = $__ledEkskulSiswa?->hasSubdivisi()
                        ? $__activeEkskuls->first(fn ($item) => (int) $item->parent_id === (int) $__ledEkskulSiswa->id)
                        : null;

                    if ($__hasMultiEkskul) {
                        $__curEks  = $__activeEkskulLayout ?? $__siswaCurrent->resolveActiveEkskul();
                        $__curId   = $__curEks?->id;
                        $__othEks  = $__activeEkskuls->firstWhere('id', '!=', $__curId);

                        $__isOthKetua = $__othEks && $__siswaCurrent->riwayatKetua($__othEks)->whereNull('selesai')->exists();
                        $__switchUrl  = $__isOthKetua ? route('ketua.dashboard') : ($__othEks ? route('siswa.dashboard', ['ekskul' => $__othEks->id]) : '#');
                    }
                @endphp

                @if($__hasMultiEkskul && isset($__othEks) && $__othEks)
                    <a href="{{ $__switchUrl }}"
                       id="header-switch-dashboard"
                       title="Switch Dashboard ke {{ $__othEks->nama_ekskul }}{{ $__isOthKetua ? ' (Ketua)' : '' }}"
                       class="group relative hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 dark:bg-sky-950/40 dark:hover:bg-sky-900/50 border border-sky-200 dark:border-sky-800/70 text-sky-700 dark:text-sky-300 text-xs font-bold transition-all shadow-sm hover:shadow shrink-0">
                        <i class="fa-solid fa-arrow-right-arrow-left text-xs transition-transform group-hover:rotate-180 duration-500 text-sky-600 dark:text-sky-400 shrink-0"></i>
                        <span class="whitespace-nowrap font-bold">Switch Dashboard</span>
                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-sky-200/60 dark:bg-sky-900/80 text-[10px] font-semibold text-sky-800 dark:text-sky-200 truncate max-w-[100px]">
                            {{ $__othEks->nama_ekskul }}
                            @if($__isOthKetua)
                                <span class="text-[9px] text-amber-600 dark:text-amber-400 font-extrabold">&bull; Ketua</span>
                            @endif
                        </span>
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                    </a>

                    <a href="{{ $__switchUrl }}"
                       id="header-switch-dashboard-mobile"
                       title="Switch Dashboard ke {{ $__othEks->nama_ekskul }}{{ $__isOthKetua ? ' (Ketua)' : '' }}"
                       class="sm:hidden relative w-9 h-9 rounded-xl bg-sky-50 hover:bg-sky-100 dark:bg-sky-950/40 dark:hover:bg-sky-900/50 border border-sky-200 dark:border-sky-800/70 text-sky-700 dark:text-sky-300 flex items-center justify-center transition-all shadow-sm shrink-0">
                        <i class="fa-solid fa-arrow-right-arrow-left text-xs text-sky-600 dark:text-sky-400"></i>
                        <span class="absolute -top-1 -right-1 w-2.5 h-2.5 rounded-full bg-sky-500 border-2 border-white dark:border-neutral-900 animate-pulse"></span>
                    </a>
                @endif

                @if($__anggotaSubdivisiKetua)
                    <a href="{{ route('ketua.dashboard') }}"
                       id="header-switch-dashboard-ekskul-pusat"
                       title="Pindah ke dashboard ekskul pusat {{ $__ledEkskulSiswa->nama_ekskul }}"
                       class="group relative hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/40 dark:hover:bg-indigo-900/50 border border-indigo-200 dark:border-indigo-800/70 text-indigo-700 dark:text-indigo-300 text-xs font-bold transition-all shadow-sm hover:shadow shrink-0">
                        <i class="fa-solid fa-arrow-right-arrow-left text-xs text-indigo-600 dark:text-indigo-400"></i>
                        <span class="whitespace-nowrap">Dashboard Pusat</span>
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-md bg-indigo-200/60 dark:bg-indigo-900/80 text-[10px] font-semibold truncate max-w-[100px]">{{ $__ledEkskulSiswa->nama_ekskul }}</span>
                    </a>
                    <a href="{{ route('ketua.dashboard') }}"
                       id="header-switch-dashboard-ekskul-pusat-mobile"
                       title="Pindah ke dashboard ekskul pusat {{ $__ledEkskulSiswa->nama_ekskul }}"
                       class="sm:hidden relative w-9 h-9 rounded-xl bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/40 dark:hover:bg-indigo-900/50 border border-indigo-200 dark:border-indigo-800/70 text-indigo-700 dark:text-indigo-300 flex items-center justify-center transition-all shadow-sm shrink-0">
                        <i class="fa-solid fa-arrow-right-arrow-left text-xs text-indigo-600 dark:text-indigo-400"></i>
                    </a>
                @endif

                <a href="{{ route('siswa.bantuan') }}" aria-label="Pusat Bantuan" title="Pusat Bantuan & Panduan Fitur Siswa"
                   class="w-9 h-9 rounded-full {{ request()->routeIs('siswa.bantuan') ? 'bg-sky-500 text-white border-sky-500 shadow-lg shadow-sky-200 dark:shadow-sky-900' : 'bg-slate-50 dark:bg-neutral-800 border-slate-200/70 dark:border-neutral-700 text-slate-600 dark:text-slate-400 hover:bg-sky-50 dark:hover:bg-neutral-700 hover:text-sky-600 dark:hover:text-sky-400 hover:border-sky-300 dark:hover:border-sky-800' }} border flex items-center justify-center text-xs transition-all shadow-sm">
                    <i class="fa-solid fa-circle-question text-sm"></i>
                </a>

                <a href="{{ route('siswa.notifikasi') }}" aria-label="Notifikasi" class="w-9 h-9 rounded-xl {{ request()->routeIs('siswa.notifikasi') ? 'bg-gradient-to-r from-sky-100 to-blue-100 dark:from-sky-950/30 dark:to-blue-950/30 text-sky-700 dark:text-sky-300 border-sky-200 dark:border-sky-800' : 'bg-white dark:bg-neutral-800 text-slate-600 dark:text-slate-400 hover:bg-sky-50 dark:hover:bg-neutral-700 hover:border-sky-200 dark:hover:border-neutral-700' }} border border-sky-100 dark:border-neutral-700 flex items-center justify-center text-xs relative transition-all shadow-sm">
                    <i class="fa-regular fa-bell text-sm"></i>
                    @if(($unreadNotifCount ?? 0) > 0)
                        <span class="w-2.5 h-2.5 rounded-full bg-gradient-to-br from-amber-400 to-yellow-500 absolute top-1.5 right-1.5 border-2 border-white dark:border-neutral-900 shadow-sm"></span>
                    @endif
                </a>

            </div>
        </header>

        <!-- MAIN PAGE CONTENT -->
        <main class="@yield('main-class', 'p-4 md:p-8 space-y-6 overflow-y-auto')">
@if(session('success') && !request()->routeIs('siswa.dashboard'))
            <div class="p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900/50 text-emerald-700 dark:text-emerald-300 text-xs font-semibold rounded-xl animate-fade-up">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error') && !request()->routeIs('siswa.dashboard'))
            <div class="p-4 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900/50 text-red-700 dark:text-red-300 text-xs font-semibold rounded-xl animate-fade-up">
                {{ session('error') }}
            </div>
        @endif

            @yield('content')
        </main>
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function openSidebar() {
            const sb = document.getElementById('sidebar-mobile');
            const ov = document.getElementById('sidebar-overlay');
            if (sb) sb.classList.remove('hidden');
            if (ov) ov.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
        function closeSidebar() {
            const sb = document.getElementById('sidebar-mobile');
            const ov = document.getElementById('sidebar-overlay');
            if (sb) sb.classList.add('hidden');
            if (ov) ov.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    </script>

    @include('partials.onboarding')
        {{-- Pencarian global dengan suggestion (seperti Google) --}}
    @include('partials.search-autocomplete')

@stack('scripts')
    @yield('scripts')
</body>
</html>
