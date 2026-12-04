@php
    $u = auth()->user();
    $bisaJual = $u && $u->hasAnyRole(['user', 'penjual']);
    $adaPromosi = \Illuminate\Support\Facades\Route::has('promosi');

    // Menu navigasi
    $menu = [
        ['Home', route('home'), request()->routeIs('home')],
        ['Katalog', route('catalog.index'), request()->routeIs('catalog.*')],
    ];

    if ($bisaJual) {
        $menu[] = [
            'Beli',
            route('user.dashboard'),
            request()->routeIs('user.dashboard', 'user.orders.*', 'user.checkout*')
        ];

        $menu[] = [
            'Jual',
            route('user.jual'),
            request()->routeIs('user.jual', 'user.products.*', 'user.sales.*', 'user.iklan.*', 'penjual.*')
        ];
    }

    if ($adaPromosi) {
        $menu[] = [
            'Promosi',
            route('promosi'),
            request()->routeIs('promosi')
        ];
    }

    // URL FOTO PROFIL
    $fotoProfil = null;

    if ($u && $u->profile_photo) {
        if (filter_var($u->profile_photo, FILTER_VALIDATE_URL)) {
            $fotoProfil = $u->profile_photo;
        } else {
            try {
                $fotoProfil = \Illuminate\Support\Facades\Storage::disk('supabase')
                    ->url($u->profile_photo);
            } catch (\Throwable $e) {
                $fotoProfil = null;
            }
        }
    }

    // Inisial pengguna jika belum memiliki foto
    $inisial = $u
        ? strtoupper(substr($u->name, 0, 1))
        : '';
@endphp

