<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'POS Supermarket')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/boxicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
    @stack('styles')
</head>

<body>

<!-- Navbar -->
<div class="navbar-area">
    <div class="main-nav top-nav">
        <div class="container">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="Logo">
                </a>

                <div class="collapse navbar-collapse mean-menu">
                    <ul class="navbar-nav m-auto">

                        @auth
                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                            </li>

                            @if(in_array(auth()->user()->role, ['leader_kasir', 'kasir']))
                            <li class="nav-item">
                                <a href="{{ route('transaction.index') }}" class="nav-link">Kasir</a>
                            </li>
                            @endif

                            @if(auth()->user()->canAccess('view_reports') || auth()->user()->role === 'superadmin')
                            <li class="nav-item">
                                <a href="{{ route('report.index') }}" class="nav-link">Laporan</a>
                            </li>
                            @endif

                            @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                            <li class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Master Data</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('product.index') }}">Barang</a></li>
                                    <li><a class="dropdown-item" href="{{ route('category.index') }}">Kategori</a></li>
                                </ul>
                            </li>
                            @endif

                            @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                            <li class="nav-item">
                                <a href="{{ route('user.index') }}" class="nav-link">User</a>
                            </li>
                            @endif

                            @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                            <li class="nav-item">
                                <a href="{{ route('setting.index') }}" class="nav-link">Setting</a>
                            </li>
                            @endif

                            @if(auth()->user()->role === 'superadmin')
                            <li class="nav-item">
                                <a href="{{ route('backup.index') }}" class="nav-link">Backup</a>
                            </li>
                            @endif

                            @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                            <li class="nav-item">
                                <a href="{{ route('permission.index') }}" class="nav-link">Hak Akses</a>
                            </li>
                            @endif

                            <li class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle">
                                    {{ auth()->user()->name }}
                                    <span class="badge bg-primary ms-1">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a href="{{ route('profile.pin.edit') }}" class="dropdown-item">
                                            Ubah PIN
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Sign In</a></li>
                            <li class="nav-item"><a href="{{ route('register') }}" class="nav-link">Sign Up</a></li>
                        @endauth

                    </ul>
                </div>
            </nav>
        </div>
    </div>
</div>
<!-- End Navbar -->

<!-- Main Content -->
<main class="py-5" style="min-height:70vh">
    <div class="container">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @yield('content')
    </div>
</main>

    <!-- Footer Area -->
    <footer id="footer" class="footer-area bg-footer">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-single">
                            <div class="footer-single-content">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('assets/img/footer-logo.png') }}" alt="Logo">
                                </a>
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum efficitur convallis arcu, id dapibus nulla tincidunt.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <div class="bottom-text text-center">
                            <p>
                                Copyright © {{ date('Y') }} Bonsa. All Rights Reserved by
                                <a href="https://hibootstrap.com/" target="_blank">HiBootstrap</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Area End -->

    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/meanmenu.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('assets/js/form-validator.min.js') }}"></script>
    <script src="{{ asset('assets/js/contact-form-script.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>

    @stack('scripts')
</body>
</html>