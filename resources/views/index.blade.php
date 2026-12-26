<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sekolah | SekolahKu</title>
    <link rel="stylesheet" href="{{ asset('css/detail-sekolah.css') }}">
</head>
<body>

<header class="navbar">
    <a href="{{ route('beranda') }}" class="logo">SekolahKu</a>
    <a href="{{ route('beranda') }}" class="nav-link">Beranda</a>
</header>

<main class="container">

    <section class="page-heading">
        <span class="label">DIREKTORI SEKOLAH</span>
        <h1>Daftar Sekolah</h1>
        <p>Temukan informasi sekolah SMA dan SMK di Jawa Tengah.</p>
    </section>

    <section class="school-grid">
        @forelse($sekolahs as $sekolah)

            <article class="school-card">

                <img
                    src="{{ $sekolah->foto ? asset('storage/'.$sekolah->foto) : asset('images/sekolah-default.jpg') }}"
                    alt="Foto {{ $sekolah->nama_sekolah }}"
                    class="school-image"
                >

                <div class="school-content">

                    <span class="school-level">
                        {{ $sekolah->jenjang }} • {{ $sekolah->status }}
                    </span>

                    <h2>{{ $sekolah->nama_sekolah }}</h2>

                    <p>{{ $sekolah->alamat }}</p>

                    <p class="accreditation">
                        Akreditasi: {{ $sekolah->akreditasi ?? 'Belum tersedia' }}
                    </p>

                    <a href="{{ route('sekolah.detail', $sekolah->id) }}"
                       class="btn-detail">
                        Lihat Detail
                    </a>

                </div>

            </article>

        @empty

            <div class="empty-data">
                <h2>Belum Ada Data Sekolah</h2>
                <p>Data sekolah akan ditampilkan setelah ditambahkan ke database.</p>
            </div>

        @endforelse
    </section>

</main>

</body>
</html>

<section class="school-grid">
        @forelse($sekolahs as $sekolah)

            <article class="school-card">

                <img
                    src="{{ $sekolah->foto ? asset('storage/'.$sekolah->foto) : asset('images/sekolah-default.jpg') }}"
                    alt="Foto {{ $sekolah->nama_sekolah }}"
                    class="school-image"
                >

                <div class="school-content">

                    <span class="school-level">
                        {{ $sekolah->jenjang }} • {{ $sekolah->status }}
                    </span>

                    <h2>{{ $sekolah->nama_sekolah }}</h2>

                    <p>{{ $sekolah->alamat }}</p>

                    <p class="accreditation">
                        Akreditasi: {{ $sekolah->akreditasi ?? 'Belum tersedia' }}
                    </p>

                    <a href="{{ route('sekolah.detail', $sekolah->id) }}"
                       class="btn-detail">
                        Lihat Detail
                    </a>

                </div>

            </article>

        @empty

            <div class="empty-data">
                <h2>Belum Ada Data Sekolah</h2>
                <p>Data sekolah akan ditampilkan setelah ditambahkan ke database.</p>
            </div>

        @endforelse
    </section>

</main>

</body>
</html>


