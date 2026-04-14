<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'RiceShop') }} - @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --sidebar-width: 260px; --sidebar-bg: #1a3a1a; --sidebar-text: #a8c5a8; --sidebar-active: #5cb85c; --accent: #5cb85c; --accent-hover: #4cae4c; }
        body { font-family: 'Figtree', sans-serif; background-color: #f0f7f0; min-height: 100vh; }
        #sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; left: 0; background: var(--sidebar-bg); z-index: 1000; overflow-y: auto; }
        .sidebar-brand { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .sidebar-brand h5 { color: #fff; font-weight: 700; font-size: 1rem; margin: 0; }
        .sidebar-brand small { color: var(--sidebar-text); font-size: 0.72rem; }
        .sidebar-nav .nav-label { color: #4a7a4a; font-size: 0.68rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; padding: 16px 20px 6px; }
        .sidebar-nav .nav-item a { display: flex; align-items: center; gap: 10px; color: var(--sidebar-text); text-decoration: none; padding: 10px 20px; font-size: 0.875rem; border-radius: 6px; margin: 2px 10px; transition: all 0.2s; }
        .sidebar-nav .nav-item a:hover, .sidebar-nav .nav-item a.active { background: rgba(92,184,92,0.15); color: var(--sidebar-active); }
        .sidebar-nav .nav-item a i { font-size: 1rem; width: 20px; text-align: center; }
        #main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar { height: 60px; background: #fff; border-bottom: 1px solid #d4edda; display: flex; align-items: center; padding: 0 24px; position: sticky; top: 0; z-index: 999; }
        .page-body { padding: 24px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
        .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; border-radius: 12px 12px 0 0 !important; padding: 16px 20px; font-weight: 600; }
        .stat-card { border-radius: 14px; padding: 22px; color: #fff; position: relative; overflow: hidden; }
        .stat-card .stat-icon { font-size: 2.5rem; opacity: 0.2; position: absolute; right: 20px; top: 20px; }
        .stat-card .stat-number { font-size: 2rem; font-weight: 700; }
        .stat-card .stat-label { font-size: 0.8rem; opacity: 0.85; text-transform: uppercase; letter-spacing: 0.5px; }
        .bg-g1 { background: linear-gradient(135deg, #5cb85c, #3d8b3d); }
        .bg-g2 { background: linear-gradient(135deg, #f0ad4e, #d58512); }
        .bg-g3 { background: linear-gradient(135deg, #5bc0de, #31b0d5); }
        .bg-g4 { background: linear-gradient(135deg, #d9534f, #c9302c); }
        .table th { font-size: 0.78rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; background: #f8fff8; }
        .table td { vertical-align: middle; }
        .badge-available   { background: #d4edda; color: #155724; font-weight: 500; }
        .badge-unavailable { background: #f8d7da; color: #721c24; font-weight: 500; }
        .badge-paid        { background: #d4edda; color: #155724; font-weight: 500; }
        .badge-unpaid      { background: #fff3cd; color: #856404; font-weight: 500; }
        .badge-pending     { background: #fff3cd; color: #856404; font-weight: 500; }
        .badge-completed   { background: #d4edda; color: #155724; font-weight: 500; }
        .badge-cancelled   { background: #f8d7da; color: #721c24; font-weight: 500; }
        .btn-primary { background: var(--accent); border-color: var(--accent); }
        .btn-primary:hover { background: var(--accent-hover); border-color: var(--accent-hover); }
        .alert { border-radius: 10px; border: none; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger   { background: #f8d7da; color: #721c24; }
        .form-control:focus, .form-select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(92,184,92,0.15); }
        .form-label { font-weight: 500; font-size: 0.875rem; }
        .page-title { font-size: 1.4rem; font-weight: 700; color: #1a3a1a; }
        .page-subtitle { font-size: 0.82rem; color: #9ca3af; }
        @media (max-width: 768px) { #sidebar { transform: translateX(-100%); } #main-content { margin-left: 0; } }
    </style>
</head>
<body>

<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2 mb-1">
            <div style="width:36px;height:36px;background:var(--accent);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-basket2-fill text-white" style="font-size:1.1rem;"></i>
            </div>
            <div>
                <h5 class="mb-0">RiceShop</h5>
                <small>Rice Selling System</small>
            </div>
        </div>
    </div>
    <div class="sidebar-nav mt-2">
        <div class="nav-label">Main</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
        </ul>
        <div class="nav-label">Products</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('rice.index') }}" class="{{ request()->routeIs('rice.*') ? 'active' : '' }}">
                    <i class="bi bi-bag-fill"></i> Rice Menu
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('rice.create') }}">
                    <i class="bi bi-plus-circle"></i> Add Rice Item
                </a>
            </li>
        </ul>
        <div class="nav-label">Transactions</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i> Orders
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('orders.create') }}">
                    <i class="bi bi-cart-plus"></i> New Order
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('payments.index') }}" class="{{ request()->routeIs('payments.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-coin"></i> Payments
                </a>
            </li>
        </ul>
        <div class="nav-label">Account</div>
        <ul class="nav flex-column pb-4">
            <li class="nav-item">
                <a href="{{ route('profile.edit') }}">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
            </li>
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="#" onclick="this.closest('form').submit()">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </form>
            </li>
        </ul>
    </div>
</nav>

<div id="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center justify-content-between w-100">
            <span class="fw-semibold text-dark" style="font-size:0.95rem;">@yield('title', 'Dashboard')</span>
            <span class="text-muted" style="font-size:0.82rem;"><i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}</span>
        </div>
    </div>
    <div class="page-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
