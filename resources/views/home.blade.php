<!DOCTYPE html>
<html lang="en">

<head>
    <title>JOYMAKER KAOS POLOS</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="author" content="">
    <meta name="keywords" content="">
    <meta name="description" content="">
</head>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />

<link rel="stylesheet" type="text/css" href="{{ asset('icomoon/icomoon.css') }}">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">

<link rel="stylesheet" type="text/css" href="{{ asset('css/vendor.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('style.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/joymaker-responsive.css') }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;600;700&family=Jost:wght@400;600;700&display=swap"
    rel="stylesheet">

</head>

<body>

    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <defs>
            <symbol xmlns="http://www.w3.org/2000/svg" id="link" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="M12 19a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm5 0a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm0-4a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm-5 0a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm7-12h-1V2a1 1 0 0 0-2 0v1H8V2a1 1 0 0 0-2 0v1H5a3 3 0 0 0-3 3v14a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V6a3 3 0 0 0-3-3Zm1 17a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9h16Zm0-11H4V6a1 1 0 0 1 1-1h1v1a1 1 0 0 0 2 0V5h8v1a1 1 0 0 0 2 0V5h1a1 1 0 0 1 1 1ZM7 15a1 1 0 1 0-1-1a1 1 0 0 0 1 1Zm0 4a1 1 0 1 0-1-1a1 1 0 0 0 1 1Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="arrow-right" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="M17.92 11.62a1 1 0 0 0-.21-.33l-5-5a1 1 0 0 0-1.42 1.42l3.3 3.29H7a1 1 0 0 0 0 2h7.59l-3.3 3.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l5-5a1 1 0 0 0 .21-.33a1 1 0 0 0 0-.76Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="category" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="M19 5.5h-6.28l-.32-1a3 3 0 0 0-2.84-2H5a3 3 0 0 0-3 3v13a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3v-10a3 3 0 0 0-3-3Zm1 13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-13a1 1 0 0 1 1-1h4.56a1 1 0 0 1 .95.68l.54 1.64a1 1 0 0 0 .95.68h7a1 1 0 0 1 1 1Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="calendar" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="M19 4h-2V3a1 1 0 0 0-2 0v1H9V3a1 1 0 0 0-2 0v1H5a3 3 0 0 0-3 3v12a3 3 0 0 0 3 3h14a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3Zm1 15a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-7h16Zm0-9H4V7a1 1 0 0 1 1-1h2v1a1 1 0 0 0 2 0V6h6v1a1 1 0 0 0 2 0V6h2a1 1 0 0 1 1 1Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="heart" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="M20.16 4.61A6.27 6.27 0 0 0 12 4a6.27 6.27 0 0 0-8.16 9.48l7.45 7.45a1 1 0 0 0 1.42 0l7.45-7.45a6.27 6.27 0 0 0 0-8.87Zm-1.41 7.46L12 18.81l-6.75-6.74a4.28 4.28 0 0 1 3-7.3a4.25 4.25 0 0 1 3 1.25a1 1 0 0 0 1.42 0a4.27 4.27 0 0 1 6 6.05Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="plus" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="M19 11h-6V5a1 1 0 0 0-2 0v6H5a1 1 0 0 0 0 2h6v6a1 1 0 0 0 2 0v-6h6a1 1 0 0 0 0-2Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="minus" viewBox="0 0 24 24">
                <path fill="currentColor" d="M19 11H5a1 1 0 0 0 0 2h14a1 1 0 0 0 0-2Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="cart" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="M8.5 19a1.5 1.5 0 1 0 1.5 1.5A1.5 1.5 0 0 0 8.5 19ZM19 16H7a1 1 0 0 1 0-2h8.491a3.013 3.013 0 0 0 2.885-2.176l1.585-5.55A1 1 0 0 0 19 5H6.74a3.007 3.007 0 0 0-2.82-2H3a1 1 0 0 0 0 2h.921a1.005 1.005 0 0 1 .962.725l.155.545v.005l1.641 5.742A3 3 0 0 0 7 18h12a1 1 0 0 0 0-2Zm-1.326-9l-1.22 4.274a1.005 1.005 0 0 1-.963.726H8.754l-.255-.892L7.326 7ZM16.5 19a1.5 1.5 0 1 0 1.5 1.5a1.5 1.5 0 0 0-1.5-1.5Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="check" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="M18.71 7.21a1 1 0 0 0-1.42 0l-7.45 7.46l-3.13-3.14A1 1 0 1 0 5.29 13l3.84 3.84a1 1 0 0 0 1.42 0l8.16-8.16a1 1 0 0 0 0-1.47Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="trash" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="M10 18a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1ZM20 6h-4V5a3 3 0 0 0-3-3h-2a3 3 0 0 0-3 3v1H4a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8h1a1 1 0 0 0 0-2ZM10 5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v1h-4Zm7 14a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1V8h10Zm-3-1a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="star-outline" viewBox="0 0 15 15">
                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                    d="M7.5 9.804L5.337 11l.413-2.533L4 6.674l2.418-.37L7.5 4l1.082 2.304l2.418.37l-1.75 1.793L9.663 11L7.5 9.804Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="star-solid" viewBox="0 0 15 15">
                <path fill="currentColor"
                    d="M7.953 3.788a.5.5 0 0 0-.906 0L6.08 5.85l-2.154.33a.5.5 0 0 0-.283.843l1.574 1.613l-.373 2.284a.5.5 0 0 0 .736.518l1.92-1.063l1.921 1.063a.5.5 0 0 0 .736-.519l-.373-2.283l1.574-1.613a.5.5 0 0 0-.283-.844L8.921 5.85l-.968-2.062Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="search" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="M21.71 20.29L18 16.61A9 9 0 1 0 16.61 18l3.68 3.68a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.39ZM11 18a7 7 0 1 1 7-7a7 7 0 0 1-7 7Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="user" viewBox="0 0 24 24">
                <path fill="currentColor"
                    d="M15.71 12.71a6 6 0 1 0-7.42 0a10 10 0 0 0-6.22 8.18a1 1 0 0 0 2 .22a8 8 0 0 1 15.9 0a1 1 0 0 0 1 .89h.11a1 1 0 0 0 .88-1.1a10 10 0 0 0-6.25-8.19ZM12 12a4 4 0 1 1 4-4a4 4 0 0 1-4 4Z" />
            </symbol>
            <symbol xmlns="http://www.w3.org/2000/svg" id="close" viewBox="0 0 15 15">
                <path fill="currentColor"
                    d="M7.953 3.788a.5.5 0 0 0-.906 0L6.08 5.85l-2.154.33a.5.5 0 0 0-.283.843l1.574 1.613l-.373 2.284a.5.5 0 0 0 .736.518l1.92-1.063l1.921 1.063a.5.5 0 0 0 .736-.519l-.373-2.283l1.574-1.613a.5.5 0 0 0-.283-.844L8.921 5.85l-.968-2.062Z" />
            </symbol>

        </defs>
    </svg>

    <div class="preloader-wrapper">
        <div class="preloader">
        </div>
    </div>