<nav
    x-data="{ open: false }"
    class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-blue-100 shadow-sm"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center h-20 gap-4">

            {{-- KIRI: SIDEBAR DAN LOGO --}}
            <div class="flex items-center gap-3 min-w-0">

                @if (auth()->guest() || $bisaJual)
                    <button
                        type="button"
                        id="sidebarToggle"
                        onclick="toggleUserSidebar()"
                        aria-label="Buka menu Aktivitas Marketplace"
                        aria-controls="userSidebar"
                        aria-expanded="false"
                        class="w-10 h-10 shrink-0 flex items-center justify-center rounded-xl bg-blue-50 text-blue-800 border border-blue-100 hover:bg-blue-100 transition"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="22"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                @endif

                <a href="{{ route('home') }}" class="flex items-center gap-3 no-underline shrink-0">

                    <div
                        class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl flex items-center justify-center text-white font-extrabold text-xl shadow-sm"
                        style="background:#173FAE;"
                    >
                        S
                    </div>

                    <div>
                        <div class="text-lg sm:text-xl font-extrabold tracking-widest text-slate-900 leading-tight">
                            SEKENOVA
                        </div>

                        <div class="hidden sm:block text-[11px] text-blue-600 leading-tight">
                            Every item deserves a second story
                        </div>
                    </div>

                </a>
            </div>

            {{-- NAVIGASI DESKTOP ADMIN --}}
            @if (!$bisaJual && !auth()->guest())
                <div class="hidden md:flex items-center gap-7">

                    @foreach ($menu as [$nama, $url, $aktif])
                        <a
                            href="{{ $url }}"
                            class="py-2 text-sm font-semibold border-b-2 transition
                            {{ $aktif
                                ? 'text-blue-700 border-blue-700'
                                : 'text-slate-700 border-transparent hover:text-blue-700' }}"
                        >
                            {{ $nama }}
                        </a>
                    @endforeach

                </div>
            @endif

            {{-- ==========================================
                 BAGIAN KANAN - MOBILE
            =========================================== --}}
            <div class="flex md:hidden items-center gap-2 shrink-0">

                @guest

                    <a
                        href="{{ route('login') }}"
                        class="px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-blue-50 transition"
                    >
                        Masuk
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="px-3 py-2 rounded-lg text-sm font-semibold !text-white shadow-sm"
                        style="background:#173FAE;"
                    >
                        Daftar
                    </a>

                @else

                    <div
                        class="relative"
                        x-data="{ menuMobile: false }"
                        @click.outside="menuMobile = false"
                    >

                        <button
                            type="button"
                            @click="menuMobile = !menuMobile"
                            aria-label="Menu akun"
                            class="flex items-center justify-center rounded-full border-2 border-blue-200 shadow-sm"
                            style="background:#173FAE; width:42px; height:42px;"
                        >
                            @if ($fotoProfil)
                                <img
                                    src="{{ $fotoProfil }}"
                                    alt="Foto profil {{ $u->name }}"
                                    class="h-full w-full rounded-full object-cover"
                                >
                            @else
                                <span class="text-sm font-extrabold text-white">
                                    {{ $inisial }}
                                </span>
                            @endif
                        </button>

                        <div
                            x-show="menuMobile"
                            x-transition
                            x-cloak
                            class="absolute right-0 top-full mt-2 w-60 overflow-hidden rounded-xl border border-blue-100 bg-white shadow-lg z-50"
                        >

                            <div class="px-4 py-3 border-b border-slate-100">
                                <p class="text-sm font-bold text-slate-900 truncate">
                                    {{ $u->name }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-500 truncate">
                                    {{ $u->email }}
                                </p>
                            </div>

                            <div class="px-2 py-2 space-y-1">

                                {{-- Menu navigasi untuk admin (di desktop tampil di navbar) --}}
                                @unless ($bisaJual)
                                    @foreach ($menu as [$nama, $url, $aktif])
                                        <a
                                            href="{{ $url }}"
                                            class="block px-3 py-2.5 rounded-lg text-sm font-semibold transition
                                            {{ $aktif ? 'bg-blue-50 text-blue-700' : 'text-slate-800 hover:bg-blue-50' }}"
                                        >
                                            {{ $nama }}
                                        </a>
                                    @endforeach

                                    <a
                                        href="{{ route('dashboard') }}"
                                        class="block px-3 py-2.5 rounded-lg text-sm font-semibold text-white text-center"
                                        style="background:#173FAE;"
                                    >
                                        Dashboard
                                    </a>
                                @endunless

                                <a
                                    href="{{ route('profile.edit') }}"
                                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold text-slate-800 hover:bg-blue-50 transition"
                                >
                                    <svg
                                        width="17"
                                        height="17"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <circle cx="12" cy="8" r="4"/>
                                        <path d="M5 21a7 7 0 0 1 14 0"/>
                                    </svg>
                                    Profil Saya
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('logout') }}"
                                    class="border-t border-slate-100 pt-2 mt-2"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-2.5 px-3 py-2.5 rounded-lg text-left text-sm font-semibold text-red-600 hover:bg-red-50 transition"
                                    >
                                        <svg
                                            width="17"
                                            height="17"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                            <path d="M16 17l5-5-5-5"/>
                                            <path d="M21 12H9"/>
                                        </svg>
                                        Logout
                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                @endguest

            </div>

            {{-- ==========================================
                 BAGIAN KANAN - DESKTOP
            =========================================== --}}
            <div class="hidden md:flex items-center gap-3 shrink-0">

                @guest

                    <a
                        href="{{ route('login') }}"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition"
                    >
                        Masuk
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold !text-white transition hover:opacity-95 shadow-sm"
                        style="background:#173FAE;"
                    >
                        Daftar
                    </a>

                @else

                    @unless ($bisaJual)
                        <a
                            href="{{ route('dashboard') }}"
                            class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition hover:opacity-95 shadow-sm"
                            style="background:#173FAE;"
                        >
                            Dashboard
                        </a>
                    @endunless

                    {{-- MENU PROFIL UNTUK SEMUA ROLE --}}
                    <div
                        class="relative"
                        x-data="{ menu: false }"
                        @click.outside="menu = false"
                    >

                        <button
                            type="button"
                            @click="menu = !menu"
                            class="flex items-center gap-2.5 rounded-full border border-blue-200 px-3 py-2 shadow-sm transition duration-200 hover:shadow-md"
                            style="background:#173FAE;"
                        >

                            {{-- FOTO PROFIL --}}
                            @if ($fotoProfil)

                                <img
                                    src="{{ $fotoProfil }}"
                                    alt="Foto profil {{ $u->name }}"
                                    class="h-9 w-9 shrink-0 rounded-full object-cover border-2 border-white"
                                >

                            @else

                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-sm font-extrabold"
                                    style="color:#173FAE;"
                                >
                                    {{ $inisial }}
                                </span>

                            @endif

                            <span class="max-w-[120px] truncate text-sm font-bold text-white">
                                {{ $u->name }}
                            </span>

                            <svg
                                class="h-4 w-4 text-white transition-transform"
                                :class="menu ? 'rotate-180' : ''"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"
                                />
                            </svg>

                        </button>

                        {{-- DROPDOWN PROFIL --}}
                        <div
                            x-show="menu"
                            x-transition
                            x-cloak
                            class="absolute right-0 top-full mt-2 w-56 overflow-hidden rounded-xl border border-blue-100 bg-white shadow-lg z-50"
                        >

                            {{-- INFORMASI AKUN --}}
                            <div class="px-4 py-3 border-b border-slate-100">

                                <div class="flex items-center gap-3">

                                    @if ($fotoProfil)
                                        <img
                                            src="{{ $fotoProfil }}"
                                            alt="Foto profil"
                                            class="h-11 w-11 rounded-full object-cover border border-blue-100"
                                        >
                                    @else
                                        <span
                                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-blue-100 text-lg font-bold text-blue-700"
                                        >
                                            {{ $inisial }}
                                        </span>
                                    @endif

                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900 truncate">
                                            {{ $u->name }}
                                        </p>

                                        <p class="mt-0.5 text-xs text-slate-500 truncate">
                                            {{ $u->email }}
                                        </p>
                                    </div>

                                </div>

                            </div>

                            {{-- MENU AKUN --}}
                            <div class="px-2 py-2 space-y-1">

                                <a
                                    href="{{ route('profile.edit') }}"
                                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold text-slate-800 hover:bg-blue-50 transition"
                                >

                                    <svg
                                        width="17"
                                        height="17"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <circle cx="12" cy="8" r="4"/>
                                        <path d="M5 21a7 7 0 0 1 14 0"/>
                                    </svg>

                                    Profil Saya

                                </a>

                                {{-- LOGOUT --}}
                                <form
                                    method="POST"
                                    action="{{ route('logout') }}"
                                    class="border-t border-slate-100 pt-2 mt-2"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-2.5 px-3 py-2.5 rounded-lg text-left text-sm font-semibold text-red-600 hover:bg-red-50 transition"
                                    >

                                        <svg
                                            width="17"
                                            height="17"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.8"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                            <path d="M16 17l5-5-5-5"/>
                                            <path d="M21 12H9"/>
                                        </svg>

                                        Logout

                                    </button>
                                </form>

                            </div>

                        </div>

                    </div>

                @endguest

            </div>
        </div>
    </div>
</nav>

{{-- SIDEBAR GLOBAL KHUSUS USER --}}
@if (auth()->guest() || $bisaJual)
    @include('layouts.user-sidebar')
@endif