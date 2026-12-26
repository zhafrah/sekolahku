<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - SEKOLAHKU</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <a href="/" class="logo">SekolahKu</a>
        <h2>Buat Akun Baru</h2>
        <p>Daftar untuk menggunakan fitur SEKOLAHKU.</p>

        @if ($errors->any())
            <div class="alert error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Minimal 8 karakter" required>

            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi password" required>

            <button type="submit" class="btn-auth">Daftar Sekarang</button>
        </form>

        <p class="auth-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </p>

        <a href="/" class="back-home">Kembali ke Beranda</a>
    </div>
</div>
</body>
</html>
