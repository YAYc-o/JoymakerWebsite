@extends('layouts.AppDashboard')

@section('title', 'Profil Saya - JOYMAKER KAOS POLOS')

@section('content')
@include('pelanggan._navbar')
<section class="container py-5 joymaker-customer-page joymaker-profile-page">
    <div class="joymaker-profile-heading mb-4"><div><span class="eyebrow">AREA PELANGGAN</span><h1>Profil Saya</h1><p class="text-secondary mb-0">Kelola informasi akun dan alamat pengiriman kamu.</p></div><a href="{{ route('pelanggan.profile.edit') }}" class="btn btn-dark px-4"><iconify-icon icon="solar:pen-new-square-linear" class="me-2"></iconify-icon>Edit Profil</a></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="row g-4 align-items-start">
        <div class="col-lg-4">
            <div class="joymaker-profile-summary">
                <div class="joymaker-profile-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                <span class="joymaker-profile-label">AKUN PELANGGAN</span>
                <h3>{{ $user->name }}</h3>
                <p>{{ $user->email }}</p>
                <div class="joymaker-profile-divider"></div>
                <div class="joymaker-profile-summary-row"><span><iconify-icon icon="solar:phone-linear"></iconify-icon> Nomor HP</span><strong>{{ $user->phone ?: 'Belum diisi' }}</strong></div>
                <div class="joymaker-profile-summary-row"><span><iconify-icon icon="solar:calendar-linear"></iconify-icon> Bergabung</span><strong>{{ $user->created_at?->format('d M Y') ?? '-' }}</strong></div>
                <a href="{{ route('pelanggan.preorder.index') }}" class="joymaker-profile-preorder-link"><span><iconify-icon icon="mdi:clipboard-text-outline"></iconify-icon> Pesanan Khusus Saya</span><iconify-icon icon="mdi:arrow-right"></iconify-icon></a>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="joymaker-profile-detail-card mb-4">
                <div class="joymaker-profile-section-heading"><div><span>01</span><h5>Informasi Pribadi</h5></div><a href="{{ route('pelanggan.profile.edit') }}">Ubah</a></div>
                <div class="row g-4"><div class="col-md-6"><small>Nama lengkap</small><strong>{{ $user->name }}</strong></div><div class="col-md-6"><small>Alamat email</small><strong>{{ $user->email }}</strong></div><div class="col-md-6"><small>Nomor handphone</small><strong>{{ $user->phone ?: 'Belum diisi' }}</strong></div><div class="col-md-6"><small>Status akun</small><strong><span class="joymaker-account-status"><i></i> Aktif</span></strong></div></div>
            </div>
            <div class="joymaker-profile-detail-card">
                <div class="joymaker-profile-section-heading"><div><span>02</span><h5>Alamat Pengiriman</h5></div><a href="{{ route('pelanggan.profile.edit') }}">Ubah</a></div>
                <div class="mb-4"><small>Alamat lengkap</small><strong>{{ $user->address ?: 'Belum diisi' }}</strong></div>
                <div class="row g-4"><div class="col-md-6"><small>Kecamatan</small><strong>{{ $user->district ?: 'Belum diisi' }}</strong></div><div class="col-md-6"><small>Kota / Kabupaten</small><strong>{{ $user->city ?: 'Belum diisi' }}</strong></div><div class="col-md-6"><small>Provinsi</small><strong>{{ $user->province ?: 'Belum diisi' }}</strong></div><div class="col-md-6"><small>Kode pos</small><strong>{{ $user->postal_code ?: 'Belum diisi' }}</strong></div></div>
            </div>
            <div class="joymaker-profile-actions"><a href="{{ route('pelanggan.pesanan.index') }}" class="btn btn-outline-dark"><iconify-icon icon="solar:box-linear" class="me-2"></iconify-icon>Riwayat Pesanan</a><form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="btn btn-outline-danger"><iconify-icon icon="solar:logout-2-linear" class="me-2"></iconify-icon>Logout</button></form></div>
        </div>
    </div>
</section>
@endsection
