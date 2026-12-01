<x-admin-layout>
    <x-slot name="header">
        <h2>Kelola User</h2>
        <p>Atur role, status, dan akun pengguna SEKENOVA.</p>
    </x-slot>

    {{-- Sembunyikan tulisan "Showing ... results" bawaan Laravel --}}
    <style>
        .paging p { display: none; }
    </style>

    <div class="space-y-6">

        {{-- Pesan --}}
        @if (session('status'))
            <p class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 ring-1 ring-emerald-100">{{ session('status') }}</p>
        @endif
        @if (session('error'))
            <p class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-700 ring-1 ring-red-100">{{ session('error') }}</p>
        @endif
        @if ($errors->any())
            <p class="rounded-xl bg-red-50 px-4 py-3 text-sm font-medium text-red-700 ring-1 ring-red-100">{{ $errors->first() }}</p>
        @endif

        {{-- FILTER --}}
        <form method="GET" class="flex flex-col gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-100 lg:flex-row">
            <div class="relative flex-1">
                <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.3-4.3"/>
                </svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
                       class="w-full rounded-xl border-slate-200 py-3 pl-12 text-sm focus:border-blue-600 focus:ring-blue-600">
            </div>

            <select name="role"
                    class="rounded-xl border-slate-200 py-3 text-sm focus:border-blue-600 focus:ring-blue-600 lg:w-64">
                <option value="">Semua role</option>
                @foreach (\App\Models\User::ROLES as $r)
                    <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
                @endforeach
            </select>

            <button type="submit"
                    class="flex items-center justify-center gap-2 rounded-xl bg-blue-800 px-8 py-3 text-sm font-semibold text-white hover:bg-blue-900">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.3-4.3"/>
                </svg>
                Cari
            </button>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center justify-center gap-2 rounded-xl border border-blue-700 bg-white px-8 py-3 text-sm font-semibold text-blue-800 hover:bg-blue-50">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 4v6h6M20 20v-6h-6M5.6 15A8 8 0 0018.4 17M18.4 9A8 8 0 005.6 7"/>
                </svg>
                Reset
            </a>
        </form>

        {{-- DAFTAR USER --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">

            <div class="flex items-center justify-between bg-blue-900 px-5 py-3.5 text-white">
                <div class="flex items-center gap-3">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-4.13a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0"/>
                    </svg>
                    <span class="font-semibold">Daftar User</span>
                </div>
                <span class="rounded-full bg-white/20 px-3 py-1 text-xs font-semibold">
                    Total: {{ $users->total() }} User
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-blue-50 text-slate-900">
                            <th class="w-14 border border-blue-200 px-3 py-3 text-center font-semibold">No</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Nama</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Email</th>
                            <th class="border border-blue-200 px-4 py-3 font-semibold">Role</th>
                            <th class="border border-blue-200 px-4 py-3 text-center font-semibold">Status</th>
                            <th class="border border-blue-200 px-4 py-3 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $u)
                            @php
                                $saya = $u->id === auth()->id();
                                $roleUser = $u->roles->first()?->name;
                            @endphp
                            <tr class="{{ $loop->even ? 'bg-blue-50/50' : 'bg-white' }} text-slate-900 transition hover:bg-blue-50">
                                <td class="border border-blue-200 px-3 py-3 text-center text-slate-500">
                                    {{ $users->firstItem() + $loop->index }}
                                </td>

                                <td class="border border-blue-200 px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-500 font-bold text-white">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </span>
                                        <span class="font-semibold">{{ $u->name }}</span>
                                    </div>
                                </td>

                                <td class="border border-blue-200 px-4 py-3 text-slate-700">{{ $u->email }}</td>

                                <td class="border border-blue-200 px-4 py-3">
                                    <form method="POST" action="{{ route('admin.users.role', $u) }}">
                                        @csrf @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" @disabled($saya)
                                                class="rounded-full border-slate-200 bg-slate-50 py-1.5 pl-3 pr-8 text-sm font-medium focus:border-blue-600 focus:ring-blue-600 disabled:text-slate-500">
                                            @foreach (\App\Models\User::ROLES as $r)
                                                <option value="{{ $r }}" @selected($roleUser === $r)>{{ ucfirst($r) }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>

                                <td class="border border-blue-200 px-4 py-3 text-center">
                                    @if ($u->is_active)
                                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full bg-slate-200 px-3 py-1 text-xs font-semibold text-slate-700">
                                            <span class="h-2 w-2 rounded-full bg-slate-500"></span> Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap border border-blue-200 px-4 py-3 text-center">
                                    @if ($saya)
                                        <span class="text-xs font-medium text-slate-400">Akun Anda</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 rounded-lg border border-blue-500 px-4 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50">
                                                @if ($u->is_active)
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" d="M12 3v9M6.4 6.4a8 8 0 1011.2 0"/>
                                                    </svg>
                                                    Nonaktifkan
                                                @else
                                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M7 4l13 8-13 8z"/>
                                                    </svg>
                                                    Aktifkan
                                                @endif
                                            </button>
                                        </form>

                                        @if ($roleUser !== 'admin')
                                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="ml-2 inline"
                                                  onsubmit="return confirm('Hapus akun {{ $u->name }}? Barang yang dititipkannya juga ikut terhapus. Tindakan ini tidak bisa dibatalkan.')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-red-300 bg-red-50 px-4 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">
                                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="border border-blue-200 px-4 py-10 text-center text-slate-400">
                                    Tidak ada user yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 border-t border-blue-200 px-5 py-3 text-sm text-slate-600 sm:flex-row sm:items-center sm:justify-between">
                <span>
                    Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                    dari {{ $users->total() }} data
                </span>
                <div class="paging">{{ $users->links() }}</div>
            </div>
        </div>

    </div>
</x-admin-layout>