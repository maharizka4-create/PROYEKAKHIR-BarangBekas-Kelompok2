<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SEKENOVA') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|poppins:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { background: #f6f1ea; font-family: 'Figtree', sans-serif; margin: 0; }

        .auth-wrap { min-height: 100vh; display: flex; flex-direction: column; }

        .auth-header {
            background: linear-gradient(135deg, #4a2f1d 0%, #7a5233 100%);
            text-align: center; padding: 26px 16px;
        }
        .auth-logo { display: inline-flex; align-items: center; gap: 14px; text-align: left; font-family: 'Poppins', 'Figtree', sans-serif; }
        .auth-logo-box {
            width: 52px; height: 52px; border-radius: 12px; background: #f6f1ea; color: #5a3a22;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; font-weight: 700; box-shadow: 0 4px 12px rgba(0,0,0,.25);
        }
        .auth-logo-name { font-size: 24px; font-weight: 700; letter-spacing: 3px; color: #fff; line-height: 1.1; }
        .auth-logo-tag { font-size: 12.5px; color: #e9d9c6; margin-top: 3px; }

        .auth-nav {
            background: #fff; border-bottom: 1px solid #eadfd2;
            display: flex; justify-content: space-between; align-items: center; padding: 0 24px;
        }
        .auth-nav a {
            display: inline-block; padding: 14px; font-size: 14px; font-weight: 600;
            color: #7a4a2b; text-decoration: none; border-bottom: 3px solid transparent;
        }
        .auth-nav a:hover { color: #4a2f1d; }
        .auth-nav a.aktif { color: #4a2f1d; border-bottom-color: #7a4a2b; }

        .auth-main { flex: 1; display: flex; justify-content: center; align-items: flex-start; padding: 40px 16px; }
        .auth-card {
            width: 100%; max-width: 420px; background: #fff; border-radius: 14px; padding: 28px;
            box-shadow: 0 6px 24px rgba(74, 47, 29, .10); border: 1px solid #eadfd2;
        }

        .auth-alert {
            background: #fdf3e7; border: 1px solid #e8c9a0; color: #7a4a2b;
            border-radius: 8px; padding: 12px 14px; font-size: 14px; margin-bottom: 16px;
        }
        .auth-alert a { font-weight: 700; text-decoration: underline; }

        .auth-card label { color: #4a2f1d; font-weight: 600; }
        .auth-card input[type="text"],
        .auth-card input[type="email"],
        .auth-card input[type="password"],
        .auth-card select { border-color: #dccbb8; border-radius: 8px; }
        .auth-card input:focus, .auth-card select:focus {
            border-color: #7a4a2b !important;
            box-shadow: 0 0 0 3px rgba(122, 74, 43, .18) !important; outline: none;
        }
        .auth-card input[type="checkbox"] { accent-color: #7a4a2b; }
        .auth-card a { color: #7a4a2b; }
        .auth-card a:hover { color: #4a2f1d; }
        .auth-card button[type="submit"] { background: #7a4a2b !important; border-radius: 8px; }
        .auth-card button[type="submit"]:hover { background: #4a2f1d !important; }

        .pw-wrap { position: relative; }
        .pw-wrap input { padding-right: 44px !important; }
        .pw-toggle {
            position: absolute; top: 50%; right: 12px; transform: translateY(-50%);
            background: none; border: 0; padding: 0; cursor: pointer; color: #8a5a36; line-height: 0;
        }
        .pw-toggle:hover { color: #4a2f1d; }

        .auth-footer { background: #3f2817; color: #e9d9c6; text-align: center; font-size: 13px; padding: 14px; }
    </style>
</head>
<body>
    <div class="auth-wrap">
        <header class="auth-header">
            <div class="auth-logo">
                <div class="auth-logo-box">S</div>
                <div>
                    <div class="auth-logo-name">SEKENOVA</div>
                    <div class="auth-logo-tag">Selamat Datang Di Website Kami</div>
                </div>
            </div>
        </header>

        <nav class="auth-nav">
            <a href="{{ url('/') }}">Beranda</a>
            <div>
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'aktif' : '' }}">Masuk</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'aktif' : '' }}">Daftar</a>
                @endif
            </div>
        </nav>

        <main class="auth-main">
            <div class="auth-card">
                {{-- Pesan jika email belum terdaftar --}}
                @if (request()->routeIs('login') && old('email') && $errors->has('email') && ! \App\Models\User::where('email', old('email'))->exists())
                    <div class="auth-alert">
                        Akun dengan email ini <b>belum terdaftar</b>.
                        Silakan <a href="{{ route('register') }}">daftar dulu</a> sebelum masuk.
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>

        <footer class="auth-footer">
            &copy; {{ date('Y') }} SEKENOVA - Jual Beli Barang Bekas
        </footer>
    </div>

    {{-- Tombol lihat / sembunyikan password --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var mataBuka = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
            var mataTutup = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12A3 3 0 1 1 9.88 9.88"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

            document.querySelectorAll('input[type="password"]').forEach(function (input) {
                var wrap = document.createElement('div');
                wrap.className = 'pw-wrap';
                wrap.style.marginTop = getComputedStyle(input).marginTop;
                input.style.marginTop = '0';
                input.parentNode.insertBefore(wrap, input);
                wrap.appendChild(input);

                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'pw-toggle';
                btn.setAttribute('aria-label', 'Lihat password');
                btn.innerHTML = mataBuka;
                btn.addEventListener('click', function () {
                    var tampil = input.type === 'password';
                    input.type = tampil ? 'text' : 'password';
                    btn.innerHTML = tampil ? mataTutup : mataBuka;
                });
                wrap.appendChild(btn);
            });
        });
    </script>
</body>
</html>