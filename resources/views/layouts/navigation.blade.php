@php
    $u = auth()->user();
    $bisaJual = $u && $u->hasAnyRole(['user', 'penjual']);
    $adaPromosi = \Illuminate\Support\Facades\Route::has('promosi');

    // [nama, alamat, aktif?]
    $menu = [
        ['Home', route('home'), request()->routeIs('home')],
        ['Katalog', route('catalog.index'), request()->routeIs('catalog.*')],
    ];

    if ($bisaJual) {
        $menu[] = ['Beli', route('user.dashboard'), request()->routeIs('user.dashboard', 'user.orders.*', 'user.checkout*')];
        $menu[] = ['Jual', route('user.jual'), request()->routeIs('user.jual', 'user.products.*', 'user.sales.*', 'user.iklan.*', 'penjual.*')];
    }

    if ($adaPromosi) {
        $menu[] = ['Promosi', route('promosi'), request()->routeIs('promosi')];
    }

    $fotoProfil = null;
    if ($u && $u->profile_photo) {
        if (filter_var($u->profile_photo, FILTER_VALIDATE_URL)) {
            $fotoProfil = $u->profile_photo;
        } else {
            try {
                $fotoProfil = \Illuminate\Support\Facades\Storage::disk('supabase')->url($u->profile_photo);
            } catch (\Throwable $e) {
                $fotoProfil = null;
            }
        }
    }
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-blue-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20 gap-4">

            {{-- KIRI: OPSIONAL SIDEBAR TOGGLE + LOGO --}}
            <div class="flex items-center gap-3 min-w-0">
                @if (! empty($showUserSidebarToggle))
                    <button type="button"
                            id="sidebarToggle"
                            onclick="toggleUserSidebar()"
                            aria-label="Buka menu Aktivitas Marketplace"
                            aria-controls="userSidebar"
                            aria-expanded="false"
                            class="w-10 h-10 shrink-0 flex items-center justify-center rounded-xl bg-blue-50 text-blue-800 border border-blue-100 hover:bg-blue-100 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                @endif

                <a href="{{ route('home') }}" class="flex items-center gap-3 no-underline shrink-0">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl flex items-center justify-center text-white font-extrabold text-xl shadow-sm"
                         style="background:#173FAE;">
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

            {{-- NAVIGASI DESKTOP --}}
            <div class="hidden md:flex items-center gap-7">
                @foreach ($menu as [$nama, $url, $aktif])
                    <a href="{{ $url }}"
                       class="py-2 text-sm font-semibold border-b-2 transition {{ $aktif ? 'text-blue-700 border-blue-700' : 'text-slate-700 border-transparent hover:text-blue-700' }}">
                        {{ $nama }}
                    </a>
                @endforeach
            </div>

            {{-- BAGIAN KANAN (DESKTOP) --}}
            <div class="hidden md:flex items-center gap-3 shrink-0">

                @guest

                    <a href="{{ route('login') }}"
                       class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition hover:opacity-95 shadow-sm"
                       style="background:#173FAE;">
                        Daftar
                    </a>

                @else

                    @unless ($bisaJual)
                        {{-- Admin / Admin Keuangan --}}
                        <a href="{{ route('dashboard') }}"
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition hover:opacity-95 shadow-sm"
                           style="background:#173FAE;">
                            Dashboard
                        </a>
                    @endunless

                    {{-- MENU PROFIL --}}
                    <div class="relative" x-data="{ menu: false }" @click.outside="menu = false">
                        <button type="button" @click="menu = !menu"
                                class="flex items-center gap-2.5 rounded-full border border-blue-100 bg-white py-1.5 pl-1.5 pr-3.5 transition hover:bg-blue-50">
                            @if ($fotoProfil)
                                <img src="{{ $fotoProfil }}" alt="{{ $u->name }}"
                                     class="h-8 w-8 rounded-full object-cover border border-blue-100">
                            @else
                                <span class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold text-white"
                                      style="background:#173FAE;">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </span>
                            @endif

                            <span class="max-w-[130px] truncate text-sm font-semibold text-slate-800">
                                {{ $u->name }}
                            </span>

                            <svg class="w-4 h-4 text-slate-400 transition-transform" :class="menu ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="menu" x-transition x-cloak
                             class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-lg">

                            <div class="border-b border-blue-50 px-4 py-3 bg-slate-50/70">
                                <p class="truncate text-sm font-bold text-slate-900">{{ $u->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $u->email }}</p>
                            </div>

                            <a href="{{ route('profile.edit') }}"
                               class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                Profil Saya
                            </a>

                            @if ($bisaJual)
                                <a href="{{ route('user.orders.index') }}"
                                   class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                    Pembelian Saya
                                </a>

                                <a href="{{ route('user.products.index') }}"
                                   class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                    Barang Saya
                                </a>

                                <a href="{{ route('user.iklan.index') }}"
                                   class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                                    Iklan Saya
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="border-t border-blue-50">
                                @csrf
                                <button type="submit"
                                        class="block w-full px-4 py-2.5 text-left text-sm font-semibold text-red-600 hover:bg-red-50">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>

                @endguest

            </div>

            {{-- TOMBOL MENU MOBILE --}}
            <div class="md:hidden flex items-center">
                <button @click="open = !open"
                        type="button"
                        aria-label="Buka menu navigasi"
                        class="p-2 rounded-xl text-slate-700 hover:bg-blue-50 transition">

                    <svg x-show="!open" xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                    <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>

                </button>
            </div>

        </div>
    </div>

    {{-- NAVIGASI MOBILE --}}
    <div x-show="open"
         x-transition
         x-cloak
         class="md:hidden bg-white border-t border-blue-100">

        <div class="px-5 py-4 space-y-2">

            @foreach ($menu as [$nama, $url, $aktif])
                <a href="{{ $url }}"
                   class="block px-3 py-2 rounded-xl text-sm font-semibold transition {{ $aktif ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700' }}">
                    {{ $nama }}
                </a>
            @endforeach

            @guest

                <div class="pt-3 border-t border-slate-100 flex flex-col gap-2.5">

                    <a href="{{ route('login') }}"
                       class="block text-center py-2.5 rounded-xl border border-blue-200 text-blue-700 font-semibold text-sm">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="block text-center py-2.5 rounded-xl text-white font-semibold text-sm"
                       style="background:#173FAE;">
                        Daftar
                    </a>

                </div>

            @else

                <div class="pt-3 border-t border-slate-100 space-y-2">

                    <div class="px-3 py-2 rounded-xl bg-slate-50">
                        <div class="text-xs text-slate-500">Masuk sebagai</div>
                        <div class="font-bold text-sm text-slate-900 mt-0.5">
                            {{ $u->name }}
                        </div>
                    </div>

                    @unless ($bisaJual)
                        <a href="{{ route('dashboard') }}"
                           class="block text-center py-2.5 rounded-xl text-white font-semibold text-sm"
                           style="background:#173FAE;">
                            Dashboard
                        </a>
                    @endunless

                    <a href="{{ route('profile.edit') }}"
                       class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                        Profil Saya
                    </a>

                    @if ($bisaJual)
                        <a href="{{ route('user.orders.index') }}"
                           class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            Pembelian Saya
                        </a>

                        <a href="{{ route('user.products.index') }}"
                           class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            Barang Saya
                        </a>

                        <a href="{{ route('user.iklan.index') }}"
                           class="block px-3 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-blue-50 hover:text-blue-700">
                            Iklan Saya
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf

                        <button type="submit"
                                class="w-full py-2.5 rounded-xl border border-red-200 text-red-600 font-semibold text-sm hover:bg-red-50">
                            Logout
                        </button>
                    </form>

                </div>

            @endguest

        </div>
    </div>
</nav>
