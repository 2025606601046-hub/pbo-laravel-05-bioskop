<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LayarNusantara â€” Bioskop & Teater Independen')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --cine-dark: #0f1117;
            --cine-card: #181c26;
            --cine-border: #282e3f;
            --cine-gold: #e5a93c;
            --cine-gold-hover: #f3bc52;
            --cine-crimson: #c93b4b;
        }

        body {
            background-color: var(--cine-dark);
            color: #eef1f7;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-cine {
            background-color: rgba(15, 17, 23, 0.95);
            border-bottom: 1px solid var(--cine-border);
            backdrop-filter: blur(8px);
        }

        .brand-gold {
            color: var(--cine-gold) !important;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .card-cine {
            background-color: var(--cine-card);
            border: 1px solid var(--cine-border);
            border-radius: 14px;
            color: #eef1f7;
        }

        .btn-gold {
            background-color: var(--cine-gold);
            color: #111319;
            font-weight: 600;
            border: none;
        }

        .btn-gold:hover {
            background-color: var(--cine-gold-hover);
            color: #111319;
        }

        .btn-outline-gold {
            border: 1px solid var(--cine-gold);
            color: var(--cine-gold);
        }

        .btn-outline-gold:hover {
            background-color: var(--cine-gold);
            color: #111319;
        }

        .table-cine {
            color: #eef1f7;
            --bs-table-bg: transparent;
            --bs-table-color: #eef1f7;
            --bs-table-border-color: var(--cine-border);
        }

        .form-control,
        .form-select {
            background-color: #12151e;
            border-color: var(--cine-border);
            color: #eef1f7;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #12151e;
            border-color: var(--cine-gold);
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(229, 169, 60, 0.2);
        }

        .badge-premiere {
            background: linear-gradient(135deg, #e5a93c, #b87c19);
            color: #111;
            font-weight: 700;
        }

        footer {
            margin-top: auto;
            border-top: 1px solid var(--cine-border);
            background-color: #0b0d12;
        }
    </style>
    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-cine sticky-top">
        <div class="container">
            <a class="navbar-brand brand-gold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-film fs-4"></i>
                <span>LAYARNUSANTARA</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active text-warning' : '' }}" href="{{ route('home') }}">
                            Katalog Tayang
                        </a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active text-warning' : '' }}" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->is('admin/*') ? 'active text-warning' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            Kelola Teater
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="{{ route('admin.films.index') }}"><i class="bi bi-camera-reels me-2"></i>Film & Teater</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.studios.index') }}"><i class="bi bi-building me-2"></i>Studio & Panggung</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.schedules.index') }}"><i class="bi bi-calendar-event me-2"></i>Jadwal Tayang</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.promos.index') }}"><i class="bi bi-ticket-perforated me-2"></i>Voucher & Promo</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-warning" href="{{ route('admin.reports.index') }}"><i class="bi bi-bar-chart-line me-2"></i>Laporan & Check-In</a></li>
                        </ul>
                    </li>
                    @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-gold btn-sm px-3">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-gold btn-sm px-3">Daftar Penonton</a>
                    @else
                    <span class="badge bg-secondary text-uppercase me-1">{{ auth()->user()->role }}</span>
                    <span class="text-light small me-2 d-none d-md-inline">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger border-0">
            <ul class="mb-0 small">
                @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    <footer class="py-3 text-center text-secondary small">
        <div class="container">
            <strong>LayarNusantara â€” Sistem Reservasi Bioskop & Teater Independen</strong> &bull;
            Tugas Besar Praktikum PBO &times; Laravel oleh <strong>Zahra Naila Fauziah</strong>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