<div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1"
    id="offcanvasCart" aria-labelledby="cartTitle">

    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold" id="cartTitle">
            Keranjang Belanja
        </h5>
        <button type="button" class="btn-close"
            data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>

    <div class="offcanvas-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <span>Produk pilihanmu</span>
            <span class="badge bg-dark rounded-pill">
                {{ $miniCartCount }}
            </span>
        </div>

        @if(count($miniCart))
            <ul class="list-group mb-4">

                @foreach($miniCart as $item)
                    @php
                        $miniCartImage = $item['listing']->gambar
                            ?: $item['listing']->produk->gambar;
                    @endphp

                    <li class="list-group-item py-3">
                        <div class="d-flex gap-3">

                            <img
                                src="{{ $miniCartImage
                                    ? asset('storage/' . $miniCartImage)
                                    : asset('images/kaos-polos-placeholder.svg') }}"
                                alt="{{ $item['listing']->produk->nama }}"
                                width="65"
                                height="80"
                                class="rounded"
                                style="object-fit: cover;">

                            <div class="flex-grow-1">

                                <strong class="d-block">
                                    {{ $item['listing']->produk->nama }}
                                </strong>

                                <div class="small text-secondary mt-1">
                                    {{ $item['variation']->warna }}
                                    /
                                    {{ $item['variation']->ukuran }}
                                </div>

                                <div class="small mt-1">
                                    Rp {{ number_format($item['listing']->harga_jual, 0, ',', '.') }}
                                </div>

                                <div class="d-flex align-items-center gap-2 mt-2">

                                    <form action="{{ route('pelanggan.keranjang.update', [$item['listing']->id, $item['variation']->id]) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="jumlah"
                                            value="{{ max(1, $item['jumlah'] - 1) }}">

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-secondary"
                                            {{ $item['jumlah'] <= 1 ? 'disabled' : '' }}>
                                            −
                                        </button>
                                    </form>

                                    <span class="small fw-semibold">
                                        {{ $item['jumlah'] }}
                                    </span>

                                    <form action="{{ route('pelanggan.keranjang.update', [$item['listing']->id, $item['variation']->id]) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="jumlah"
                                            value="{{ min($item['stock'], $item['jumlah'] + 1) }}">

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-secondary"
                                            {{ $item['jumlah'] >= $item['stock'] ? 'disabled' : '' }}>
                                            +
                                        </button>
                                    </form>

                                    <form action="{{ route('pelanggan.keranjang.destroy', [$item['listing']->id, $item['variation']->id]) }}"
                                        method="POST" class="ms-auto">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-link text-dark p-0">
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                                <div class="small text-secondary mt-1">
                                    Stok: {{ $item['stock'] }} pcs
                                </div>

                            </div>

                        </div>

                        <div class="text-end mt-2 fw-semibold">
                            Subtotal: Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                        </div>
                    </li>
                @endforeach

                <li class="list-group-item d-flex justify-content-between py-3">
                    <strong>Total Belanja</strong>
                    <strong>
                        Rp {{ number_format($miniCartTotal, 0, ',', '.') }}
                    </strong>
                </li>

            </ul>

            <a href="{{ route('pelanggan.keranjang') }}"
                class="btn btn-outline-dark w-100 mb-2">
                Lihat Keranjang
            </a>

            <a href="{{ route('pelanggan.checkout') }}"
                class="btn btn-dark w-100">
                Lanjut ke Pembayaran
            </a>
        @else

            <div class="text-center py-5">
                <iconify-icon icon="mdi:cart-outline"
                    style="font-size: 55px;"></iconify-icon>

                <h6 class="mt-3">Keranjang masih kosong</h6>

                <p class="text-secondary small">
                    Yuk, pilih kaos polos favoritmu!
                </p>

                <a href="{{ route('pelanggan.katalog') }}"
                    class="btn btn-dark">
                    Mulai Belanja
                </a>
            </div>

        @endif

    </div>
