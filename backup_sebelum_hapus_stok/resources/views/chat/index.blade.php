
<x-app-layout>
    <div class="min-h-screen bg-slate-100 p-3 sm:p-5">

        <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-lg
                    border border-slate-200 overflow-hidden
                    flex flex-col md:flex-row"
             style="height: calc(100vh - 120px); min-height: 550px;">

            {{-- SIDEBAR DAFTAR CHAT --}}
            <aside class="w-full md:w-96 border-r border-slate-200
                          flex flex-col bg-white">

                {{-- HEADER --}}
                <div class="p-5 bg-blue-800 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-xl font-extrabold tracking-wide">
                                SEKENOVA CHAT
                            </h1>
                            <p class="text-xs text-blue-100 mt-1">
                                Ruang komunikasi pembeli dan penjual
                            </p>
                        </div>

                        <div class="w-10 h-10 rounded-full bg-white/15
                                    flex items-center justify-center">
                            <svg width="22" height="22" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5
                                         8.4 8.4 0 0 1-4-.95L3 21l1.95-5.5
                                         A8.4 8.4 0 0 1 4 11.5
                                         8.5 8.5 0 0 1 12.5 3
                                         8.5 8.5 0 0 1 21 11.5Z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- PENCARIAN --}}
                <div class="p-4 bg-slate-50 border-b border-slate-200">
                    <div class="flex items-center gap-3 bg-white rounded-xl
                                border border-slate-200 px-4 py-3">
                        <svg width="19" height="19" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>

                        <input type="text"
                               id="searchChat"
                               placeholder="Cari percakapan..."
                               class="w-full border-0 p-0 text-sm focus:ring-0">
                    </div>
                </div>

                {{-- JUDUL --}}
                <div class="px-5 py-3 flex justify-between items-center">
                    <h2 class="font-bold text-slate-700">
                        Semua Pesan
                    </h2>
                    <span class="text-xs text-slate-400">
                        {{ $conversations->count() }} chat
                    </span>
                </div>

                {{-- LIST CHAT --}}
                <div class="flex-1 overflow-y-auto" id="chatList">

                    @forelse ($conversations as $conversation)

                        @php
                            $lawanChat = auth()->id() == $conversation->buyer_id
                                ? $conversation->seller
                                : $conversation->buyer;

                            $pesanTerakhir = $conversation->messages->first();
                        @endphp

                        <a href="{{ route('user.chat.show', $conversation) }}"
                           class="chat-item flex items-center gap-3 px-4 py-4
                                  border-b border-slate-100 hover:bg-blue-50
                                  transition">

                            <div class="w-12 h-12 rounded-full bg-blue-100
                                        text-blue-700 flex items-center
                                        justify-center font-bold text-lg shrink-0">
                                {{ strtoupper(substr($lawanChat->name ?? '?', 0, 1)) }}
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between gap-2">
                                    <h3 class="font-bold text-sm text-slate-800 truncate">
                                        {{ $lawanChat->name ?? 'Pengguna' }}
                                    </h3>

                                    <span class="text-[10px] text-slate-400 shrink-0">
                                        {{ $pesanTerakhir?->created_at?->format('H:i') }}
                                    </span>
                                </div>

                                <p class="text-xs text-blue-700 font-semibold mt-1 truncate">
                                    {{ $conversation->product->name ?? 'Barang' }}
                                </p>

                                <p class="text-xs text-slate-500 mt-1 truncate">
                                    @if ($pesanTerakhir)
                                        {{ $pesanTerakhir->sender_id == auth()->id() ? 'Anda: ' : '' }}{{ $pesanTerakhir->body }}
                                    @else
                                        Mulai percakapan...
                                    @endif
                                </p>
                            </div>
                        </a>

                    @empty

                        <div class="px-6 py-14 text-center">
                            <div class="text-4xl mb-3">💬</div>

                            <h3 class="font-bold text-slate-700">
                                Belum Ada Percakapan
                            </h3>

                            <p class="text-xs text-slate-400 mt-2">
                                Mulai hubungi penjual melalui produk yang kamu minati.
                            </p>

                            <a href="{{ route('catalog.index') }}"
                               class="inline-block mt-5 bg-blue-700 text-white
                                      px-5 py-2.5 rounded-xl text-sm font-semibold">
                                Jelajahi Katalog
                            </a>
                        </div>

                    @endforelse
                </div>
            </aside>

            {{-- AREA KANAN --}}
            <section class="hidden md:flex flex-1 flex-col items-center
                            justify-center text-center p-8 bg-slate-50">

                <div class="w-24 h-24 rounded-full bg-blue-100
                            flex items-center justify-center text-blue-700 mb-6">
                    <svg width="48" height="48" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.4">
                        <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5
                                 8.4 8.4 0 0 1-4-.95L3 21l1.95-5.5
                                 A8.4 8.4 0 0 1 4 11.5
                                 8.5 8.5 0 0 1 12.5 3
                                 8.5 8.5 0 0 1 21 11.5Z"/>
                    </svg>
                </div>

                <h2 class="text-2xl font-extrabold text-slate-800">
                    Terhubung Lebih Mudah di SEKENOVA
                </h2>

                <p class="text-slate-500 text-sm mt-3 max-w-md leading-relaxed">
                    Terima kasih telah menghubungi kami,ada yang bisa kami bantu atau Diskusikan produk, tanyakan informasi
                    barang, dan bangun komunikasi sebelum bertransaksi.
                </p>

                <div class="mt-7 px-5 py-3 bg-white rounded-xl
                            border border-slate-200 text-xs text-slate-500">
                    Komunikasi mudah, belanja lebih nyaman.
                </div>
            </section>

        </div>
    </div>

    {{-- PENCARIAN CHAT --}}
    <script>
        document.getElementById('searchChat')?.addEventListener('input', function () {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll('.chat-item').forEach(function (item) {
                item.style.display = item.innerText.toLowerCase().includes(keyword)
                    ? ''
                    : 'none';
            });
        });
    </script>
</x-app-layout>
