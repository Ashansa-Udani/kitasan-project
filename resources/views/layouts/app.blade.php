<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>北三工業 KiTASAN - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: calc(100vh - 56px); background: #2c3e50; }
        .sidebar .nav-link { color: #bdc3c7; padding: 10px 20px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #34495e; }
        .sidebar .nav-link i { width: 20px; }
        .sidebar-section { color: #607080; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; padding: 8px 20px 4px; }
        .main-content { padding: 20px; }
        .card { box-shadow: 0 1px 4px rgba(0,0,0,.1); border: none; }
        .card-header { background: #fff; border-bottom: 2px solid #e9ecef; font-weight: 600; }
        .profit-ok { color: #28a745; font-weight: bold; }
        .profit-ng { color: #dc3545; font-weight: bold; }
        .staff-badge { display:inline-block; padding:6px 14px; border-radius:20px; font-size:13px; font-weight:600; cursor:pointer; border: none; }
        .staff-ok { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .staff-ng { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
        @media print { .no-print { display:none; } }
    </style>
    @stack('styles')
</head>
<body>

{{-- TOP NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark no-print">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            <i class="fas fa-building me-2"></i>北三工業 KiTASAN
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">

                {{-- Language Switcher --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-globe me-1"></i>
                        {{ app()->getLocale() == 'ja' ? '日本語' : 'English' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item {{ app()->getLocale()=='ja' ? 'active' : '' }}"
                               href="{{ route('lang', 'ja') }}">
                                🇯🇵 日本語
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ app()->getLocale()=='en' ? 'active' : '' }}"
                               href="{{ route('lang', 'en') }}">
                                🇺🇸 English
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- User name --}}
                @auth
                <li class="nav-item">
                    <span class="nav-link text-light">
                        <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
                    </span>
                </li>

                {{-- Logout --}}
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-sign-out-alt me-1"></i>{{ __('messages.logout') }}
                        </button>
                    </form>
                </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>

<div class="d-flex">

    {{-- SIDEBAR --}}
    @auth
    <div class="sidebar no-print" style="width:220px; min-width:220px;">
        <ul class="nav flex-column pt-3">

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt me-2"></i>{{ __('messages.dashboard') }}
                </a>
            </li>

            <li class="nav-item mt-2">
                <div class="sidebar-section">{{ app()->getLocale()=='ja' ? '業務管理' : 'Business' }}</div>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('estimates*') ? 'active' : '' }}"
                   href="{{ route('estimates.index') }}">
                    <i class="fas fa-file-invoice me-2"></i>{{ __('messages.estimates') }}
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('orders*') ? 'active' : '' }}"
                   href="{{ route('orders.index') }}">
                    <i class="fas fa-clipboard-list me-2"></i>{{ __('messages.orders') }}
                </a>
            </li>

            <li class="nav-item mt-2">
                <div class="sidebar-section">{{ app()->getLocale()=='ja' ? '報告書' : 'Reports' }}</div>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('work_reports*') ? 'active' : '' }}"
                   href="{{ route('work_reports.index') }}">
                    <i class="fas fa-hard-hat me-2"></i>{{ __('messages.work_reports') }}
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('photo_reports*') ? 'active' : '' }}"
                   href="{{ route('photo_reports.index') }}">
                    <i class="fas fa-camera me-2"></i>{{ __('messages.photo_reports') }}
                </a>
            </li>

        </ul>
    </div>
    @endauth

    {{-- MAIN CONTENT --}}
    <div class="flex-grow-1 main-content">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>