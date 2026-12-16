<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Manajemen User - Grosir Kaos Polos Joymaker')</title>

    <link rel="icon" href="{{ asset('admin-assets/images/favicon.ico') }}">

    <!-- Bootstrap & Libraries -->
    <link rel="stylesheet" href="{{ asset('admin-assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/libs/flatpickr/flatpickr.min.css') }}">

    <!-- Spark Admin CSS -->
    <link rel="stylesheet" href="{{ asset('admin-assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/css/joymaker-admin-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/joymaker-responsive.css') }}">
</head>

<body class="joymaker-admin" data-bs-theme="light">

    <!-- SIDEBAR -->
    <div class="sidebar-wrapper" id="sidebar">

        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <i class="bi bi-asterisk"></i>
            <span>Grosir Kaos Polos Joymaker</span>
        </a>

        <div class="flex-grow-1 overflow-y-auto">

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Management</div>

                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item"><a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a></li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.users.index') }}"
                           class="sidebar-menu-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i>
                            <span>Manajemen User</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- PROFILE SIDEBAR -->
        <div class="sidebar-profile">
            <img src="{{ asset('admin-assets/images/avatar.png') }}"
                 alt="{{ Auth::user()->name ?? 'Admin' }}"
                 class="sidebar-profile-img">

            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name">{{ Auth::user()->name ?? 'Administrator' }}</div>
                <div class="sidebar-profile-email">{{ Auth::user()->email ?? 'admin@email.com' }}</div>
            </div>
        </div>

    </div>


    <!-- MAIN WRAPPER -->
    <div class="main-wrapper">

        <!-- NAVBAR -->
        <header class="navbar-custom">

            <div class="navbar-left">

                <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                        id="desktop-sidebar-toggle">
                    <i class="bi bi-chevron-bar-left"></i>
                </button>

                <button class="sidebar-toggle-btn me-2" id="sidebar-toggle">
                    <i class="bi bi-list"></i>
                </button>

                <div class="dropdown ms-2">
                    <button class="btn-quick-action dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown">
                        <i class="bi bi-plus-lg"></i>
                        <span>Create</span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-quick-action">
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.users.create') }}">
                                <i class="bi bi-person-plus"></i> New User
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- SEARCH -->
            <form action="{{ route('admin.users.index') }}" method="GET" class="navbar-search-wrapper">
             <input type="text"
                     name="search"
                     value="{{ request('search') }}"
                    class="navbar-search-input"
                    placeholder="Cari nama, email, atau role..."
                    id="main-search">

            <button type="submit" class="navbar-search-btn">
        <i class="bi bi-search"></i>
    </button>
</form>

            <!-- NAVBAR ACTIONS -->
            <div class="navbar-actions">

                <button class="navbar-action-btn me-1" id="btn-fullscreen">
                    <i class="bi bi-arrows-fullscreen"></i>
                </button>

                @unless(Auth::check())
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm ms-2">Login</a>
                @endunless

                <div class="dropdown ms-2">
                    <button class="navbar-profile-btn dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown">

                        <img src="{{ asset('admin-assets/images/avatar.png') }}"
                             alt="Profile"
                             class="navbar-profile-img">

                        <span class="navbar-profile-name d-none d-md-inline">
                            {{ Auth::user()->name ?? 'Administrator' }}
                        </span>

                        <i class="bi bi-chevron-down navbar-profile-caret"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile">
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <i class="bi bi-person me-2"></i> My Profile
                            </a>
                        </li>

                        <li>
                            <div class="dropdown-item-text small py-2">
                                <span class="d-block text-muted" style="font-size: 0.75rem;">
                                    <i class="bi bi-clock me-1"></i> Terakhir dikunjungi:
                                </span>
                                <span class="fw-semibold text-dark">
                                    {{ session('last_login', now()->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') . ' WIB') }}
                                </span>
                            </div>
                        </li>

                        <li><hr class="dropdown-divider my-1"></li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex align-items-center text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>

        </header>


        <!-- CONTENT -->
        <main class="container-fluid p-4">

            @yield('content')

        </main>


        <!-- FOOTER -->
        <footer class="footer-custom">

            <div class="footer-left">
                <span class="footer-logo">
                    <i class="bi bi-asterisk"></i> Grosir Kaos Polos Joymaker
                </span>

                <span class="footer-separator">|</span>

                <span class="footer-copy">
                    &copy; 2026 Grosir Kaos Polos Joymaker
                </span>
            </div>

            <div class="footer-right">
                <ul class="footer-links">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="footer-link">
                            Manajemen User
                        </a>
                    </li>
                </ul>
            </div>

        </footer>

    </div>


    <!-- JAVASCRIPT -->
    <script src="{{ asset('admin-assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/dashboard.js') }}"></script>

</body>
</html>