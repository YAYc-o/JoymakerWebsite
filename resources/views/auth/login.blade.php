<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - JOYMAKER KAOS POLOS</title>

    <link rel="stylesheet" href="{{ asset('icomoon/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/normalize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor.css') }}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500;600;700&family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/customer-auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/joymaker-responsive.css') }}">
</head>
<body class="customer-auth-page">

    <main class="customer-auth-shell">

        <section class="customer-auth-side">
            <div class="customer-auth-message">
                <span class="customer-auth-eyebrow">GROSIR KAOS POLOS JOYMAKER</span>
                <h1>Find Your<br><span>Own Style.</span></h1>
                <p>
                    Temukan berbagai pilihan kaos polos berkualitas
                    untuk melengkapi gaya dan kreativitasmu.
                </p>

                <a href="{{ route('home') }}" class="customer-auth-explore">
                    Jelajahi koleksi <span>↗</span>
                </a>
            </div>

            <span class="customer-auth-copy">
                © {{ date('Y') }} Grosir Kaos Polos Joymaker
            </span>
        </section>

        <section class="customer-auth-content">
            <div class="customer-auth-card">

                <a href="{{ route('home') }}" class="customer-auth-back">
                    ← Kembali ke beranda
                </a>

                <div class="customer-auth-heading">
                    <span class="customer-auth-eyebrow">WELCOME BACK</span>
                    <h2>Masuk ke akun.</h2>
                    <p class="customer-auth-description">
                        Masukkan email dan password untuk melanjutkan belanja.
                    </p>
                </div>

                @if (session('success'))
                    <div class="customer-alert success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="customer-alert error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf


                    <div class="customer-auth-field">
                        <label for="email">Alamat Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>

                    <div class="customer-auth-field">
                        <label for="password">Password</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <label class="customer-check">
                        <input type="checkbox" name="remember" value="1">
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit" class="customer-auth-submit">
                        Masuk ke akun <span>→</span>
                    </button>
                </form>

                <div class="customer-auth-switch">
                    Belum punya akun?
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>

                <div class="customer-auth-bottom">
                    <span>Grosir Kaos Polos Joymaker</span>
                    <span>YOUR STYLE, YOUR STORY.</span>
                </div>

            </div>
        </section>

    </main>

</body>
</html>