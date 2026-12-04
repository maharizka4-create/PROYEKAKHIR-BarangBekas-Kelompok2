
@php
    $menungguCount = \App\Models\Product::where('status', 'pending')->count();

    $menu = [
        ['Dashboard', route('admin.dashboard'), request()->routeIs('admin.dashboard'),
            'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
        ['Kelola Kategori', url('/admin/categories'), request()->is('admin/categories*'),
            'M4 6h16M4 12h16M4 18h16'],
        ['Kelola User', url('/admin/users'), request()->is('admin/users*'),
            'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
        ['Kelola Barang', url('/admin/products'), request()->is('admin/products*'),
            'M20 7l-8-4-8 4m16 0v10l-8 4m-8-14v10l8 4m0-10L4 7m8 4l8-4'],
        ['Verifikasi Barang', url('/admin/verifikasi'), request()->is('admin/verifikasi*'),
            'M9 12l2 2 4-4m5.6-2A12 12 0 0112 3a12 12 0 01-8.6 3A12 12 0 003 12c0 5.2 3.4 9.6 9 11 5.6-1.4 9-5.8 9-11 0-1.4-.2-2.8-.4-4z'],
        ['Laporan', url('/admin/laporan'), request()->is('admin/laporan*'),
            'M9 17v-6m4 6V7m4 10v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2z'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SEKENOVA') }} - Admin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }

        body {
            margin: 0;
            background: #f5f8fe;
            color: #0f1f45;
            font-family: 'Figtree', sans-serif;
        }

        .adm-wrap {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .adm-side {
            width: 256px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(180deg, #123273 0%, #0d2559 100%);
            color: #dbe6ff;
        }

        .adm-logo {
            padding: 24px;
        }

        /* LOGO SEKENOVA */
        .adm-brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .adm-brand-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 9px;
            background: #ffffff;
            color: #0B2A9B;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
            box-shadow: 0 2px 8px rgba(0,0,0,.12);
        }

        .adm-brand-text b {
            display: block;
            font-size: 18px;
            letter-spacing: 1.5px;
            line-height: 1.25;
            color: #ffffff;
        }

        .adm-brand-text span {
            display: block;
            margin-top: 3px;
            font-size: 11px;
            color: #a9bde8;
            white-space: nowrap;
        }

        .adm-nav {
            flex: 1;
            padding: 8px 12px;
            overflow-y: auto;
        }

        .adm-bottom {
            padding: 12px 12px 20px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .adm-link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px 16px;
            margin-bottom: 4px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: #cddcff;
            font: inherit;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            box-sizing: border-box;
        }

            .adm-bottom form {
            width: 100%;
            margin: 0;
        }

        .adm-bottom form .adm-link {
            display: flex;
            align-items: center;
            justify-content: flex-start !important;
            gap: 12px;
            width: 100%;
            text-align: left !important;
            padding: 12px 16px;
        }

        .adm-bottom form .adm-link .txt {
            margin-left: 0 !important;
            text-align: left !important;
        }

        .adm-link:hover {
            background: rgba(255,255,255,.10);
            text-align: left;
            color: #fff;
        }

        .adm-link.aktif {
            background: #2f66c9;
            color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,.25);
        }

        .adm-link svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .adm-link .txt {
            flex: 1;
        }

        .adm-badge {
            background: #ef4444;
            color: #fff;
            border-radius: 999px;
            padding: 1px 8px;
            font-size: 12px;
            font-weight: 700;
        }

        /* BAGIAN KANAN */
        .adm-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .adm-top {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 32px;
            background: rgba(255,255,255,.95);
            border-bottom: 1px solid #e3eaf8;
        }

        .adm-burger {
            display: none;
            background: none;
            border: 0;
            padding: 6px;
            cursor: pointer;
            color: #0f1f45;
        }

        .adm-burger svg {
            width: 24px;
            height: 24px;
        }

        .adm-right {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-left: auto;
        }

        .adm-bell {
            position: relative;
            color: #0f1f45;
            line-height: 0;
        }

        .adm-bell svg {
            width: 24px;
            height: 24px;
        }

        .adm-bell .adm-badge {
            position: absolute;
            top: -6px;
            right: -8px;
            font-size: 10px;
            padding: 0 5px;
        }

        .adm-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .adm-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #1d4ed8;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        overflow: hidden;
        flex-shrink: 0;
        }

        .adm-avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .adm-user .nm {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.2;
        }

        .adm-user .rl {
            font-size: 12px;
            color: #6b7a99;
        }

        .adm-head {
            padding: 24px 32px 0;
        }

        .adm-head h2 {
            margin: 0;
            font-size: 30px;
            font-weight: 700;
            color: #0f1f45;
        }

        .adm-head p {
            margin: 4px 0 0;
            font-size: 16px;
            color: #4a5f93;
        }

        .adm-content {
            flex: 1;
            padding: 24px 32px;
        }

        .adm-foot {
            padding: 16px;
            text-align: center;
            font-size: 12px;
            color: #6b7a99;
            border-top: 1px solid #e3eaf8;
        }

        .adm-overlay {
            display: none;
        }

        /* HP / LAYAR SEMPIT */
        @media (max-width: 1023px) {
            .adm-side {
                position: fixed;
                left: 0;
                top: 0;
                z-index: 40;
                transform: translateX(-100%);
                transition: transform .2s;
            }

            .adm-side.buka {
                transform: translateX(0);
            }

            .adm-burger {
                display: block;
            }

            .adm-overlay.buka {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 30;
                background: rgba(0,0,0,.4);
            }

            .adm-top,
            .adm-head,
            .adm-content {
                padding-left: 16px;
                padding-right: 16px;
            }
        }

        /* CETAK */
        @media print {
            .adm-side,
            .adm-top,
            .adm-foot,
            .adm-overlay {
                display: none !important;
            }

            .adm-content,
            .adm-head {
                padding-left: 0;
                padding-right: 0;
            }
        }
    </style>
</head>

<body>
<div x-data="{ buka: false }" class="adm-wrap">

    <div class="adm-overlay" :class="{ 'buka': buka }" @click="buka = false"></div>

    {{-- SIDEBAR --}}
    <aside class="adm-side" :class="{ 'buka': buka }">

        <div class="adm-logo">
            <div class="adm-brand">
                <div class="adm-brand-icon">S</div>

                <div class="adm-brand-text">
                    <b>SEKENOVA</b>
                    <span>Marketplace Barang Bekas</span>
                </div>
            </div>
        </div>

        <nav class="adm-nav">
            @foreach ($menu as [$nama, $link, $aktif, $ikon])
                <a href="{{ $link }}" class="adm-link {{ $aktif ? 'aktif' : '' }}">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon }}"/>
                    </svg>

                    <span class="txt">{{ $nama }}</span>

                    @if ($nama === 'Verifikasi Barang' && $menungguCount > 0)
                        <span class="adm-badge">{{ $menungguCount }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="adm-bottom">

            <a href="{{ route('profile.edit') }}" class="adm-link">
                <!-- Ikon Profil tetap gunakan yang lama -->
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="txt">Profil</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" style="width: 100%; margin: 0;">
                @csrf

                <button type="submit" class="adm-link"
                    style="display: flex; align-items: center; justify-content: flex-start; width: 100%; text-align: left;">

                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>

                    <span class="txt">Logout</span>
                </button>
            </form>

        </div>
    </aside>

    {{-- KANAN --}}
    <div class="adm-main">

        <header class="adm-top">
            <button type="button" class="adm-burger" @click="buka = true" aria-label="Buka menu">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="adm-right">
                <a href="{{ url('/admin/verifikasi') }}" class="adm-bell" aria-label="Notifikasi">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0"/>
                    </svg>

                    @if ($menungguCount > 0)
                        <span class="adm-badge">{{ $menungguCount }}</span>
                    @endif
                </a>

                <div class="adm-user">
                    @php
                        $navUser = auth()->user();
                        $navFoto = null;

                        if ($navUser->profile_photo) {
                            $navFoto = filter_var($navUser->profile_photo, FILTER_VALIDATE_URL)
                                ? $navUser->profile_photo
                                : \Illuminate\Support\Facades\Storage::disk('supabase')->url($navUser->profile_photo);
                        }
                    @endphp

                    <div class="adm-avatar">
                        @if ($navFoto)
                            <img src="{{ $navFoto }}" alt="Foto profil" class="adm-avatar-img">
                        @else
                            {{ strtoupper(substr($navUser->name, 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <div class="nm">{{ auth()->user()->name }}</div>
                        <div class="rl">Admin</div>
                    </div>
                </div>
            </div>
        </header>

        @isset($header)
            <div class="adm-head">{{ $header }}</div>
        @endisset

        <main class="adm-content">
            {{ $slot }}
        </main>

        <footer class="adm-foot">
            &copy; {{ date('Y') }} SEKENOVA. Every item deserves a second story.
        </footer>

    </div>
</div>
</body>
</html>
