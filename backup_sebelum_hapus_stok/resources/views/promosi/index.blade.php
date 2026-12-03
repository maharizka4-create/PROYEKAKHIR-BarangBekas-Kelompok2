
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promosi | SEKENOVA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f1f5ff;
            color: #1e293b;
        }

        .sidebar {
            position: fixed;
            width: 255px;
            height: 100vh;
            background: linear-gradient(180deg, #102b65, #1e40af, #2563eb);
            padding: 28px 18px;
            color: white;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            margin: 0 10px 40px;
        }

        .menu-title {
            font-size: 11px;
            color: #bfdbfe;
            margin: 25px 12px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 10px;
            color: #dbeafe;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255,255,255,.18);
            color: white;
        }

        .profile {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
            padding: 14px;
            border-top: 1px solid rgba(255,255,255,.2);
            font-size: 12px;
        }

        .profile strong {
            display: block;
            margin-bottom: 4px;
        }

        .main {
            margin-left: 255px;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar h2 {
            font-size: 23px;
            color: #102b65;
        }

        .topbar p {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }

        .login-btn {
            background: #1e40af;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 9px;
            font-size: 12px;
        }

        .hero {
            background: linear-gradient(120deg, #102b65, #2563eb);
            border-radius: 18px;
            padding: 38px;
            color: white;
            margin-bottom: 30px;
        }

        .hero span {
            display: inline-block;
            background: rgba(255,255,255,.18);
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 11px;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .hero p {
            font-size: 13px;
            line-height: 1.8;
            color: #dbeafe;
            max-width: 600px;
        }

        .section-title {
            margin-bottom: 18px;
        }

        .section-title h2 {
            font-size: 19px;
            color: #102b65;
        }

        .section-title p {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }

        .packages {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }

        .package {
            background: white;
            border-radius: 15px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            transition: .25s;
        }

        .package:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(30,64,175,.10);
        }

        .package-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 17px;
        }

        .package h3 {
            font-size: 17px;
            color: #102b65;
            margin-bottom: 9px;
        }

        .description {
            font-size: 12px;
            color: #64748b;
            line-height: 1.7;
            min-height: 42px;
        }

        .duration {
            margin-top: 18px;
            font-size: 12px;
            color: #64748b;
        }

        .price {
            font-size: 23px;
            font-weight: 800;
            color: #1e40af;
            margin: 8px 0 20px;
        }

        .choose-btn {
            display: block;
            text-align: center;
            background: #1e40af;
            color: white;
            padding: 11px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .choose-btn:hover {
            background: #102b65;
        }

        .empty {
            background: white;
            border-radius: 15px;
            padding: 45px 20px;
            text-align: center;
            color: #64748b;
            font-size: 13px;
        }

        .footer-note {
            margin-top: 28px;
            padding: 17px;
            background: #eaf1ff;
            border-radius: 12px;
            color: #475569;
            font-size: 11px;
            line-height: 1.8;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .profile {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 22px 16px;
            }

            .hero {
                padding: 25px;
            }

            .hero h1 {
                font-size: 22px;
            }

            .topbar h2 {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

@php
    $user = auth()->user();
    $bisaJual = $user && $user->hasAnyRole(['user', 'penjual']);
@endphp

<aside class="sidebar">
    <div class="logo">SEKENOVA.</div>

    <div class="menu">
        <p class="menu-title">Menu Utama</p>

        <a href="{{ route('home') }}">⌂ &nbsp; Home</a>
        <a href="{{ route('catalog.index') }}">▦ &nbsp; Katalog</a>

        @auth
            @if($bisaJual)
                <a href="{{ route('user.dashboard') }}">🛍 &nbsp; Beli</a>
                <a href="{{ route('user.jual') }}">＋ &nbsp; Jual</a>
            @endif
        @else
            <a href="{{ route('login') }}">🛍 &nbsp; Beli</a>
            <a href="{{ route('login') }}">＋ &nbsp; Jual</a>
        @endauth

        <a href="{{ route('promosi') }}" class="active">✦ &nbsp; Promosi</a>

        @auth
            <a href="{{ route('profile.edit') }}">♙ &nbsp; Profil</a>
        @else
            <a href="{{ route('login') }}">♙ &nbsp; Profil</a>
        @endauth
    </div>

    @auth
        <div class="profile">
            <strong>{{ $user->name }}</strong>
            <span>Akun SEKENOVA</span>
        </div>
    @endauth
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h2>Paket Promosi</h2>
            <p>Promosikan barangmu agar lebih mudah ditemukan pembeli.</p>
        </div>

        @guest
            <a href="{{ route('login') }}" class="login-btn">Masuk</a>
        @endguest
    </div>

    <section class="hero">
        <span>✦ PROMOSI SEKENOVA</span>
        <h1>Buat Barangmu Lebih Mudah Ditemukan!</h1>
        <p>
            Tingkatkan peluang barangmu dilihat oleh lebih banyak calon pembeli
            dengan memilih paket promosi yang sesuai kebutuhan.
        </p>
    </section>

    <div class="section-title">
        <h2>Pilih Paket Promosi</h2>
        <p>Berikut pilihan paket promosi yang tersedia di SEKENOVA.</p>
    </div>

    <div class="packages">
        @forelse($packages as $package)
            <div class="package">
                <div class="package-icon">🚀</div>

                <h3>{{ $package->name }}</h3>

                <p class="description">
                    {{ $package->description ?: 'Paket promosi untuk meningkatkan jangkauan barangmu.' }}
                </p>

                <p class="duration">
                    Masa promosi: {{ $package->duration_days }} hari
                </p>

                <div class="price">
                    Rp {{ number_format($package->price, 0, ',', '.') }}
                </div>

                @auth
                    @if($bisaJual)
                        <a href="{{ route('user.iklan.create', ['paket' => $package->id]) }}"
                           class="choose-btn">
                            Pilih Paket
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="choose-btn">
                            Masuk sebagai Penjual
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="choose-btn">
                        Masuk untuk Memilih
                    </a>
                @endauth
            </div>
        @empty
            <div class="empty">
                <h3>Belum Ada Paket Promosi</h3>
                <p>Saat ini belum ada paket promosi yang tersedia.</p>
            </div>
        @endforelse
    </div>

    <div class="footer-note">
        <strong>Informasi:</strong>
        Pilih paket promosi sesuai kebutuhanmu. Pastikan barang yang akan
        dipromosikan sudah disetujui oleh admin SEKENOVA.
    </div>

</main>

</body>
</html>
