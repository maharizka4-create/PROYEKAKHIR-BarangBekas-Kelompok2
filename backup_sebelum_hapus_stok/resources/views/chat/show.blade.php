
<x-app-layout>
    @php
        $userId = auth()->id();

        $lawanChat = $userId == $conversation->buyer_id
            ? $conversation->seller
            : $conversation->buyer;

        $produk = $conversation->product;
    @endphp

    <div class="min-h-screen bg-slate-100 p-3 sm:p-5">

        <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-lg
                    border border-slate-200 overflow-hidden flex flex-col"
             style="height: calc(100vh - 120px); min-height: 550px;">

            {{-- HEADER --}}
            <div class="flex items-center gap-3 px-4 py-4
                        bg-blue-800 text-white shadow-sm">

                <a href="{{ route('user.chat.index') }}"
                   class="w-10 h-10 rounded-full hover:bg-white/15
                          flex items-center justify-center">

                    <svg width="23" height="23" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m15 18-6-6 6-6"/>
                    </svg>
                </a>

                <div class="w-11 h-11 rounded-full bg-white/20
                            flex items-center justify-center
                            font-bold text-lg border border-white/20">
                    {{ strtoupper(substr($lawanChat->name ?? '?', 0, 1)) }}
                </div>

                <div class="flex-1 min-w-0">
                    <h2 class="font-bold truncate">
                        {{ $lawanChat->name ?? 'Pengguna' }}
                    </h2>
                    <p class="text-xs text-blue-100">
                        Chat SEKENOVA
                    </p>
                </div>

                <div class="hidden sm:block text-xs text-blue-100">
                    SEKENOVA MESSAGING
                </div>
            </div>

            {{-- INFORMASI BARANG --}}
            <div class="flex items-center gap-3 px-4 py-3
                        bg-blue-50 border-b border-blue-100">

                @if ($produk && $produk->imageUrl())
                    <img src="{{ $produk->imageUrl() }}"
                         alt="{{ $produk->name }}"
                         class="w-14 h-14 rounded-xl object-cover bg-white">
                @else
                    <div class="w-14 h-14 rounded-xl bg-white
                                flex items-center justify-center text-blue-500">
                        <span class="text-xs">No Image</span>
                    </div>
                @endif

                <div class="flex-1 min-w-0">
                    <p class="text-xs text-slate-500">
                        Membicarakan barang
                    </p>
                    <h3 class="font-bold text-sm text-slate-800 truncate">
                        {{ $produk->name ?? 'Barang' }}
                    </h3>
                    <p class="text-sm font-bold text-blue-700">
                        Rp {{ number_format($produk->price ?? 0, 0, ',', '.') }}
                    </p>
                </div>

                <span class="hidden sm:inline-block text-xs font-semibold
                             bg-white text-blue-700 px-3 py-2 rounded-lg">
                    Marketplace
                </span>
            </div>

            {{-- AREA PESAN --}}
            <div id="chatMessages"
                 class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4"
                 style="background-color: #edf2fa;">

                <div class="text-center mb-5">
                    <span class="inline-block bg-white/90 text-slate-500
                                 text-[11px] px-4 py-2 rounded-full shadow-sm">
                        Percakapan SEKENOVA
                    </span>
                </div>

                @forelse ($conversation->messages as $message)

                    @php
                        $pesanSaya = $message->sender_id == $userId;
                    @endphp

                    <div class="flex {{ $pesanSaya ? 'justify-end' : 'justify-start' }}">

                        @if (!$pesanSaya)
                            <div class="w-8 h-8 rounded-full bg-blue-200
                                        text-blue-800 flex items-center
                                        justify-center text-xs font-bold
                                        mr-2 shrink-0">
                                {{ strtoupper(substr($lawanChat->name ?? '?', 0, 1)) }}
                            </div>
                        @endif

                        <div class="max-w-[85%] sm:max-w-[65%]
                                    px-4 py-3 shadow-sm
                                    {{ $pesanSaya
                                        ? 'bg-blue-700 text-white rounded-2xl rounded-br-sm'
                                        : 'bg-white text-slate-800 rounded-2xl rounded-bl-sm' }}">

                            <p class="text-sm whitespace-pre-wrap break-words leading-relaxed">{{ $message->body }}</p>

                            <div class="flex items-center justify-end gap-1 mt-2">

                                <span class="text-[10px]
                                    {{ $pesanSaya ? 'text-blue-100' : 'text-slate-400' }}">
                                    {{ $message->created_at->format('H:i') }}
                                </span>

                                @if ($pesanSaya)
                                    <svg width="16" height="12" viewBox="0 0 18 12"
                                         fill="none" stroke="currentColor"
                                         stroke-width="1.5">
                                        @if ($message->read_at)
                                            <path d="m1 6 3 3 6-7"/>
                                            <path d="m7 6 3 3 7-7"/>
                                        @else
                                            <path d="m3 6 3 3 7-7"/>
                                        @endif
                                    </svg>
                                @endif
                            </div>
                        </div>

                    </div>

                @empty

                    <div class="flex justify-center py-12">
                        <div class="bg-white rounded-2xl shadow-sm
                                    p-6 text-center max-w-sm">
                            <div class="text-4xl mb-3">💬</div>
                            <h3 class="font-bold text-slate-700">
                                Mulai Percakapan
                            </h3>
                            <p class="text-sm text-slate-400 mt-2">
                                Sapa {{ $lawanChat->name ?? 'pengguna' }}
                                dan mulai diskusikan barang ini.
                            </p>
                        </div>
                    </div>

                @endforelse
            </div>

            {{-- FORM PESAN --}}
            <div class="bg-white border-t border-slate-200 p-3 sm:p-4">

                @if (session('success'))
                    <p class="text-xs text-green-600 mb-2 px-2">
                        {{ session('success') }}
                    </p>
                @endif

                @if ($errors->has('body'))
                    <p class="text-xs text-red-600 mb-2 px-2">
                        {{ $errors->first('body') }}
                    </p>
                @endif

                <form action="{{ route('user.chat.send', $conversation) }}"
                      method="POST"
                      class="flex items-end gap-3">

                    @csrf

                    <textarea name="body"
                              id="messageInput"
                              rows="1"
                              required
                              maxlength="5000"
                              placeholder="Ketik pesan..."
                              class="flex-1 resize-none rounded-2xl
                                     border-slate-200 bg-slate-50
                                     focus:border-blue-500 focus:ring-blue-500
                                     text-sm px-4 py-3"
                    >{{ old('body') }}</textarea>

                    <button type="submit"
                            class="w-12 h-12 rounded-full bg-blue-700
                                   hover:bg-blue-800 text-white
                                   flex items-center justify-center
                                   shadow-md transition shrink-0"
                            aria-label="Kirim pesan">

                        <svg width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="m22 2-7 20-4-9-9-4Z"/>
                            <path d="M22 2 11 13"/>
                        </svg>
                    </button>

                </form>

                <p class="text-[10px] text-slate-400 text-center mt-2">
                    Pesan melalui SEKENOVA aman dan nyaman.
                </p>
            </div>

        </div>
    </div>

    {{-- AUTO SCROLL DAN ENTER UNTUK KIRIM --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chatMessages = document.getElementById('chatMessages');
            const messageInput = document.getElementById('messageInput');

            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            if (messageInput) {
                messageInput.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter' && !event.shiftKey) {
                        event.preventDefault();
                        this.form.requestSubmit();
                    }
                });
            }
        });
    </script>
</x-app-layout>
