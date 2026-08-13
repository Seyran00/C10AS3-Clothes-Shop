<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clothes Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        .navbar-custom {
            background-color: #1e293b;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-bag-fill text-warning"></i>
                <span>{{ __('app.Clothes Shop') }}</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto align-items-center gap-2 mt-2 mt-lg-0">
                    <ul class="navbar-nav ms-auto align-items-center gap-2 mt-2 mt-lg-0">
                        @auth
                        <li class="nav-item me-lg-2">
                            <span class="text-white fw-bold">
                                <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                            </span>
                        </li>
                        @endauth
                        @auth
                        @if(Auth::user()->is_admin)
                        <li class="nav-item">
                            <a class="btn btn-warning btn-sm fw-bold" href="{{ route('admin.index') }}">
                                <i class="bi bi-shield-lock-fill me-1"></i> {{ __('app.Admin Panel') }}
                            </a>
                        </li>
                        @endif
                        @endauth
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm position-relative" href="{{ route('cart.index') }}">
                                <i class="bi bi-cart3 me-1"></i> {{ __('app.Cart') }}
                                @if(count((array) session('cart')) > 0)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ count((array) session('cart')) }}
                                </span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle text-uppercase" type="button"
                                data-bs-toggle="dropdown">
                                <i class="bi bi-globe me-1"></i> {{ app()->getLocale() }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-1">
                                <li><a class="dropdown-item @if(app()->getLocale() == 'tm') active @endif"
                                        href="{{ route('lang.switch', 'tm') }}">TM</a></li>
                                <li><a class="dropdown-item @if(app()->getLocale() == 'ru') active @endif"
                                        href="{{ route('lang.switch', 'ru') }}">RU</a></li>
                                <li><a class="dropdown-item @if(app()->getLocale() == 'en') active @endif"
                                        href="{{ route('lang.switch', 'en') }}">EN</a></li>
                            </ul>
                        </li>
                        @auth
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">
                                    <i class="bi bi-box-arrow-right me-1"></i> {{ __('app.Logout') }}
                                </button>
                            </form>
                        </li>
                        @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-in-right me-1"></i> {{ __('app.Login') }}
                            </a>
                        </li>
                        @endauth
                    </ul>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container my-4">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <main class="flex-grow-1">
            @yield('content')
        </main>
    </div>
    <footer class="bg-dark text-light mt-auto pt-5 pb-3 border-top border-secondary">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold text-warning d-flex align-items-center gap-1">
                        <i class="bi bi-bag-fill"></i>{{ __('app.Clothes Shop') }}
                    </h5>
                    <p class="text-secondary small mt-2">
                        {{ __('app.High quality clothes for those who value style and comfort.') }}
                    </p>
                </div>
                <div class="col-md-4">
                    <h6 class="text-uppercase text-warning fw-bold mb-3">{{ __('app.Navigation') }}</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('home') }}"
                                class="text-decoration-none text-light opacity-75">{{ __('app.Home') }}</a></li>
                        <li class="mb-2"><a href="{{ route('cart.index') }}"
                                class="text-decoration-none text-light opacity-75">{{ __('app.Cart') }}</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}"
                                class="text-decoration-none text-light opacity-75">{{ __('app.About Us') }}</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}"
                                class="text-decoration-none text-light opacity-75">{{ __('app.Contact') }}</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="text-uppercase text-warning fw-bold mb-3">{{ __('app.Contact') }}</h6>
                    <ul class="list-unstyled small text-secondary">
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-geo-alt text-warning"></i> Turkmenistan, Ashgabat
                        </li>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-envelope text-warning"></i> seyran.ovezgeldiyev@icloud.com
                        </li>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-instagram text-warning"></i> The_sefo
                        </li>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-tiktok text-warning"></i> The_sefo
                        </li>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-github text-warning"></i> Seyran00
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-column text-center small text-secondary">
                <p class=" mb-0">&copy;{{ date('Y') }} {{ __('app.Clothes Shop') }} - {{ __('app.All rights reserved.') }}</p>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>