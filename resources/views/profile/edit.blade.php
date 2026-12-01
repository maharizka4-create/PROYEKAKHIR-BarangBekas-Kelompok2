
<x-admin-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-slate-900">
                Profil Admin
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Kelola informasi akun dan keamanan profil SEKENOVA.
            </p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6">

        {{-- INFORMASI PROFIL --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">
            <div class="flex items-center gap-3 bg-blue-900 px-6 py-4 text-white">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M20 21a8 8 0 00-16 0m8-10a4 4 0 100-8 4 4 0 000 8z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold">Informasi Profil</h3>
                    <p class="text-xs text-blue-100">
                        Perbarui nama dan informasi akun kamu.
                    </p>
                </div>
            </div>

            <div class="p-5 sm:p-6">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- UBAH PASSWORD --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-blue-200">
            <div class="flex items-center gap-3 bg-blue-900 px-6 py-4 text-white">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path stroke-linecap="round" d="M8 10V7a4 4 0 118 0v3m-4 5v2"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold">Keamanan Akun</h3>
                    <p class="text-xs text-blue-100">
                        Perbarui password untuk menjaga keamanan akun.
                    </p>
                </div>
            </div>

            <div class="p-5 sm:p-6">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- HAPUS AKUN KHUSUS NON-ADMIN --}}
        @unless (auth()->user()->hasRole('admin'))
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-red-200">
                <div class="bg-red-700 px-6 py-4 text-white">
                    <h3 class="font-semibold">Hapus Akun</h3>
                    <p class="mt-1 text-xs text-red-100">
                        Pengaturan penghapusan akun pengguna.
                    </p>
                </div>

                <div class="p-5 sm:p-6">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        @endunless

    </div>
</x-admin-layout>
