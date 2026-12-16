<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - JOYMAKER KAOS POLOS</title>
    <link rel="stylesheet" href="{{ asset('icomoon/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor.css') }}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600;700&family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/customer-auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/joymaker-responsive.css') }}">
</head>
<body class="customer-auth-page">
    <main class="customer-auth-shell">
        <section class="customer-auth-side">
            <a href="{{ route('home') }}" class="customer-auth-logo"><img src="{{ asset('images/logo.png') }}" alt="JOYMAKER KAOS POLOS"></a>
            <div class="customer-auth-message">
                <span class="customer-auth-eyebrow">GABUNG BERSAMA KAMI</span>
                <h1>Mulai temukan<br>pilihan favoritmu.</h1>
                <p>Buat akun pelanggan untuk pengalaman belanja yang lebih mudah.</p>
            </div>
            <span class="customer-auth-copy">© {{ date('Y') }} Grosir kaos polos Joymaker</span>
        </section>
        <section class="customer-auth-content">
            <div class="customer-auth-card">
                <a href="{{ route('home') }}" class="customer-auth-back">← Kembali ke beranda</a>
                <span class="customer-auth-eyebrow">BUAT AKUN BARU</span>
                <h2>Daftar pelanggan</h2>
                <p class="customer-auth-description">Isi data berikut untuk membuat akun Grosir kaos polos Joymaker.</p>
                @if ($errors->any())<div class="customer-alert error">{{ $errors->first() }}</div>@endif
                <form method="POST" action="{{ route('register.post') }}">
                    @csrf
                    <label for="name">Nama lengkap</label>
                    <input id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap kamu" autocomplete="name" required>
                    <label for="email">Alamat email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi password" autocomplete="new-password" required>
                    <button type="submit" class="customer-auth-submit">Buat akun <span>→</span></button>
                </form>
                <div class="customer-auth-switch">Sudah punya akun? <a href="{{ route('login', 'pelanggan') }}">Masuk di sini</a></div>
            </div>
        </section>
    </main>
</body>
</html>
