<x-dynamic-component
    :component="auth()->user()->hasRole('admin') ? 'admin-layout' : 'app-layout'">

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-white">
                {{ auth()->user()->hasRole('admin') ? 'Profil Admin' : 'Profil Saya' }}
            </h2>
            <p class="mt-1 text-sm text-blue-100">
                Kelola informasi akun dan keamanan profil SEKENOVA.
            </p>
        </div>
    </x-slot>

    <style>
        .profile-page {
            width: calc(100% - 48px);
            max-width: 1040px;
            margin: 32px auto 48px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .profile-card {
            background: #ffffff;
            border: 1px solid #dbeafe;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(23, 63, 174, 0.06);
        }

        .profile-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px 24px;
            background: linear-gradient(110deg, #0B1F4A 0%, #123BA5 65%, #2563EB 100%);
            color: white;
        }

        .profile-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(255, 255, 255, .15);
        }

        .profile-card-body {
            padding: 26px;
            color: #172554;
        }

        .profile-card-body input,
        .profile-card-body select,
        .profile-card-body textarea {
            max-width: 100%;
        }

        .profile-card-body form {
            width: 100%;
        }

        @media (max-width: 640px) {
            .profile-page {
                width: calc(100% - 28px);
                margin: 20px auto 32px;
                gap: 18px;
            }

            .profile-card-header {
                padding: 16px;
            }

            .profile-card-body {
                padding: 18px;
            }
        }
    </style>

    @php
        $fotoProfil = null;

        if ($user->profile_photo) {
            $fotoProfil = filter_var($user->profile_photo, FILTER_VALIDATE_URL)
                ? $user->profile_photo
                : \Illuminate\Support\Facades\Storage::disk('supabase')->url($user->profile_photo);
        }
    @endphp

    <div class="profile-page">

        {{-- FOTO PROFIL --}}
        <section class="profile-card">

            <div class="profile-card-header">
                <div class="profile-icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 7h3l2-3h8l2 3h3v12H3V7zm9 10a4 4 0 100-8 4 4 0 000 8z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-bold text-base">Foto Profil</h3>
                    <p class="text-xs text-blue-100 mt-1">
                        Gunakan foto profil agar akun SEKENOVA lebih mudah dikenali.
                    </p>
                </div>
            </div>

            <div class="profile-card-body">
                <div class="flex flex-col sm:flex-row items-center gap-6">

                    <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-blue-100 bg-blue-50 flex items-center justify-center shrink-0">
                        @if ($fotoProfil)
                            <img src="{{ $fotoProfil }}"
                                 alt="Foto profil"
                                 class="w-full h-full object-cover">
                        @else
                            <span class="text-4xl font-bold text-blue-700">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        @endif
                    </div>

                    <div class="flex-1 w-full">

                        <form action="{{ route('profile.photo.update') }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf

                            <label class="block mb-3">
                                <span class="block text-sm font-semibold text-gray-700 mb-2">
                                    Pilih Foto Profil
                                </span>
                                <input type="file"
                                       name="photo"
                                       accept=".jpg,.jpeg,.png,.webp"
                                       required
                                       class="block w-full text-sm text-gray-700
                                              border border-blue-200 rounded-xl
                                              bg-blue-50 cursor-pointer
                                              file:mr-4 file:py-3 file:px-5
                                              file:rounded-lg file:border-0
                                              file:bg-blue-700 file:text-white
                                              file:font-semibold file:cursor-pointer
                                              hover:file:bg-blue-800">
                            </label>

                            @error('photo')
                                <p class="text-sm text-red-600 mb-3">{{ $message }}</p>
                            @enderror

                            <button type="submit"
                                    class="px-5 py-2.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white font-semibold transition">
                                Upload Foto Profil
                            </button>
                        </form>

                        @if (session('status') === 'profile-photo-updated')
                            <p class="text-sm text-green-600 mt-3">
                                Foto profil berhasil diperbarui!
                            </p>
                        @endif

                        <p class="text-xs text-gray-400 mt-3">
                            Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                        </p>

                    </div>
                </div>
            </div>

        </section>

        {{-- INFORMASI PROFIL --}}
        <section class="profile-card">

            <div class="profile-card-header">
                <div class="profile-icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M20 21a8 8 0 00-16 0m8-10a4 4 0 100-8 4 4 0 000 8z"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-bold text-base">Informasi Profil</h3>
                    <p class="text-xs text-blue-100 mt-1">
                        Perbarui nama dan informasi akun kamu.
                    </p>
                </div>
            </div>

            <div class="profile-card-body">
                @include('profile.partials.update-profile-information-form')
            </div>

        </section>

        {{-- KEAMANAN AKUN --}}
        <section class="profile-card">

            <div class="profile-card-header">
                <div class="profile-icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path stroke-linecap="round" d="M8 10V7a4 4 0 118 0v3m-4 5v2"/>
                    </svg>
                </div>

                <div>
                    <h3 class="font-bold text-base">Keamanan Akun</h3>
                    <p class="text-xs text-blue-100 mt-1">
                        Perbarui password untuk menjaga keamanan akun.
                    </p>
                </div>
            </div>

            <div class="profile-card-body">
                @include('profile.partials.update-password-form')
            </div>

        </section>

        {{-- HAPUS AKUN KHUSUS NON-ADMIN --}}
        @unless (auth()->user()->hasRole('admin'))
            <section class="profile-card" style="border-color:#fecaca;">

                <div class="profile-card-header"
                     style="background:linear-gradient(110deg,#991b1b,#dc2626);">

                    <div class="profile-icon">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-base">Hapus Akun</h3>
                        <p class="text-xs text-red-100 mt-1">
                            Pengaturan penghapusan akun pengguna.
                        </p>
                    </div>

                </div>

                <div class="profile-card-body">
                    @include('profile.partials.delete-user-form')
                </div>

            </section>
        @endunless

    </div>

</x-dynamic-component>