
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SEKOLAHKU</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <a href="/" class="logo">SekolahKu</a>

        <h2>Dashboard Admin</h2>

        <p>Selamat datang, {{ Auth::user()->name }}!</p>

        <p>Kamu login sebagai:
            <strong>{{ Auth::user()->role }}</strong>
        </p>

        <p>Ini adalah halaman khusus administrator SEKOLAHKU.</p>

        <a href="/" class="btn-auth">Kembali ke Beranda</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</div>
</body>
</html>
