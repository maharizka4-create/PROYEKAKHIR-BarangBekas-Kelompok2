<x-admin-layout>
    <x-slot name="header">
        <h2>Kelola User</h2>
        <p>Atur role, status, dan akun pengguna SEKENOVA.</p>
    </x-slot>

    <div class="mx-auto max-w-6xl space-y-6">

        @if (session('status'))
            <p class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
        @endif
        @if (session('error'))
            <p class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</p>
        @endif
        @if ($errors->any())
            <p class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</p>
        @endif

        {{-- Filter --}}
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email"
                   class="w-64 rounded-lg border-coklat-200 text-sm focus:border-coklat-600 focus:ring-coklat-600">
            <select name="role" class="rounded-lg border-coklat-200 text-sm focus:border-coklat-600 focus:ring-coklat-600">
                <option value="">Semua role</option>
                @foreach (\App\Models\User::ROLES as $r)
                    <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-lg bg-coklat-700 px-5 py-2 text-sm font-semibold text-white hover:bg-coklat-800">Cari</button>
            @if (request('q') || request('role'))
                <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-coklat-200 px-5 py-2 text-sm font-medium text-coklat-700 hover:bg-coklat-50">Reset</a>
            @endif
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto rounded-xl border border-coklat-300 bg-white">
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-coklat-700 text-xs uppercase tracking-wide text-white">
                        <th class="w-12 border border-coklat-600 px-3 py-3 text-center">No</th>
                        <th class="border border-coklat-600 px-4 py-3">Nama</th>
                        <th class="border border-coklat-600 px-4 py-3">Email</th>
                        <th class="border border-coklat-600 px-4 py-3">Role</th>
                        <th class="border border-coklat-600 px-4 py-3 text-center">Status</th>
                        <th class="border border-coklat-600 px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        @php
                            $saya = $u->id === auth()->id();
                            $roleUser = $u->roles->first()?->name;
                        @endphp
                        <tr class="{{ $loop->even ? 'bg-coklat-50' : 'bg-white' }}">
                            <td class="border border-coklat-200 px-3 py-3 text-center text-coklat-700">{{ $users->firstItem() + $loop->index }}</td>
                            <td class="border border-coklat-200 px-4 py-3 font-medium text-coklat-950">{{ $u->name }}</td>
                            <td class="border border-coklat-200 px-4 py-3 text-coklat-700">{{ $u->email }}</td>
                            <td class="border border-coklat-200 px-4 py-3">
                                <form method="POST" action="{{ route('admin.users.role', $u) }}">
                                    @csrf @method('PATCH')
                                    <select name="role" onchange="this.form.submit()" @disabled($saya)
                                            class="rounded-lg border-coklat-200 py-1.5 text-sm focus:border-coklat-600 focus:ring-coklat-600 disabled:bg-coklat-50 disabled:text-coklat-500">
                                        @foreach (\App\Models\User::ROLES as $r)
                                            <option value="{{ $r }}" @selected($roleUser === $r)>{{ $r }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="border border-coklat-200 px-4 py-3 text-center">
                                <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $u->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="border border-coklat-200 px-4 py-3 text-center whitespace-nowrap">
                                @if ($saya)
                                    <span class="text-coklat-500">Akun Anda</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.toggle', $u) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="rounded-lg border border-coklat-600 px-3 py-1.5 text-xs font-semibold text-coklat-700 hover:bg-coklat-50">
                                            {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    @if ($roleUser !== 'admin')
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="ml-3 inline"
                                              onsubmit="return confirm('Hapus akun {{ $u->name }}? Barang yang dititipkannya juga ikut terhapus. Tindakan ini tidak bisa dibatalkan.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">Hapus</button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="border border-coklat-200 px-4 py-10 text-center text-coklat-500">Tidak ada user yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $users->links() }}</div>
    </div>
</x-admin-layout>