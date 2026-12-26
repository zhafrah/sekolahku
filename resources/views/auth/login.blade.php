<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SEKOLAHKU</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <a href="/" class="logo">SekolahKu</a>
        <h2>Selamat Datang!</h2>
        <p>Masuk ke akun SEKOLAHKU kamu.</p>

        @if ($errors->any())
            <div class="alert error">{{ $errors->first() }}</div>
        @endif

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>

            <label>Password</label>
            <div class="password-box">
                <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                <button type="button" onclick="togglePassword()">Lihat</button>
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Ingat saya
            </label>

            <button type="submit" class="btn-auth">Masuk</button>
        </form>

        <p class="auth-link">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </p>

        <a href="/" class="back-home">Kembali ke Beranda</a>
    </div>
</div>

<script src="{{ asset('js/login.js') }}"></script>
</body>
</html>
