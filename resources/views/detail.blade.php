
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $sekolah->nama_sekolah }} | SekolahKu</title>

    <link rel="stylesheet" href="{{ asset('css/detail-sekolah.css') }}">
</head>
<body>

<header class="navbar">
    <a href="{{ route('beranda') }}" class="logo">SekolahKu</a>

    <nav>
        <a href="{{ route('beranda') }}" class="nav-link">Beranda</a>
        <a href="{{ route('sekolah.index') }}" class="nav-link">Daftar Sekolah</a>
    </nav>
</header>

<main class="container">

    <a href="{{ route('sekolah.index') }}" class="back-link">
        ← Kembali ke Daftar Sekolah
    </a>

    <section class="hero-school">

        <img
            src="{{ $sekolah->foto ? asset('storage/'.$sekolah->foto) : asset('images/sekolah-default.jpg') }}"
            alt="Foto {{ $sekolah->nama_sekolah }}"
            class="hero-image"
        >

        <div class="hero-info">

            <span class="school-level">
                {{ $sekolah->jenjang }} • {{ $sekolah->status }}
            </span>

            <h1>{{ $sekolah->nama_sekolah }}</h1>

            <p class="location">
                📍 {{ $sekolah->alamat }},
                {{ $sekolah->kecamatan }},
                {{ $sekolah->kabupaten_kota }}
            </p>

            <div class="accreditation-box">
                <span>Akreditasi</span>
                <strong>{{ $sekolah->akreditasi ?? 'Belum tersedia' }}</strong>
            </div>

            <a href="{{ route('pendaftaran.create', [
                'sekolah' => $sekolah->nama_sekolah,
                'alamat' => $sekolah->alamat,
                'jenjang' => $sekolah->jenjang
            ]) }}" class="btn-register">
                Daftar Sekarang
            </a>

        </div>

    </section>

    <section class="detail-section">

        <h2>Profil Sekolah</h2>

        <p>
            {{ $sekolah->profil ?? 'Informasi profil sekolah belum tersedia.' }}
        </p>

    </section>

    <section class="detail-section">

        <h2>Fasilitas Sekolah</h2>

        @if($sekolah->fasilitas)
            <ul class="info-list">
                @foreach(explode("\n", $sekolah->fasilitas) as $fasilitas)
                    @if(trim($fasilitas) !== '')
                        <li>{{ trim($fasilitas) }}</li>
                    @endif
                @endforeach
            </ul>
        @else
            <p>Informasi fasilitas belum tersedia.</p>
        @endif

    </section>

    <section class="detail-section">

        <h2>Jurusan / Program Keahlian</h2>

        @if($sekolah->jurusan)
            <ul class="info-list">
                @foreach(explode("\n", $sekolah->jurusan) as $jurusan)
                    @if(trim($jurusan) !== '')
                        <li>{{ trim($jurusan) }}</li>
                    @endif
                @endforeach
            </ul>
        @else
            <p>Informasi jurusan belum tersedia.</p>
        @endif

    </section>

    <section class="detail-section">

        <h2>Kegiatan Sekolah</h2>

        @if($sekolah->kegiatan)
            <ul class="info-list">
                @foreach(explode("\n", $sekolah->kegiatan) as $kegiatan)
                    @if(trim($kegiatan) !== '')
                        <li>{{ trim($kegiatan) }}</li>
                    @endif
                @endforeach
            </ul>
        @else
            <p>Informasi kegiatan sekolah belum tersedia.</p>
        @endif

    </section>

    <section class="detail-section">

        <h2>Lokasi Sekolah</h2>

        <p>
            {{ $sekolah->alamat }},
            {{ $sekolah->kecamatan }},
            {{ $sekolah->kabupaten_kota }}
        </p>

        @if($sekolah->latitude && $sekolah->longitude)
            <a
                href="https://www.google.com/maps?q={{ $sekolah->latitude }},{{ $sekolah->longitude }}"
                target="_blank"
                rel="noopener noreferrer"
                class="map-link">
                Lihat Lokasi di Google Maps
            </a>
        @endif

    </section>

    <section class="register-banner">
        <h2>Tertarik dengan sekolah ini?</h2>
        <p>Mulai langkah menuju masa depanmu dengan mendaftar sekarang.</p>

        <a href="{{ route('pendaftaran.create', [
            'sekolah' => $sekolah->nama_sekolah,
            'alamat' => $sekolah->alamat,
            'jenjang' => $sekolah->jenjang
        ]) }}" class="btn-register">
            Daftar Sekarang
        </a>
    </section>

</main>

<footer class="footer">
    <p>© {{ date('Y') }} SekolahKu. Temukan Sekolah Terbaik untuk Masa Depanmu.</p>
