<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil - SekolahKu</title>
    <link rel="stylesheet" href="{{ asset('css/pendaftaran.css') }}">
</head>
<body>
    <main class="success-container">
        <div class="success-icon">✓</div>
        <h1>Pendaftaran Berhasil!</h1>
        <p>Terima kasih telah mengisi formulir pendaftaran SekolahKu.</p>
        <p>Data pendaftaranmu sudah tersimpan dan sedang menunggu verifikasi admin.</p>
        <a href="{{ route('beranda') }}" class="success-button">Kembali ke Beranda</a>
    </main>
</body>
</html>
