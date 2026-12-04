@props([
    'title' => 'Admin Keuangan - SEKENOVA',
    'header' => 'Financial Dashboard',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: 'Inter', sans-serif;
            background: #f3f6fc;
            color: #172554;
        }

        /* LAYOUT UTAMA */
        .admin-wrapper {
            width: 100%;
            height: 100vh;
            overflow: hidden;
            display: flex;
        }

        /* SIDEBAR TETAP DI KIRI */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;

            width: 256px;
            height: 100vh;

            background: linear-gradient(
                180deg,
                #0738bd 0%,
                #00194f 100%
            );

            color: white;
            display: flex;
            flex-direction: column;

            flex-shrink: 0;
            z-index: 1000;

            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-brand {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        /* MENU SIDEBAR */
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 12px 16px;
            border-radius: 10px;

            color: #dbeafe;
            text-decoration: none;

            transition: all .2s ease;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.13);
            color: white;
        }

        .nav-active,
        .nav-active:hover {
            background: white;
            color: #0738bd;
            font-weight: 700;
        }

        /* KONTEN UTAMA */
        .main-content {
            margin-left: 256px;

            width: calc(100% - 256px);
            height: 100vh;

            min-width: 0;

            display: flex;
            flex-direction: column;

            overflow-y: auto;
            overflow-x: hidden;
        }

        /* HEADER */
        .topbar {
            width: 100%;
            min-height: 80px;

            background: white;
            border-bottom: 1px solid #e2e8f0;

            padding: 0 32px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            flex-shrink: 0;
        }

        /* ISI HALAMAN */
        .page-content {
            flex: 1;
            width: 100%;
            min-width: 0;

            padding: 30px 32px;

            color: #172554;
        }

        .page-content h1,
        .page-content h2,
        .page-content h3 {
            color: #172554;
        }

        /* FOOTER */
        .footer {
            width: 100%;
            padding: 18px;

            text-align: center;
            font-size: 12px;

            color: #64748b;
            border-top: 1px solid #e2e8f0;

            flex-shrink: 0;
        }

        /* SCROLLBAR */
        .main-content::-webkit-scrollbar,
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .main-content::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.25);
            border-radius: 10px;
        }

        /* TOMBOL HAMBURGER & OVERLAY (disembunyikan di desktop) */
        .burger {
            display: none;
            background: none;
            border: 0;
            padding: 6px;
            margin-right: 8px;
            cursor: pointer;
            color: #172554;
        }

        .overlay {
            display: none;
        }

        /* RESPONSIVE MOBILE */
        @media (max-width: 1023px) {
            html, body {
                height: auto;
                overflow: auto;
            }

            .admin-wrapper {
                height: auto;
                min-height: 100vh;
                overflow: visible;
            }

            /* sidebar jadi drawer */
            .sidebar {
                height: 100dvh;
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .sidebar.buka {
                transform: translateX(0);
                box-shadow: 0 0 30px rgba(0,0,0,.35);
            }

            .overlay.buka {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 999;
                background: rgba(0,0,0,.45);
            }

            .burger {
                display: block;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
                height: auto;
                min-height: 100vh;
                overflow: visible;
            }

            .topbar {
                position: sticky;
                top: 0;
                z-index: 20;
                padding: 12px 16px;
                min-height: 70px;
            }

            .page-content {
                padding: 20px 16px;
            }

            .footer {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<div class="admin-wrapper">

    {{-- OVERLAY (area gelap di belakang drawer, mobile) --}}
    <div class="overlay" id="overlay" onclick="toggleSidebar(false)"></div>

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">

        {{-- LOGO --}}
        <div class="sidebar-brand">
            <div class="flex items-center gap-3">

                <div class="w-11 h-11 rounded-xl bg-white text-blue-800
                            flex items-center justify-center font-bold text-xl">
                    S
                </div>

                <div>
                    <h1 class="text-xl font-extrabold tracking-wide text-white">
                        SEKENOVA
                    </h1>

                    <p class="text-xs text-blue-200">
                        Financial Management
                    </p>
                </div>

            </div>
        </div>


        {{-- MENU UTAMA --}}
        <nav class="flex-1 px-4 py-6 space-y-2">

            <p class="px-3 mb-3 text-xs font-bold uppercase
                      tracking-widest text-blue-300">
                Main Menu
            </p>

            {{-- DASHBOARD --}}
            <a href="{{ route('admin-keuangan.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin-keuangan.dashboard') ? 'nav-active' : '' }}">

                <svg class="w-5 h-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="2">
                    <rect x="3" y="3" width="8" height="8" rx="1"/>
                    <rect x="13" y="3" width="8" height="5" rx="1"/>
                    <rect x="13" y="10" width="8" height="11" rx="1"/>
                    <rect x="3" y="13" width="8" height="8" rx="1"/>
                </svg>

                <span>Dashboard</span>
            </a>


            {{-- PEMBAYARAN --}}
            <a href="{{ route('admin-keuangan.pembayaran.index') }}"
               class="nav-link {{ request()->routeIs('admin-keuangan.pembayaran.*') ? 'nav-active' : '' }}">

                <svg class="w-5 h-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="2">
                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                    <path d="M2 10h20"/>
                    <path d="M6 15h4"/>
                </svg>

                <span>Pembayaran</span>
            </a>


            {{-- ADVERTISEMENT --}}
            <div class="pt-6">

                <p class="px-3 mb-3 text-xs font-bold uppercase
                          tracking-widest text-blue-300">
                    Advertisement
                </p>

                {{-- PAKET IKLAN --}}
                <a href="{{ route('admin-keuangan.paket-iklan.index') }}"
                   class="nav-link {{ request()->routeIs('admin-keuangan.paket-iklan.*') ? 'nav-active' : '' }}">

                    <svg class="w-5 h-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24"
                         stroke-width="2">

                        <path d="M3 11v2a2 2 0 002 2h2l8 5V4l-8 5H5a2 2 0 00-2 2z"/>
                        <path d="M17 9a5 5 0 010 6"/>
                        <path d="M19 6a9 9 0 010 12"/>

                    </svg>

                    <span>Paket Iklan</span>
                </a>

                {{-- MENU VERIFIKASI IKLAN --}}
                <a href="{{ route('admin-keuangan.verifikasi-iklan.index') }}"
                   class="nav-link {{ request()->routeIs('admin-keuangan.verifikasi-iklan.*') ? 'nav-active' : '' }}">

                    <svg class="w-5 h-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24"
                         stroke-width="2">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="M3 10h18"/>
                        <path d="m9 15 2 2 4-4"/>
                    </svg>

                    <span>Verifikasi Iklan</span>
                </a>

                {{-- LAPORAN IKLAN --}}
                <a href="{{ route('admin-keuangan.laporan-iklan.index') }}"
                   class="nav-link {{ request()->routeIs('admin-keuangan.laporan-iklan.*') ? 'nav-active' : '' }}">

                    <svg class="w-5 h-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24"
                         stroke-width="2">

                        <path d="M3 3v18h18"/>
                        <path d="M8 15l4-4 4 4 5-7"/>

                    </svg>

                    <span>Laporan Iklan</span>
                </a>

            </div>

        </nav>

        {{-- PROFIL ADMIN --}}
        <div class="border-t border-white/10 p-4">

            <div class="flex items-center gap-3 mb-4 px-2">

                <div class="w-10 h-10 rounded-full bg-blue-400
                            flex items-center justify-center font-bold">

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </div>

                <div class="min-w-0">

                    <p class="font-semibold text-sm truncate text-white">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-blue-200">
                        Admin Keuangan
                    </p>

                </div>

            </div>


            {{-- LOGOUT --}}
            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-3
                               rounded-lg text-blue-100
                               hover:bg-red-500/20 hover:text-white transition">

                    <svg class="w-5 h-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24"
                         stroke-width="2">

                        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
                        <path d="M16 17l5-5-5-5"/>
                        <path d="M21 12H9"/>

                    </svg>

                    <span>Logout</span>

                </button>

            </form>

        </div>

    </aside>


    {{-- KONTEN UTAMA --}}
    <main class="main-content">

        {{-- HEADER --}}
        <header class="topbar">

            <div class="flex items-center">

                {{-- TOMBOL HAMBURGER (hanya tampil di mobile) --}}
                <button type="button"
                        class="burger"
                        onclick="toggleSidebar(true)"
                        aria-label="Buka menu">
                    <svg width="24" height="24" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div>
                    <p class="text-xs text-slate-400">
                        SEKENOVA / Admin Keuangan
                    </p>

                    <h2 class="font-bold text-slate-800 text-lg">
                        {{ $header }}
                    </h2>
                </div>

            </div>

            {{-- PROFIL DI HEADER --}}
            <div class="flex items-center gap-3">

                <div class="text-right">

                    <p class="text-sm font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-slate-400">
                        Administrator
                    </p>

                </div>

                <div class="w-10 h-10 rounded-full bg-blue-100
                            text-blue-700 flex items-center
                            justify-center font-bold">

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </div>

            </div>

        </header>


        {{-- ISI HALAMAN --}}
        <section class="page-content">

            @if (session('success'))
                <div class="mb-6 rounded-xl bg-green-50 border
                            border-green-200 text-green-700
                            px-5 py-4">

                    {{ session('success') }}

                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl bg-red-50 border
                            border-red-200 text-red-700
                            px-5 py-4">

                    {{ session('error') }}

                </div>
            @endif

            {{ $slot }}

        </section>


        {{-- FOOTER --}}
        <footer class="footer">
            © {{ date('Y') }} SEKENOVA.
            Every item deserves a second story.
        </footer>

    </main>

</div>

<script>
    function toggleSidebar(open) {
        document.getElementById('sidebar').classList.toggle('buka', open);
        document.getElementById('overlay').classList.toggle('buka', open);
    }
</script>

</body>
</html>