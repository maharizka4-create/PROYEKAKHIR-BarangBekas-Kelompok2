@php
    $u = auth()->user();
    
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
     class="fixed inset-0 hidden"
     style="z-index:9998; background:rgba(15,23,42,.48); backdrop-filter:blur(2px);">
</div>

{{-- SIDEBAR --}}
<aside id="userSidebar"
    class="fixed inset-y-0 left-0 flex flex-col
           -translate-x-full transform transition-transform duration-300 ease-in-out
           overflow-x-hidden overflow-y-auto text-white shadow-2xl"
    style="
        z-index:9999;
        width:250px;
        max-width:85vw;
        box-sizing:border-box;
        background:linear-gradient(160deg,#10275B 0%,#173FAE 58%,#285CE0 100%);
    ">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between
                border-b border-white/15 px-4 py-4">

        <a href="{{ route('home') }}"
           onclick="toggleUserSidebar(false)"
           class="flex min-w-0 items-center gap-3">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center
                        rounded-xl bg-white text-xl font-extrabold text-blue-900 shadow">
                S
            </div>

            <span class="truncate text-lg font-extrabold tracking-wider text-white">
                SEKENOVA
            </span>
        </a>

        <button type="button"
            onclick="toggleUserSidebar(false)"
            aria-label="Tutup sidebar"
            class="ml-2 flex h-9 w-9 shrink-0 items-center justify-center
                   rounded-lg text-white/80 transition hover:bg-white/15 hover:text-white">

            <svg width="21" height="21" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- INFORMASI USER --}}
    @if ($u)
        <div class="mx-3 mt-4 mb-4 shrink-0 rounded-xl
                    border border-white/20 bg-white/10 p-3">

            <div class="flex min-w-0 items-center gap-3">

                <div class="flex h-10 w-10 shrink-0 items-center justify-center
                            overflow-hidden rounded-full bg-white text-blue-900 font-bold">
                    @if ($fotoProfil)
                        <img src="{{ $fotoProfil }}"
                             alt="Foto profil {{ $u->name }}"
                             class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(substr($u->name, 0, 1)) }}
                    @endif
                </div>  

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-bold text-white">
                        {{ $u->name }}
                    </p>

                    <p class="truncate text-xs text-blue-100">
                        {{ $u->email }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- LABEL MENU --}}
    <div class="shrink-0 px-5 pb-2">
        <p class="text-[10px] font-bold uppercase tracking-[1.5px] text-blue-200/90">
            Menu Navigasi
        </p>
    </div>

    {{-- DAFTAR MENU --}}
    <nav class="flex-1 space-y-1 px-3 pb-5">

        @foreach ($menus as [$label, $routeName, $pattern, $icon, $requiresLogin])

            @php
                $targetRoute = ($requiresLogin && !$u) ? 'login' : $routeName;
                $isActive = request()->routeIs($pattern);
            @endphp

            @if (\Illuminate\Support\Facades\Route::has($targetRoute))

                <a href="{{ route($targetRoute) }}"
                   onclick="toggleUserSidebar(false)"
                   class="group flex min-h-[48px] w-full min-w-0 items-center gap-3
                          rounded-xl px-3 py-2 transition duration-200
                          {{ $isActive
                              ? 'bg-white/20 text-white shadow-sm'
                              : 'text-blue-50 hover:bg-white/10 hover:text-white' }}">

                    {{-- ICON --}}
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center
                                 rounded-lg transition
                                 {{ $isActive
                                     ? 'bg-white/20'
                                     : 'bg-white/10 group-hover:bg-white/20' }}">

                        @switch($icon)

                            @case('home')
                                <svg width="19" height="19" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m3 10 9-7 9 7"/>
                                    <path d="M5 9v12h14V9"/>
                                    <path d="M9 21v-7h6v7"/>
                                </svg>
                                @break

                            @case('shopping-bag')
                                <svg width="19" height="19" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M5 8h14l1 13H4L5 8Z"/>
                                    <path d="M9 8a3 3 0 0 1 6 0"/>
                                </svg>
                                @break

                            @case('layout-dashboard')
                                <svg width="19" height="19" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="3" width="8" height="8" rx="2"/>
                                    <rect x="13" y="3" width="8" height="5" rx="2"/>
                                    <rect x="13" y="10" width="8" height="11" rx="2"/>
                                    <rect x="3" y="13" width="8" height="8" rx="2"/>
                                </svg>
                                @break

                            @case('package')
                                <svg width="19" height="19" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                                    <path d="M3 8v9l9 5 9-5V8M12 13v9"/>
                                </svg>
                                @break

                            @case('plus-circle')
                                <svg width="19" height="19" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 8v8M8 12h8"/>
                                </svg>
                                @break

                            @case('boxes')
                                <svg width="19" height="19" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                                    <path d="M3 8v9l9 5 9-5V8"/>
                                </svg>
                                @break

                            @case('clipboard-list')
                                <svg width="19" height="19" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <rect x="5" y="4" width="14" height="17" rx="2"/>
                                    <path d="M9 4V2h6v2M9 10h6M9 14h6M9 18h3"/>
                                </svg>
                                @break

                            @case('megaphone')
                                <svg width="19" height="19" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="m3 11 18-5v12L3 13v-2Z"/>
                                    <path d="m7 14 2 7h4l-3-8"/>
                                    <path d="M21 10v4"/>
                                </svg>
                                @break

                            @case('message-circle')
                                <svg width="19" height="19" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5
                                        8.4 8.4 0 0 1-4-.95L3 21l1.95-5.5
                                        A8.5 8.5 0 1 1 21 11.5Z"/>
                                </svg>
                                @break

                        @endswitch
                    </span>

                    {{-- NAMA MENU --}}
                    <span class="min-w-0 flex-1 truncate text-sm font-semibold">
                        {{ $label }}
                    </span>

                    {{-- INDIKATOR AKTIF --}}
                    @if ($isActive)
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-white"></span>
                    @endif

                </a>

            @endif

        @endforeach

    </nav>
</aside>

{{-- JAVASCRIPT --}}
<script>
    function toggleUserSidebar(forceOpen = null) {
        const sidebar = document.getElementById('userSidebar');
        const overlay = document.getElementById('userSidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');

        if (!sidebar || !overlay) return;

        const isOpen = !sidebar.classList.contains('-translate-x-full');
        const shouldOpen = forceOpen === null ? !isOpen : forceOpen;

        sidebar.classList.toggle('-translate-x-full', !shouldOpen);
        overlay.classList.toggle('hidden', !shouldOpen);

        document.body.style.overflow = shouldOpen ? 'hidden' : '';

        toggle?.setAttribute('aria-expanded', String(shouldOpen));
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            toggleUserSidebar(false);
        }
    });
</script>