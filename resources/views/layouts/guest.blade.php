
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SEKENOVA') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            background: #F5F7FB;
        }

        .auth-wrap {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .auth-header {
            background: linear-gradient(135deg, #0B2A9B, #0A1F6E);
            text-align: center;
            padding: 17px 15px;
        }

        .auth-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-align: left;
        }

        .auth-logo-box {
            width: 40px;
            height: 40px;
            border-radius: 9px;
            background: #fff;
            color: #0B2A9B;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            font-weight: 800;
        }

        .auth-logo-name {
            color: white;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 2px;
            line-height: 1.2;
        }

        .auth-logo-tag {
            color: #DCE6FF;
            font-size: 10px;
            margin-top: 3px;
        }

        /* NAVIGASI */
        .auth-nav {
            background: white;
            border-bottom: 1px solid #DCE5F5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .auth-nav a {
            display: inline-block;
            padding: 10px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            border-bottom: 2px solid transparent;
        }

        .auth-nav a:hover {
            color: #0B2A9B;
        }

        .auth-nav a.aktif {
            color: #0B2A9B;
            border-bottom-color: #3B5BFF;
        }

        /* AREA TENGAH */
        .auth-main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 12px 12px;
            background: #F5F7FB;
        }

        /* KOTAK LOGIN */
        .auth-card {
            width: 100%;
            max-width: 330px;
            background: #fff;
            border-radius: 12px;
            padding: 12px 17px;
            box-shadow: 0 4px 15px rgba(11,42,155,.06);
            border: 1px solid #E2EAF8;
        }

        .auth-card h1,
        .auth-card h2 {
            font-size: 18px !important;
            margin-bottom: 8px !important;
        }

        /* JARAK ANTAR FORM */
        .auth-card form > div {
            margin-top: 9px !important;
        }

        .auth-card label {
            color: #1E293B;
            font-size: 12px;
            font-weight: 600;
        }

        /* INPUT */
        .auth-card input[type="text"],
        .auth-card input[type="email"],
        .auth-card input[type="password"],
        .auth-card input[type="date"],
        .auth-card select {
            width: 100%;
            min-height: 34px;
            padding: 6px 10px;
            border: 1px solid #D8E1F0;
            border-radius: 7px;
            font-size: 12px;
        }

        .auth-card input:focus,
        .auth-card select:focus {
            border-color: #3B5BFF !important;
            box-shadow: 0 0 0 2px rgba(59,91,255,.10) !important;
            outline: none;
        }

        .auth-card input[type="checkbox"] {
            accent-color: #0B2A9B;
        }

        .auth-card a {
            color: #2448CE;
            font-size: 11px;
        }

        /* TOMBOL */
        .auth-card button[type="submit"] {
            background: #0B2A9B !important;
            border-radius: 7px;
            font-size: 12px;
            padding: 7px 13px;
        }

        .auth-card button[type="submit"]:hover {
            background: #0A1F6E !important;
        }

        /* PASSWORD */
        .pw-wrap {
            position: relative;
        }

        .pw-wrap input {
            padding-right: 38px !important;
        }

        .pw-toggle {
            position: absolute;
            top: 50%;
            right: 9px;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            color: #64748B;
            line-height: 0;
        }

        /* PESAN */
        .auth-alert {
            background: #EFF4FF;
            border: 1px solid #C7D7FE;
            color: #1E40AF;
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .auth-alert a {
            font-weight: 700;
            text-decoration: underline;
        }

        /* FOOTER */
        .auth-footer {
            background: #0A1F6E;
            color: #DCE6FF;
            text-align: center;
            font-size: 10px;
            padding: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            .auth-card {
                max-width: 100%;
                padding: 12px 14px;
            }

            .auth-nav {
                padding: 0 7px;
            }

            .auth-main {
                padding: 12px;
            }
        }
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
            <a href="{{ url('/') }}"
               class="{{ request()->is('/') ? 'aktif' : '' }}">
                Beranda
            </a>

            <div>
                @if (Route::has('login'))
                    <a href="{{ route('login') }}"
                       class="{{ request()->routeIs('login') ? 'aktif' : '' }}">
                        Masuk
                    </a>
                @endif

                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="{{ request()->routeIs('register') ? 'aktif' : '' }}">
                        Daftar
                    </a>
                @endif
            </div>
        </nav>

        <main class="auth-main">
            <div class="auth-card">

                @if (request()->routeIs('login') && old('email') && $errors->has('email') && ! \App\Models\User::where('email', old('email'))->exists())
                    <div class="auth-alert">
                        Akun dengan email ini <b>belum terdaftar</b>.
                        Silakan <a href="{{ route('register') }}">daftar dulu</a>
                        sebelum masuk.
                    </div>
                @endif

                {{ $slot }}

            </div>
        </main>

        <footer class="auth-footer">
            &copy; {{ date('Y') }} SEKENOVA - Jual Beli Barang Bekas
        </footer>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mataBuka = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';

            const mataTutup = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><path d="M14.12 14.12A3 3 0 1 1 9.88 9.88"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

            document.querySelectorAll('input[type="password"]').forEach(function (input) {
                if (input.parentNode.classList.contains('pw-wrap')) return;

                const wrap = document.createElement('div');
                wrap.className = 'pw-wrap';

                input.parentNode.insertBefore(wrap, input);
                wrap.appendChild(input);

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'pw-toggle';
                btn.setAttribute('aria-label', 'Lihat password');
                btn.innerHTML = mataBuka;

                btn.addEventListener('click', function () {
                    const tampil = input.type === 'password';
                    input.type = tampil ? 'text' : 'password';
                    btn.innerHTML = tampil ? mataTutup : mataBuka;
                });

                wrap.appendChild(btn);
            });
        });
    </script>
</body>
</html>
