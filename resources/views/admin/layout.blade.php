<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #2c3e50; }
        .sidebar a { color: #bdc3c7; text-decoration: none; display: block; padding: 12px 20px; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; }
        .sidebar .brand { color: white; font-size: 1.2rem; font-weight: bold; padding: 20px; border-bottom: 1px solid #34495e; }
    </style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar col-2">
        <div class="brand">🏠 RentUzHomes</div>
        <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">📊 Dashboard</a>
        <a href="/admin/users" class="{{ request()->is('admin/users') ? 'active' : '' }}">👥 Foydalanuvchilar</a>
        <a href="/admin/questions" class="{{ request()->is('admin/questions') ? 'active' : '' }}">❓ Вопросы</a>
        <a href="/admin/settings" class="{{ request()->is('admin/settings') ? 'active' : '' }}">⚙️ Настройки</a>
    </div>
    <div class="col-10 p-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
</div>
</body>
</html>
