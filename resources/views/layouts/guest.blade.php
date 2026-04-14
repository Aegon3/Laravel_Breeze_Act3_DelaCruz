<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'RiceShop') }} - @yield('title')</title>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Figtree', sans-serif; background: linear-gradient(135deg, #1a3a1a 0%, #2d5a2d 50%, #1a4a1a 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .auth-wrapper { width: 100%; max-width: 440px; padding: 20px; }
        .auth-card { background: #fff; border-radius: 20px; padding: 40px; box-shadow: 0 25px 60px rgba(0,0,0,0.3); }
        .auth-logo { width: 56px; height: 56px; background: linear-gradient(135deg, #5cb85c, #3d8b3d); border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .auth-title { font-size: 1.5rem; font-weight: 700; color: #1a3a1a; text-align: center; margin-bottom: 4px; }
        .auth-subtitle { text-align: center; color: #9ca3af; font-size: 0.85rem; margin-bottom: 28px; }
        .form-control { border-radius: 10px; padding: 10px 14px; font-size: 0.9rem; border-color: #e5e7eb; }
        .form-control:focus { border-color: #5cb85c; box-shadow: 0 0 0 3px rgba(92,184,92,0.15); }
        .form-label { font-weight: 500; font-size: 0.85rem; color: #374151; }
        .btn-auth { background: linear-gradient(135deg, #5cb85c, #3d8b3d); border: none; border-radius: 10px; padding: 11px; font-weight: 600; color: #fff; width: 100%; font-size: 0.95rem; }
        .btn-auth:hover { opacity: 0.9; color: #fff; }
        .auth-link { color: #5cb85c; text-decoration: none; font-size: 0.85rem; }
        .auth-link:hover { text-decoration: underline; }
        .divider { border-color: #f0f0f0; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-logo"><i class="bi bi-basket2-fill text-white fs-3"></i></div>
            <h1 class="auth-title">RiceShop</h1>
            <p class="auth-subtitle">Rice Selling Management System</p>
            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