</div>


    <div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasSearch"
        aria-labelledby="Search">
        <div class="offcanvas-header justify-content-center">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">

            <div class="order-md-last">
                <h4 class="text-primary text-uppercase mb-3">
                    Search
                </h4>
                <div class="search-bar border rounded-2 border-dark-subtle">
                    <form id="search-form" class="text-center d-flex align-items-center" action=""
                        method="">
                        <input type="text" class="form-control border-0 bg-transparent"
                            placeholder="Search Here" />
                        <iconify-icon icon="tabler:search" class="fs-4 me-3"></iconify-icon>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <nav class="main-menu d-flex navbar fixed-top navbar-expand-lg py-2 ">
        <div class="container">
            <div class="main-logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="logo" class="img-fluid">
                </a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel">

                <div class="offcanvas-header justify-content-center">
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>

                <div class="offcanvas-body justify-content-between">

                    <ul class="navbar-nav menu-list list-unstyled d-flex gap-md-3 ps-lg-5 mb-0">
                        <li class="nav-item">
                            <a href="{{ route('home') }}" class="nav-link mx-2 {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pelanggan.katalog') }}" class="nav-link mx-2 {{ request()->routeIs('pelanggan.katalog') ? 'active' : '' }}">Belanja</a>
                        </li>
                    </ul>

                    <div class="d-none d-lg-flex align-items-end">
                        <ul class="d-flex justify-content-end list-unstyled m-0">
                            <li>
                                <a href="{{ auth()->check() ? route('pelanggan.profile') : route('login', 'pelanggan') }}" class="mx-3" aria-label="Akun pelanggan">
                                    <iconify-icon icon="healthicons:person" class="fs-4"></iconify-icon>
                                </a>
                            </li>

                            <li class="">
                                <a href="#" class="mx-3 home-cart-link" data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasCart" aria-controls="offcanvasCart" aria-label="Keranjang belanja">
                                    <iconify-icon icon="mdi:cart" class="fs-4"></iconify-icon>
                                    @if(($miniCartCount ?? 0) > 0)
                                        <span class="home-cart-count">{{ $miniCartCount }}</span>
                                    @endif
                                </a>
                            </li>

                            <li>
                                <a href="#" class="mx-3" data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasSearch" aria-controls="offcanvasSearch">
                                    <iconify-icon icon="tabler:search" class="fs-4"></iconify-icon>
                                </a>
                            </li>

                        </ul>

                    </div>

                </div>
            </div>

        </div>
        <div class="container d-lg-none">
            <div class="d-flex  align-items-end mt-3">
                <ul class="d-flex justify-content-end list-unstyled m-0">
                    <li>
                        <a href="{{ auth()->check() ? route('pelanggan.profile') : route('login', 'pelanggan') }}" class="me-4" aria-label="Akun pelanggan">
                            <iconify-icon icon="healthicons:person" class="fs-4 me-2"></iconify-icon>
                        </a>
                    </li>

                    <li>
                        <a href="#" class="me-4 home-cart-link" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart"
                            aria-controls="offcanvasCart" aria-label="Keranjang belanja">
                            <iconify-icon icon="mdi:cart" class="fs-4 me-2"></iconify-icon>
                            @if(($miniCartCount ?? 0) > 0)
                                <span class="home-cart-count">{{ $miniCartCount }}</span>
                            @endif
                        </a>
                    </li>

                    <li>
                        <a href="#" class="me-4" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasSearch" aria-controls="offcanvasSearch">
                            <iconify-icon icon="tabler:search" class="fs-4 me-2"></iconify-icon>
                        </a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <section id="hero" style="background-image:url(images/banner-img1.jpg);">
        <div class="container padding-large">
            <div class="row">
                <div class="col-md-6 col-lg-5 offset-md-2 text-center bg-black p-5">
                    <h2 class="display-1 banner-text text-uppercase text-white mt-3">Grosir Kaos Polos</h2>
                    <p class="text-uppercase text-white mb-4">Temukan berbagai pilihan kaos polos dengan bahan nyaman, warna beragam, dan kualitas yang cocok untuk setiap aktivitas.</p>
                    <a href="{{ route('pelanggan.katalog') }}" class="btn btn-outline-light btn-wrap">
                        Mulai Belanja <i class="icon icon-arrow-io fs-5 align-text-bottom"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="service" class="padding-medium">
        <div class="container">
            <div class="row g-md-5 pt-4">
                <div class="col-md-3 my-3">
                    <div class="card">
                        <div>
                            <iconify-icon class="service-icon text-primary fs-2"
                                icon="ci:shopping-cart-02"></iconify-icon>
                        </div>
                        <h4 class="py-2 m-0">Pengiriman Praktis</h3>
                            <div class="card-text">
                                <p class="blog-paragraph fs-6">Pesanan kaos polos dikemas dengan rapi dan diproses sesuai detail pesanan.</p>
                            </div>
                    </div>
                </div>
                <div class="col-md-3 my-3">
                    <div class="card">
                        <div>
                            <iconify-icon class="service-icon text-primary fs-2"
                                icon="tdesign:secured"></iconify-icon>
                        </div>
                        <h4 class="py-2 m-0">Pembayaran Mudah</h3>
                            <div class="card-text">
                                <p class="blog-paragraph fs-6">Pilih metode pembayaran yang tersedia untuk menyelesaikan pesananmu.</p>
                            </div>
                    </div>
                </div>
                <div class="col-md-3 my-3">
                    <div class="card">
                        <div>
                            <iconify-icon class="service-icon text-primary fs-2" icon="la:award"></iconify-icon>
                        </div>
                        <h4 class="py-2 m-0">Produk Berkualitas</h3>
                            <div class="card-text">
                                <p class="blog-paragraph fs-6">Pilihan kaos polos dengan beragam bahan, warna, dan ukuran sesuai kebutuhan.</p>
                            </div>
                    </div>
                </div>
                <div class="col-md-3 my-3">
                    <div class="card">
                        <div>
                            <iconify-icon class="service-icon text-primary fs-2"
                                icon="solar:dollar-outline"></iconify-icon>
                        </div>
                        <h4 class="py-2 m-0">Promo Menarik</h3>
                            <div class="card-text">
                                <p class="blog-paragraph fs-6">Nikmati berbagai penawaran menarik untuk mendapatkan kaos polos favoritmu.</p>
                            </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="new-arrival" class="product-store">
        <div class="container">
            <h2 class="display-5 fw-light text-uppercase text-center mb-5">Baru Tiba</h2>
            <div class="row">
                @forelse ($featuredProducts as $listing)
                    @php
    $availableVariants = $listing->produk->variasi->filter(function ($variation) use ($listing) {
        return $variation->stokPenjual->contains(function ($stock) use ($listing) {
            return (int) $stock->penjual_user_id === (int) $listing->penjual_user_id && (int) $stock->stok > 0;
        });
    });

    $totalStock = $listing->produk->variasi->sum(function ($variation) use ($listing) {
        return (int) ($variation->stokPenjual->firstWhere('penjual_user_id', $listing->penjual_user_id)?->stok ?? 0);
    });

    $imagePath = $listing->gambar ?: $listing->produk->gambar;

    $productImage = $imagePath
        ? asset('storage/' . $imagePath)
        : asset('images/kaos-polos-placeholder.svg');
