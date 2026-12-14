<div id="miniSidebar">
    <div class="brand-logo">
        <a class="d-none d-md-flex align-items-center gap-2" href="{{ auth()->user()->role === 'pabrik' ? route('pabrik.dashboard') : route('penjual.dashboard') }}">
            <span class="fw-bold fs-4 site-logo-text">Joymaker</span>
        </a>
    </div>
    <ul class="navbar-nav flex-column">
        @if(auth()->user()->role === 'pabrik')
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('pabrik.dashboard') ? 'active' : '' }}" href="{{ route('pabrik.dashboard') }}"><span class="nav-icon"><i class="bi bi-speedometer2"></i></span><span class="text">Dashboard</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('pabrik.produk.*') ? 'active' : '' }}" href="{{ route('pabrik.produk.index') }}"><span class="nav-icon"><i class="bi bi-tags"></i></span><span class="text">Produk</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('pabrik.pesanan.*') ? 'active' : '' }}" href="{{ route('pabrik.pesanan.index') }}"><span class="nav-icon"><i class="bi bi-cart"></i></span><span class="text">Pesanan Penjual</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('pabrik.preorder.*') ? 'active' : '' }}" href="{{ route('pabrik.preorder.index') }}"><span class="nav-icon"><i class="bi bi-clipboard2-check"></i></span><span class="text">Pesanan Khusus</span></a></li>
        @else
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.dashboard') ? 'active' : '' }}" href="{{ route('penjual.dashboard') }}"><span class="nav-icon"><i class="bi bi-speedometer2"></i></span><span class="text">Dashboard</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.pembelian.index', 'penjual.pembelian.create') ? 'active' : '' }}" href="{{ route('penjual.pembelian.index') }}"><span class="nav-icon"><i class="bi bi-building"></i></span><span class="text">Katalog Pabrik</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.pembelian.riwayat', 'penjual.pembelian.show') ? 'active' : '' }}" href="{{ route('penjual.pembelian.riwayat') }}"><span class="nav-icon"><i class="bi bi-box-seam"></i></span><span class="text">Pembelian Stok</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.toko.*') ? 'active' : '' }}" href="{{ route('penjual.toko.index') }}"><span class="nav-icon"><i class="bi bi-bag"></i></span><span class="text">Produk Toko</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.pesanan.*') ? 'active' : '' }}" href="{{ route('penjual.pesanan.index') }}"><span class="nav-icon"><i class="bi bi-receipt"></i></span><span class="text">Pesanan Pelanggan</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.preorder.*') ? 'active' : '' }}" href="{{ route('penjual.preorder.index') }}"><span class="nav-icon"><i class="bi bi-clipboard2-check"></i></span><span class="text">Pesanan Khusus</span></a></li>
        @endif
    </ul>
</div>

<div class="offcanvasNav offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <a class="d-flex align-items-center gap-2" href="{{ auth()->user()->role === 'pabrik' ? route('pabrik.dashboard') : route('penjual.dashboard') }}">
            <span class="fw-bold fs-4 site-logo-text">Joymaker</span>
        </a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="navbar-nav flex-column px-3">
            @if(auth()->user()->role === 'pabrik')
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pabrik.dashboard') ? 'active' : '' }}" href="{{ route('pabrik.dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pabrik.produk.*') ? 'active' : '' }}" href="{{ route('pabrik.produk.index') }}">Produk</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pabrik.pesanan.*') ? 'active' : '' }}" href="{{ route('pabrik.pesanan.index') }}">Pesanan Penjual</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pabrik.preorder.*') ? 'active' : '' }}" href="{{ route('pabrik.preorder.index') }}">Pesanan Khusus</a></li>
            @else
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.dashboard') ? 'active' : '' }}" href="{{ route('penjual.dashboard') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.pembelian.index', 'penjual.pembelian.create') ? 'active' : '' }}" href="{{ route('penjual.pembelian.index') }}">Katalog Pabrik</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.pembelian.riwayat', 'penjual.pembelian.show') ? 'active' : '' }}" href="{{ route('penjual.pembelian.riwayat') }}">Pembelian Stok</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.toko.*') ? 'active' : '' }}" href="{{ route('penjual.toko.index') }}">Produk Toko</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.pesanan.*') ? 'active' : '' }}" href="{{ route('penjual.pesanan.index') }}">Pesanan Pelanggan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('penjual.preorder.*') ? 'active' : '' }}" href="{{ route('penjual.preorder.index') }}">Pesanan Khusus</a></li>
            @endif
        </ul>
    </div>
</div>
