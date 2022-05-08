<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Zcodes | web, blockchain, startup, custom development</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ secure_asset('assets/img/favicon.png') }}">
    <link rel="stylesheet" href="{{ secure_asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('assets/css/bootstrap-datetimepicker.min.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('assets/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('assets/plugins/aos/aos.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('assets/css/styles.css') }}">


</head>

<body>
    <div class="main-wrapper">
        <header class="header">
            <div class="header-fixed">
                <nav class="navbar navbar-expand-lg header-nav">
                    <div class="navbar-header">
                        <a id="mobile_btn" href="javascript:void(0);">
                            <span class="bar-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </a>
                        <a href="/" class="navbar-brand logo">

                            <img src="{{ secure_asset('img/z code.png') }}" class="img-fluid" alt="Logo" style="background:#000">
                        </a>
                    </div>
                    <div class="main-menu-wrapper">
                        <div class="menu-header">
                            <a href="/" class="menu-logo">
                                ZCODES

                                {{-- <img src="{{ secure_asset('assets/img/logo.png') }}" class="img-fluid" alt="Logo"> --}}
                            </a>
                            <a id="menu_close" class="menu-close" href="javascript:void(0);">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                        <ul class="main-nav">
                            <li class="active"><a href="/">Home</a></li>
                            <li class=""><a href="/services">Services</a></li>
                            <li class=""><a href="/blog">Blog</a></li>
                            <li class=""><a href="/works">Works</a></li>

                            <li class="login-link">
                                <a href="/login">Login / Signup</a>
                            </li>
                        </ul>
                    </div>
                    <ul class="nav header-navbar-rht">
                        @guest
                        <li class="nav-item">
                            <a class="nav-link" href="/login">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link header-login" href="/register">Register</a>
                        </li>
                        @else

                        <li class="nav-item dropdown has-arrow logged-item">
                            <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                                <span class="user-img">
                                    <img class="rounded-circle" src="{{ asset('assets/img/user/user.jpg') }}" width="31" alt="Ezra Okenda">
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <div class="user-header">
                                    <div class="avatar avatar-sm">
                                        <img src="{{ asset('assets/img/user/user.jpg') }}" alt="User Image" class="avatar-img rounded-circle">
                                    </div>
                                    <div class="user-text">
                                        <h6>{{ Auth::user()->name }}</h6>
                                        <p class="text-muted mb-0">{{ Auth::user()->account_type }}</p>
                                    </div>
                                </div>
                                <a class="dropdown-item" href="/dashboard">Dashboard</a>
                                <a class="dropdown-item" href="/profile/{{ Auth::user()->id }}">Profile Settings</a>
                                <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault();
                                document.getElementById('logout-form').submit();">
                                    <i class="ni ni-user-run"></i>
                                    <span>{{ __('Logout') }}</span>
                                </a>
                            </div>
                        </li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        @endguest
                    </ul>
                </nav>
            </div>
        </header>
        @yield('content')
        @include('partials.footer')
    </div>

    <script data-cfasync="false" src="{{ secure_asset('cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js') }}">
    </script>
    <script src="{{ secure_asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ secure_asset('assets/js/bootstrap.js') }}"></script>
    <script src="{{ secure_asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ secure_asset('assets/js/moment.min.js') }}"></script>
    <script src="{{ secure_asset('assets/js/bootstrap-datetimepicker.min.js') }}"></script>
    <script src="{{ secure_asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ secure_asset('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ secure_asset('assets/plugins/aos/aos.js') }}"></script>
    <script src="{{ secure_asset('assets/js/script.js') }}"></script>
    <script src="{{ secure_asset('assets/js/slick.min.js') }}"></script>
    <script src="{{ secure_asset('assets/js/templatemo.js') }}"></script>
    <script src="{{ secure_asset('assets/js/templatemo.min.js') }}"></script>
    <script src="{{ secure_asset('assets/lib/wow/wow.min.js') }}"></script>
    <script src="{{ secure_asset('assets/lib/easing/easing.min.js') }}"></script>
    <script src="{{ secure_asset('assets/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ secure_asset('assets/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ secure_asset('assets/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ secure_asset('assets/js/boostrap.bundle.min.js') }}"></script>
    <script src="{{ secure_asset('assets1/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ secure_asset('assets1/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ secure_asset('assets1/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ secure_asset('assets1/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ secure_asset('assets1/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ secure_asset('assets/js/script.js') }}"></script>
    <script src="{{ secure_asset('assets/js/main.js') }}"></script>
    <script src="{{ secure_asset('assets1/js/main.js') }}"></script>
    <script src="{{ secure_asset('assets/js/zcodes.js') }}"></script>
    <script src="{{ secure_asset('assets/js/finance.js') }}"></script>
</body>

</html>