@php
    $u = auth()->user();

    $menus = [
        ['Home', 'home', 'home', 'home', false],
        ['Katalog Barang', 'catalog.index', 'catalog.*', 'shopping-bag', false],
        ['Dashboard Saya', 'user.dashboard', 'user.dashboard', 'layout-dashboard', true],
        ['Pembelian Saya', 'user.orders.index', 'user.orders.*', 'package', true],
        ['Jual Barang', 'user.jual', 'user.jual', 'plus-circle', true],
        ['Barang Saya', 'user.products.index', 'user.products.*', 'boxes', true],
        ['Pesanan Masuk', 'user.sales.orders.index', 'user.sales.*', 'clipboard-list', true],
        ['Iklan Saya', 'user.iklan.index', 'user.iklan.*', 'megaphone', true],
        ['Chat', 'user.chat.index', 'user.chat.*', 'message-circle', true],
    ];
@endphp

{{-- OVERLAY --}}
<div id="userSidebarOverlay"
     onclick="toggleUserSidebar(false)"
     class="fixed inset-0 hidden bg-slate-950/65 backdrop-blur-sm"
     style="z-index:9998;">
</div>

{{-- SIDEBAR --}}
<aside id="userSidebar"
    class="fixed inset-y-0 left-0 w-72 max-w-[85vw]
           shadow-2xl -translate-x-full
           transform transition-transform duration-300 ease-in-out
           overflow-y-auto text-white"
    style="position:fixed; top:0; left:0; bottom:0;
           z-index:9999;
           background:linear-gradient(160deg,#10275B 0%,#173FAE 58%,#285CE0 100%);">

    {{-- HEADER --}}
    <div class="flex items-center justify-between px-5 py-6 border-b border-white/15">

        <a href="{{ route('home') }}"
           onclick="toggleUserSidebar(false)"
           class="text-2xl font-extrabold tracking-widest text-white">
            SEKENOVA
        </a>

        <button type="button"
                onclick="toggleUserSidebar(false)"
                aria-label="Tutup sidebar"
                class="p-2 rounded-xl text-white/80 hover:text-white
                       hover:bg-white/15 transition">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="22" height="22"
                 viewBox="0 0 24 24"
                 fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- INFORMASI USER --}}
    @if ($u)
            <div class="mt-4 mb-2 p-3 rounded-2xl
                        bg-white/10 border border-white/30"
                style="margin-left: 20px; margin-right: 20px;">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-white/20
                            flex items-center justify-center
                            font-bold text-white border border-white/20">
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="font-bold text-sm text-white truncate">
                        {{ $u->name }}
                    </p>

                    <p class="text-xs text-blue-100 truncate">
                        {{ $u->email }}
                    </p>
                </div>
            </div>
        </div>
    @endif


    {{-- DAFTAR MENU --}}
    <nav class="px-4 pt-2 pb-6 space-y-2">

        @foreach ($menus as [$label, $routeName, $pattern, $icon, $requiresLogin])

            @php
                $targetRoute = ($requiresLogin && !$u)
                    ? 'login'
                    : $routeName;

                $isActive = request()->routeIs($pattern);
            @endphp

            @if (\Illuminate\Support\Facades\Route::has($targetRoute))

                <a href="{{ route($targetRoute) }}"
                onclick="toggleUserSidebar(false)"
                class="flex items-center gap-3 px-4 py-3 rounded-xl
                    text-white font-semibold
                    bg-transparent
                    hover:bg-white/20
                    transition duration-200"

                    {{-- ICON MENU --}}
                    <span class="flex items-center justify-center
                                w-10 h-10 min-w-[40px] rounded-xl
                                {{ $isActive
                                    ? 'bg-white/20 text-white'
                                    : 'bg-white/10 text-white group-hover:bg-white/20' }}">

                        @switch($icon)

                            @case('home')
                                <svg width="21" height="21" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="m3 10 9-7 9 7"/>
                                    <path d="M5 9v12h14V9"/>
                                    <path d="M9 21v-7h6v7"/>
                                </svg>
                                @break

                            @case('shopping-bag')
                                <svg width="21" height="21" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 8h14l1 13H4L5 8Z"/>
                                    <path d="M9 8a3 3 0 0 1 6 0"/>
                                </svg>
                                @break

                            @case('layout-dashboard')
                                <svg width="21" height="21" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <rect x="3" y="3" width="8" height="8" rx="2"/>
                                    <rect x="13" y="3" width="8" height="5" rx="2"/>
                                    <rect x="13" y="10" width="8" height="11" rx="2"/>
                                    <rect x="3" y="13" width="8" height="8" rx="2"/>
                                </svg>
                                @break

                            @case('package')
                                <svg width="21" height="21" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                                    <path d="M3 8v9l9 5 9-5V8"/>
                                    <path d="M12 13v9"/>
                                </svg>
                                @break

                            @case('plus-circle')
                                <svg width="21" height="21" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 8v8M8 12h8"/>
                                </svg>
                                @break

                            @case('boxes')
                                <svg width="21" height="21" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linejoin="round">
                                    <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                                    <path d="M3 8v9l9 5 9-5V8"/>
                                    <path d="M7.5 10.5 16.5 5.5"/>
                                </svg>
                                @break

                            @case('clipboard-list')
                                <svg width="21" height="21" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="5" y="4" width="14" height="17" rx="2"/>
                                    <path d="M9 4V2h6v2M9 10h6M9 14h6M9 18h3"/>
                                </svg>
                                @break

                            @case('megaphone')
                                <svg width="21" height="21" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="m3 11 18-5v12L3 13v-2Z"/>
                                    <path d="m7 14 2 7h4l-3-8"/>
                                    <path d="M21 10v4"/>
                                </svg>
                                @break

                                @case('message-circle')
                                    <svg width="21" height="21" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5
                                                8.4 8.4 0 0 1-4-.95L3 21l1.95-5.5
                                                A8.4 8.4 0 0 1 4 11.5
                                                8.5 8.5 0 0 1 12.5 3
                                                8.5 8.5 0 0 1 21 11.5Z"/>
                                    </svg>
                                 @break

                        @endswitch

                    </span>

                    {{-- NAMA MENU --}}
                    <span class="flex-1">
                        {{ $label }}
                    </span>

                    @if ($isActive)
                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                    @endif

                </a>

            @endif

        @endforeach

    </nav>


</aside>

{{-- JAVASCRIPT SIDEBAR --}}
<script>
    function toggleUserSidebar(forceOpen = null) {
        const sidebar = document.getElementById('userSidebar');
        const overlay = document.getElementById('userSidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');

        if (!sidebar || !overlay) return;

        const isOpen = !sidebar.classList.contains('-translate-x-full');

        const shouldOpen = forceOpen === null
            ? !isOpen
            : forceOpen;

        sidebar.classList.toggle('-translate-x-full', !shouldOpen);
        overlay.classList.toggle('hidden', !shouldOpen);

        toggle?.setAttribute('aria-expanded', String(shouldOpen));

        document.body.style.overflow = shouldOpen ? 'hidden' : '';
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            toggleUserSidebar(false);
        }
    });
</script>