</footer>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $sekolah->nama_sekolah }} | SekolahKu</title>

    <link rel="stylesheet" href="{{ asset('css/detail-sekolah.css') }}">
</head>
<body>

<header class="navbar">
    <a href="{{ route('beranda') }}" class="logo">SekolahKu</a>

    <nav>
        <a href="{{ route('beranda') }}" class="nav-link">Beranda</a>
        <a href="{{ route('sekolah.index') }}" class="nav-link">Daftar Sekolah</a>
    </nav>
</header>

<main class="container">

    <a href="{{ route('sekolah.index') }}" class="back-link">
        ← Kembali ke Daftar Sekolah
    </a>

    <section class="hero-school">

        <img
            src="{{ $sekolah->foto ? asset('storage/'.$sekolah->foto) : asset('images/sekolah-default.jpg') }}"
            alt="Foto {{ $sekolah->nama_sekolah }}"
            class="hero-image"
        >

        <div class="hero-info">

            <span class="school-level">
                {{ $sekolah->jenjang }} • {{ $sekolah->status }}
            </span>

            <h1>{{ $sekolah->nama_sekolah }}</h1>

            <p class="location">
                📍 {{ $sekolah->alamat }},
                {{ $sekolah->kecamatan }},
                {{ $sekolah->kabupaten_kota }}
            </p>

            <div class="accreditation-box">
                <span>Akreditasi</span>
                <strong>{{ $sekolah->akreditasi ?? 'Belum tersedia' }}</strong>
            </div>

            <a href="{{ route('pendaftaran.create', [
                'sekolah' => $sekolah->nama_sekolah,
                'alamat' => $sekolah->alamat,
                'jenjang' => $sekolah->jenjang
            ]) }}" class="btn-register">
                Daftar Sekarang
            </a>

        </div>

    </section>

    <section class="detail-section">

        <h2>Profil Sekolah</h2>

        <p>
            {{ $sekolah->profil ?? 'Informasi profil sekolah belum tersedia.' }}
        </p>

    </section>

    <section class="detail-section">

        <h2>Fasilitas Sekolah</h2>

        @if($sekolah->fasilitas)
            <ul class="info-list">
                @foreach(explode("\n", $sekolah->fasilitas) as $fasilitas)
                    @if(trim($fasilitas) !== '')
                        <li>{{ trim($fasilitas) }}</li>
                    @endif
                @endforeach
            </ul>
        @else
            <p>Informasi fasilitas belum tersedia.</p>
        @endif

    </section>

    <section class="detail-section">

        <h2>Jurusan / Program Keahlian</h2>

        @if($sekolah->jurusan)
            <ul class="info-list">
                @foreach(explode("\n", $sekolah->jurusan) as $jurusan)
                    @if(trim($jurusan) !== '')
                        <li>{{ trim($jurusan) }}</li>
                    @endif
                @endforeach
            </ul>
        @else
            <p>Informasi jurusan belum tersedia.</p>
        @endif

    </section>

    <section class="detail-section">

        <h2>Kegiatan Sekolah</h2>

        @if($sekolah->kegiatan)
            <ul class="info-list">
                @foreach(explode("\n", $sekolah->kegiatan) as $kegiatan)
                    @if(trim($kegiatan) !== '')
                        <li>{{ trim($kegiatan) }}</li>
                    @endif
                @endforeach
            </ul>
        @else
            <p>Informasi kegiatan sekolah belum tersedia.</p>
        @endif

    </section>

    <section class="detail-section">

        <h2>Lokasi Sekolah</h2>

        <p>
            {{ $sekolah->alamat }},
            {{ $sekolah->kecamatan }},
            {{ $sekolah->kabupaten_kota }}
        </p>

        @if($sekolah->latitude && $sekolah->longitude)
            <a
                href="https://www.google.com/maps?q={{ $sekolah->latitude }},{{ $sekolah->longitude }}"
                target="_blank"
                rel="noopener noreferrer"
                class="map-link">
                Lihat Lokasi di Google Maps
            </a>
        @endif

    </section>

    <section class="register-banner">
        <h2>Tertarik dengan sekolah ini?</h2>
        <p>Mulai langkah menuju masa depanmu dengan mendaftar sekarang.</p>

        <a href="{{ route('pendaftaran.create', [
            'sekolah' => $sekolah->nama_sekolah,
            'alamat' => $sekolah->alamat,
            'jenjang' => $sekolah->jenjang
        ]) }}" class="btn-register">
            Daftar Sekarang
        </a>
    </section>

</main>

<footer class="footer">
    <p>© {{ date('Y') }} SekolahKu. Temukan Sekolah Terbaik untuk Masa Depanmu.</p>
</footer>

</body>
</html>