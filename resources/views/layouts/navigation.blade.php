<nav x-data="{ open: false }" class="bg-white border-b border-blue-100 shadow-sm relative z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            {{-- LOGO --}}
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-3 no-underline">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white font-extrabold text-xl"
                         style="background:#173FAE;">
                        S
                    </div>

                    <div>
                        <div class="text-xl font-extrabold tracking-widest text-black">
                            SEKENOVA
                        </div>
                        <div class="text-xs text-blue-600">
                            Every item deserves a second story
                        </div>
                    </div>
                </a>
            </div>

            {{-- NAVIGASI DESKTOP --}}
            <div class="hidden sm:flex items-center gap-8">

                <a href="{{ route('home') }}"
                   class="text-sm font-semibold transition hover:text-blue-700
                   {{ request()->routeIs('home') ? 'text-blue-700' : 'text-gray-800' }}">
                    Beranda
                </a>

                <a href="{{ route('catalog.index') }}"
                   class="text-sm font-semibold transition hover:text-blue-700
                   {{ request()->routeIs('catalog.*') ? 'text-blue-700' : 'text-gray-800' }}">
                    Katalog
                </a>

            </div>

            {{-- TOMBOL BERDASARKAN STATUS LOGIN --}}
            <div class="hidden sm:flex items-center gap-3">

                @guest

                    {{-- BELUM LOGIN --}}
                    <a href="{{ route('login') }}"
                       class="px-5 py-2.5 rounded-xl text-sm font-semibold text-gray-800 hover:text-blue-700 transition">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition hover:bg-blue-800"
                       style="background:#173FAE;">
                        Daftar
                    </a>

                @else

                    {{-- SUDAH LOGIN --}}
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white transition hover:bg-blue-800"
                       style="background:#173FAE;">
                        Dashboard
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl text-sm font-semibold border border-red-200 text-red-600 hover:bg-red-50 transition">
                            Logout
                        </button>
                    </form>

                @endguest

            </div>

            {{-- TOMBOL MENU MOBILE --}}
            <div class="sm:hidden flex items-center">
                <button @click="open = !open"
                        class="p-2 rounded-lg text-gray-700 hover:bg-blue-50">

                    <svg x-show="!open" xmlns="http://www.w3.org/2000/svg"
                         class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                    <svg x-show="open" xmlns="http://www.w3.org/2000/svg"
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
         class="sm:hidden bg-white border-t border-blue-100">

        <div class="px-5 py-4 space-y-3">

            <a href="{{ route('home') }}"
               class="block py-2 text-sm font-semibold text-gray-800 hover:text-blue-700">
                Beranda
            </a>

            <a href="{{ route('catalog.index') }}"
               class="block py-2 text-sm font-semibold text-gray-800 hover:text-blue-700">
                Katalog
            </a>

            @guest

                <div class="pt-3 border-t border-gray-100 flex flex-col gap-3">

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

                <div class="pt-3 border-t border-gray-100 space-y-3">

                    <div class="text-sm text-gray-500">
                        Masuk sebagai
                        <div class="font-bold text-gray-900 mt-1">
                            {{ Auth::user()->name }}
                        </div>
                    </div>

                    <a href="{{ route('dashboard') }}"
                       class="block text-center py-2.5 rounded-xl text-white font-semibold text-sm"
                       style="background:#173FAE;">
                        Dashboard
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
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