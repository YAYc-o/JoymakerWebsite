<nav class="py-3 border-bottom bg-white joymaker-customer-navbar">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <a href="{{ route('home') }}" class="text-decoration-none d-flex align-items-center gap-2">
            <img src="{{ asset('images/logo.png') }}" alt="JOYMAKER" style="height: 38px; width: auto; object-fit: contain;">
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('pelanggan.katalog') }}" class="text-dark text-decoration-none">Katalog</a>

            @if(auth()->check() && auth()->user()->role === 'pelanggan')
                <a href="{{ route('pelanggan.preorder.index') }}" class="text-dark text-decoration-none">Pesanan Khusus</a>
                <a href="{{ route('pelanggan.keranjang') }}" class="text-dark text-decoration-none">Keranjang</a>
                <a href="{{ route('pelanggan.pesanan.index') }}" class="text-dark text-decoration-none">Pesanan Saya</a>
                <a href="{{ route('pelanggan.profile') }}" class="text-dark text-decoration-none">Akun</a>
            @elseif(auth()->check())
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'pabrik' ? route('pabrik.dashboard') : route('penjual.dashboard')) }}" class="text-dark text-decoration-none">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="text-dark text-decoration-none">Masuk</a>
            @endif
        </div>
    </div>
</nav>