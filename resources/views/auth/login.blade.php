
<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-900 text-2xl font-extrabold text-white shadow-lg shadow-blue-900/20">
            S
        </div>

        <h1 class="text-2xl font-extrabold tracking-tight text-blue-950">
            Selamat Datang di SEKENOVA
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Marketplace Barang Bekas
        </p>
        <p class="mt-1 text-sm text-slate-500">
            Silakan masuk untuk melanjutkan.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- EMAIL --}}
        <div>
            <x-input-label for="email" value="Email" class="font-semibold text-slate-700" />

            <x-text-input
                id="email"
                class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="Masukkan email kamu"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- PASSWORD --}}
        <div>
            <x-input-label for="password" value="Password" class="font-semibold text-slate-700" />

            <x-text-input
                id="password"
                class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm focus:border-blue-600 focus:ring-blue-600"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- REMEMBER ME --}}
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-slate-300 text-blue-800 shadow-sm focus:ring-blue-600"
                >
                <span class="text-sm text-slate-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-sm font-semibold text-blue-800 hover:text-blue-950 hover:underline"
                >
                    Lupa password?
                </a>
            @endif
        </div>

        {{-- TOMBOL LOGIN --}}
        <button
            type="submit"
            class="flex w-full items-center justify-center rounded-xl bg-blue-900 px-5 py-3 text-sm font-bold text-white shadow-md shadow-blue-900/20 transition hover:bg-blue-950 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2"
        >
            Masuk ke SEKENOVA
        </button>
    </form>

    <div class="mt-6 border-t border-blue-100 pt-5 text-center">
        <p class="text-xs text-slate-400">
            © {{ date('Y') }} SEKENOVA. Every item deserves a second story.
        </p>
    </div>
</x-guest-layout>
