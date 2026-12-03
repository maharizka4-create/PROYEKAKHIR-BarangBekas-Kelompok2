<x-guest-layout>
    {{-- HEADER LOGIN --}}
    <div class="mb-7 text-center">

        {{-- LOGO SEKENOVA --}}
        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl shadow-lg shadow-blue-900/20"
             style="background-color: #102B68; color: #FFFFFF;">

            <span class="text-3xl font-extrabold"
                  style="color: #FFFFFF;">
                S
            </span>
        </div>

        <h1 class="text-2xl font-extrabold tracking-tight text-blue-950">
            Selamat Datang di SEKENOVA
        </h1>

        <p class="mt-2 text-sm font-medium text-slate-600">
            Marketplace Barang Bekas
        </p>

        <p class="mt-1 text-sm text-slate-500">
            Silakan masuk untuk melanjutkan.
        </p>
    </div>

    {{-- STATUS LOGIN --}}
    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    {{-- FORM LOGIN --}}
    <form method="POST"
          action="{{ route('login') }}"
          class="space-y-5">

        @csrf

        {{-- EMAIL --}}
        <div>
            <x-input-label
                for="email"
                value="Email"
                class="font-semibold text-blue-950"
            />

            <x-text-input
                id="email"
                class="mt-2 block w-full rounded-xl border border-blue-200 bg-blue-50/50 px-4 py-3 text-sm shadow-sm transition focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-100"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="Masukkan email kamu"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
        </div>

        {{-- PASSWORD --}}
        <div>
            <x-input-label
                for="password"
                value="Password"
                class="font-semibold text-blue-950"
            />

            <x-text-input
                id="password"
                class="mt-2 block w-full rounded-xl border border-blue-200 bg-blue-50/50 px-4 py-3 text-sm shadow-sm transition focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-100"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
            />

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />
        </div>

        {{-- INGAT SAYA & LUPA PASSWORD --}}
        <div class="flex items-center justify-between gap-3">

            <label for="remember_me"
                   class="inline-flex cursor-pointer items-center gap-2">

                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-blue-300 text-blue-800 shadow-sm focus:ring-blue-600"
                >

                <span class="text-sm font-medium text-slate-600">
                    Ingat saya
                </span>
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-xs font-semibold text-blue-700 transition hover:text-blue-950 hover:underline"
                >
                    Lupa password?
                </a>
            @endif

        </div>

        {{-- TOMBOL MASUK --}}
        <button
            type="submit"
            class="flex w-full items-center justify-center rounded-xl px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-900/20 transition duration-200 hover:-translate-y-0.5 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2"
            style="background-color: #153A9E;"
            onmouseover="this.style.backgroundColor='#102B68'"
            onmouseout="this.style.backgroundColor='#153A9E'"
        >
            Masuk ke SEKENOVA
        </button>

    </form>

    {{-- COPYRIGHT --}}
    <div class="mt-7 border-t border-blue-100 pt-5 text-center">
        <p class="text-xs leading-relaxed text-slate-500">
            © {{ date('Y') }} SEKENOVA.
            Every item deserves a second story.
        </p>
    </div>

</x-guest-layout>