@endphp
                    <div class="col-md-6 col-lg-3 my-4">
                        <div class="product-item">
                            <div class="image-holder">
                                <a href="{{ route('pelanggan.produk.show', $listing) }}">
                                    <img src="{{ $productImage }}" alt="{{ $listing->produk->nama }}" class="product-image img-fluid">
                                </a>
                            </div>
                            <div class="cart-concern">
                                <div class="cart-button d-flex justify-content-between align-items-center">
                                    <a href="{{ route('pelanggan.produk.show', $listing) }}" class="btn-wrap cart-link d-flex align-items-center text-capitalize fs-6">
                                        Lihat Detail <i class="icon icon-arrow-io pe-1"></i>
                                    </a>
                                    <a href="{{ route('pelanggan.produk.show', $listing) }}" class="view-btn" aria-label="Lihat {{ $listing->produk->nama }}">
                                        <i class="icon icon-screen-full"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="product-detail d-flex justify-content-between align-items-center mt-4">
                                <h4 class="product-title mb-0">
                                    <a href="{{ route('pelanggan.produk.show', $listing) }}">{{ $listing->produk->nama }}</a>
                                </h4>
                                <p class="m-0 fs-5 fw-normal">Rp {{ number_format($listing->harga_jual, 0, ',', '.') }}</p>
                            </div>
                            <p class="small text-secondary-dark mt-2 mb-1">Toko: {{ $listing->penjual->name ?? 'Penjual' }}</p>
                            <p class="small text-secondary-dark mb-1">Stok tersedia: {{ $totalStock }} pcs</p>
                            <p class="small text-secondary-dark mb-0">{{ $listing->produk->jenis_bahan ?: 'Jenis bahan belum diisi' }}</p>
                            <p class="small text-secondary-dark mb-0">Warna: {{ $availableVariants->pluck('warna')->unique()->join(', ') }}</p>
                            <p class="small text-secondary-dark mb-0">Ukuran: {{ $availableVariants->pluck('ukuran')->unique()->join(', ') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <h4>Belum Ada Produk dari Penjual</h4>
                        <p class="text-secondary mb-4">Produk akan tampil setelah Penjual menambahkan produk ke tokonya dan memiliki stok tersedia.</p>
                        <a href="{{ route('pelanggan.katalog') }}" class="btn btn-dark rounded-3">Buka Belanja</a>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-5 pt-4">
                <a href="{{ route('pelanggan.katalog') }}" class="btn btn-dark rounded-3">Lihat Semua Produk</a>
            </div>
        </div>
    </section>

    <section id="category" class="padding-medium">
        <div class="container-fluid">
            <div class="row px-md-5">

                <div class="col-md-4 position-relative">
                    <div class="z-1 position-absolute bottom-0 start-0 m-3 mg-lg-5 ps-4 text-white">
                        <h5 class="text-light text-uppercase">Kaos Polos</h5>
                    </div>
                    <div class="image-holder zoom-effect">
                        <a href="#">
                            <img src="{{ asset('images/category1.jpg') }}" alt="img"
                                class="post-image img-fluid">
                        </a>
                    </div>
                </div>
                <div class="col-md-4 position-relative ">
                    <div class="z-1 position-absolute bottom-0 start-0 m-3 mg-lg-5 ps-4 text-white">
                        <h5 class="text-light text-uppercase">Polo Polos</h5>
                    </div>
                    <div class="image-holder zoom-effect">
                        <a href="#">
                            <img src="{{ asset('images/category3.jpg') }}" alt="img"
                                class="post-image img-fluid">
                        </a>
                    </div>
                </div>
                <div class="col-md-4 position-relative">
                    <div class="z-1 position-absolute bottom-0 start-0 m-3 mg-lg-5 ps-4 text-white">
                        <h5 class="text-light text-uppercase">Hoodie Polos</h5>
                    </div>
                    <div class="image-holder zoom-effect">
                        <a href="#">
                            <img src="{{ asset('images/category2.jpg') }}" alt="img"
                                class="post-image img-fluid">
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="register" style="background-image:url(images/background-img.jpg);">
        <div class="container padding-medium">
            <div class="row banner-content align-items-center">
                <div class="col-md-4 offset-md-1">
                    <h2 class="register-text text-white mt-3">Dapatkan <span> <em>20% DISKON</em> </span>Untuk pembelian pertama</h2>
                    <p class="mb-4">Daftar ke newsletter kami dan jangan sampai melewatkan penawaran apa pun</p>
                </div>
                <div class="col-md-4 offset-md-1">
                   <div class="d-grid gap-2">
                        <a href="{{ url('/register') }}" class="btn btn-dark btn-lg rounded-3">
                        Daftar Sekarang
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer id="footer" class="bg-black">
        <div class="container padding-medium pt-5">
            <div class="row mt-5">
                <div class="col-md-4 offset-md-1">
                    <div class="footer-menu">
                        <img src="{{ asset('images/logo-dark.png') }}" alt="logo">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="footer-menu">
                        <h6 class="text-uppercase fw-bold text-white mb-4">Tautan Cepat</h6>
                        <ul class="menu-list list-unstyled">
                            <li class="menu-item">
                              <a href="{{ route('home') }}" class="footer-link">Home</a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('pelanggan.katalog') }}" class="footer-link">Belanja</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div id="footer-bottom" class="bg-black">
        <hr class="m-0">
        <div class="container padding-medium pt-3">
            <div class="row mt-3">
                <div class="col-md-6 copyright">
                    <p class="secondary-font">© 2026 JOYMAKER KAOS POLOS. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="secondary-font">Free HTML Template by <a href="https://templatesjungle.com/"
                            target="_blank" class="text-decoration-underline fw-bold text-white-50">
                            TemplatesJungle</a> </p>
                </div>
            </div>
        </div>
    </div>


    <script src="{{ asset('js/jquery-1.11.0.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous">
    </script>
    <script src="{{ asset('js/plugins.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
</body>

</html>