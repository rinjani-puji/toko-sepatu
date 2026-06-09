<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko Sepatu') | {{ config('app.name') }}</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- AdminLTE 3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Bootstrap 5 Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body, .wrapper { font-family: 'Inter', sans-serif !important; }

        /* Sidebar Gradient */
        .main-sidebar {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%) !important;
            box-shadow: 4px 0 20px rgba(0,0,0,0.3);
        }
        .brand-link {
            background: linear-gradient(135deg, #6366f1, #8b5cf6) !important;
            border-bottom: none !important;
            padding: 16px 15px !important;
        }
        .brand-link .brand-text {
            font-weight: 700 !important;
            font-size: 1.1rem !important;
            letter-spacing: 0.5px;
        }
        .brand-link .brand-image {
            font-size: 1.5rem;
            margin-right: 8px;
            opacity: 1 !important;
        }

        /* Nav items */
        .nav-sidebar .nav-item .nav-link {
            color: #cbd5e1 !important;
            border-radius: 8px !important;
            margin: 2px 8px !important;
            padding: 10px 12px !important;
            transition: all 0.25s ease;
            font-weight: 500;
        }
        .nav-sidebar .nav-item .nav-link:hover {
            background: rgba(99, 102, 241, 0.2) !important;
            color: #a5b4fc !important;
            transform: translateX(4px);
        }
        .nav-sidebar .nav-item .nav-link.active {
            background: linear-gradient(135deg, #6366f1, #8b5cf6) !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(99,102,241,0.4);
        }
        .nav-sidebar .nav-item .nav-link .nav-icon {
            color: inherit !important;
            width: 1.4rem;
        }
        .nav-header {
            color: #64748b !important;
            font-size: 0.7rem !important;
            font-weight: 600 !important;
            letter-spacing: 1px;
            padding: 10px 20px 4px !important;
        }

        /* Topbar */
        .main-header.navbar {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%) !important;
            border-bottom: none !important;
            box-shadow: 0 2px 15px rgba(99,102,241,0.4);
        }
        .main-header .nav-link { color: #fff !important; }
        .main-header .navbar-brand { color: #fff !important; font-weight: 700; }

        /* Content area */
        .content-wrapper { background: #f1f5f9 !important; }
        .content-header h1 { font-weight: 700; color: #1e293b; font-size: 1.5rem; }
        .breadcrumb-item.active { color: #64748b; }

        /* Cards */
        .card {
            border: none !important;
            border-radius: 14px !important;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.1) !important; }
        .card-header {
            border-radius: 14px 14px 0 0 !important;
            border-bottom: 1px solid rgba(0,0,0,0.06) !important;
            font-weight: 600;
            background: #fff !important;
            padding: 16px 20px !important;
        }
        .card-body { padding: 20px !important; }

        /* Stat Cards */
        .stat-card {
            background: linear-gradient(135deg, var(--card-from), var(--card-to)) !important;
            color: #fff !important;
            border-radius: 16px !important;
        }
        .stat-card .inner h3 { font-size: 2rem; font-weight: 700; margin: 0; }
        .stat-card .inner p  { font-size: 0.9rem; opacity: 0.9; margin: 0; }
        .stat-card .icon { font-size: 3rem; opacity: 0.25; }
        .stat-card .small-box-footer { background: rgba(0,0,0,0.15) !important; border-radius: 0 0 16px 16px; }

        /* Buttons */
        .btn { border-radius: 8px !important; font-weight: 500; padding: 6px 14px; }
        .btn-primary   { background: linear-gradient(135deg,#6366f1,#8b5cf6) !important; border: none !important; }
        .btn-success   { background: linear-gradient(135deg,#10b981,#059669) !important; border: none !important; }
        .btn-warning   { background: linear-gradient(135deg,#f59e0b,#d97706) !important; border: none !important; color:#fff !important; }
        .btn-danger    { background: linear-gradient(135deg,#ef4444,#dc2626) !important; border: none !important; }
        .btn-info      { background: linear-gradient(135deg,#06b6d4,#0891b2) !important; border: none !important; }
        .btn-secondary { background: linear-gradient(135deg,#64748b,#475569) !important; border: none !important; }
        .btn:hover     { filter: brightness(1.1); transform: translateY(-1px); transition: all 0.2s; }

        /* Tables */
        .table { border-radius: 8px; overflow: hidden; }
        .table thead th {
            background: linear-gradient(135deg,#6366f1,#8b5cf6) !important;
            color: #fff !important;
            font-weight: 600;
            border: none !important;
            padding: 12px 16px;
        }
        .table tbody tr:hover { background: #f8fafc; }
        .table td { vertical-align: middle !important; padding: 10px 16px; }

        /* Badges */
        .badge { border-radius: 6px !important; font-weight: 500; padding: 4px 10px; }

        /* Form controls */
        .form-control, .form-select {
            border-radius: 8px !important;
            border: 1.5px solid #e2e8f0 !important;
            padding: 10px 14px !important;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15) !important;
        }

        /* Sidebar user panel */
        .user-panel { border-bottom: 1px solid rgba(255,255,255,0.1) !important; padding: 14px !important; }
        .user-panel .info a { color: #e2e8f0 !important; font-weight: 600; }
        .user-panel .info small { color: #94a3b8; }
        .user-panel img { border: 2px solid rgba(255,255,255,0.3); }

        /* Pagination */
        .pagination .page-link {
            border-radius: 8px !important;
            margin: 0 2px;
            border: 1.5px solid #e2e8f0;
            color: #6366f1;
            font-weight: 500;
        }
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg,#6366f1,#8b5cf6) !important;
            border-color: transparent !important;
        }

        /* Image thumbnail */
        .img-thumbnail-buah {
            width: 55px; height: 55px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
        }

        /* Alert flash */
        .alert { border-radius: 10px !important; border: none !important; font-weight: 500; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-danger  { background: #fee2e2; color: #991b1b; }
        .alert-warning { background: #fef9c3; color: #854d0e; }

        /* Sidebar footer link */
        .sidebar-footer { padding: 10px; margin-top: auto; }
    </style>

    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-dark">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard') }}" class="nav-link fw-semibold">
                    <i class="bi bi-house-door-fill me-1"></i>
                    {{ config('app.name') }}
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" data-bs-toggle="dropdown" href="#">
                    <i class="far fa-user-circle fa-lg me-1"></i>
                    <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                    <i class="fas fa-caret-down ms-1"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow-lg" style="border-radius:12px; border:none; min-width:200px;">
                    <div class="dropdown-item-text py-2 px-3">
                        <div class="fw-semibold" style="color:#1e293b;">{{ Auth::user()->name }}</div>
                        <small class="text-muted">{{ Auth::user()->email }}</small>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">
                        <i class="bi bi-person-gear me-2" style="color:#6366f1;"></i> Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>
    <!-- /Navbar -->

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand -->
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-image">👟</span>
            <span class="brand-text font-weight-light">Toko Sepatu</span>
        </a>

        <div class="sidebar">
            <!-- User Panel -->
            <div class="user-panel mt-3 pb-3 mb-2 d-flex">
                <div class="image">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff&size=64"
                         class="img-circle elevation-2" alt="{{ Auth::user()->name }}">
                </div>
                <div class="info">
                    <a href="{{ route('profile.edit') }}" class="d-block">{{ Auth::user()->name }}</a>
                    <small>{{ Auth::user()->email }}</small>
                </div>
            </div>

            <!-- Nav Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                    <li class="nav-header">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA MASTER</li>

                    <li class="nav-item">
                        <a href="{{ route('sepatu.index') }}"
                           class="nav-link {{ request()->routeIs('sepatu.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-shoe-prints"></i>
                            <p>Data Sepatu</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('transaksi.index') }}"
                           class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-receipt-cutoff"></i>
                            <p>Transaksi</p>
                        </a>
                    </li>

                    <li class="nav-header">AKUN</li>

                    <li class="nav-item">
                        <a href="{{ route('profile.edit') }}"
                           class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-person-circle"></i>
                            <p>Profile</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                                <i class="nav-icon bi bi-box-arrow-right" style="color:#f87171;"></i>
                                <p style="color:#f87171;">Logout</p>
                            </button>
                        </form>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>
    <!-- /Sidebar -->

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2 align-items-center">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('page-title', 'Dashboard')</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}" style="color:#6366f1;">
                                    <i class="bi bi-house-door-fill"></i> Home
                                </a>
                            </li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Content Header -->

        <!-- Main Content -->
        <section class="content">
            <div class="container-fluid">

                <!-- Flash Messages (SweetAlert2 Toast) -->
                @if(session('success'))
                    <div id="flash-success" data-message="{{ session('success') }}"></div>
                @endif
                @if(session('error'))
                    <div id="flash-error" data-message="{{ session('error') }}"></div>
                @endif
                @if(session('warning'))
                    <div id="flash-warning" data-message="{{ session('warning') }}"></div>
                @endif
                @if(session('info'))
                    <div id="flash-info" data-message="{{ session('info') }}"></div>
                @endif

                @yield('content')
            </div>
        </section>
        <!-- /Main Content -->
    </div>
    <!-- /Content Wrapper -->

    <!-- Footer -->
    <footer class="main-footer" style="background:#fff; border-top:1px solid #e2e8f0;">
        <strong style="color:#6366f1;">© {{ date('Y') }} Toko Sepatu</strong> — Dibangun dengan
        <i class="bi bi-heart-fill" style="color:#ef4444;"></i> menggunakan Laravel 12 + AdminLTE 3
        <div class="float-right d-none d-sm-inline-block">
            <b>Versi</b> 1.0.0
        </div>
    </footer>

</div>
<!-- /Wrapper -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE 3 -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // ── SweetAlert2 Toast Helper ──────────────────────────────────────────────
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    // ── Show flash messages as toasts ────────────────────────────────────────
    const flashSuccess = document.getElementById('flash-success');
    if (flashSuccess) {
        Toast.fire({
            icon: 'success',
            title: flashSuccess.dataset.message
        });
    }

    const flashError = document.getElementById('flash-error');
    if (flashError) {
        Toast.fire({
            icon: 'error',
            html: flashError.dataset.message,
            timer: 6000
        });
    }

    const flashWarning = document.getElementById('flash-warning');
    if (flashWarning) {
        Toast.fire({
            icon: 'warning',
            title: flashWarning.dataset.message,
            timer: 5000
        });
    }

    const flashInfo = document.getElementById('flash-info');
    if (flashInfo) {
        Toast.fire({
            icon: 'info',
            title: flashInfo.dataset.message
        });
    }

    // ── SweetAlert2 Delete Confirmation ──────────────────────────────────────
    document.querySelectorAll('.btn-delete').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            Swal.fire({
                title: 'Hapus Data?',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="bi bi-trash3"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-4',
                    confirmButton: 'rounded-3',
                    cancelButton: 'rounded-3',
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

@stack('scripts')
</body>
</html>
