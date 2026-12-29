<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Sekolah - SekolahKu</title>

    <link rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <link rel="stylesheet" href="{{ asset('css/peta.css') }}">
</head>
<body>

<header class="navbar">
    <a href="{{ route('beranda') }}" class="logo">SekolahKu</a>

    <nav>
        <a href="{{ route('beranda') }}">Beranda</a>
        <a href="{{ route('sekolah.index') }}">Daftar Sekolah</a>
        <a href="{{ route('peta.index') }}" class="active">Peta Sekolah</a>
    </nav>
</header>

<main class="container">

    <section class="hero">
        <h1>Temukan Sekolah Impianmu</h1>
        <p>Cari dan lihat lokasi SMA atau SMK di wilayah Jawa Tengah.</p>
    </section>

    <section class="panel">
        <h2>Filter Sekolah</h2>

        <form action="{{ route('peta.index') }}" method="GET" class="filter-form">

            <div class="form-group">
                <label>Nama Sekolah</label>
                <input type="text" name="cari"
                    placeholder="Cari nama sekolah..."
                    value="{{ request('cari') }}">
            </div>

            <div class="form-group">
                <label>Jenjang</label>
                <select name="jenjang">
                    <option value="">Semua Jenjang</option>
                    <option value="SMA" {{ request('jenjang') == 'SMA' ? 'selected' : '' }}>SMA</option>
                    <option value="SMK" {{ request('jenjang') == 'SMK' ? 'selected' : '' }}>SMK</option>
                </select>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="">Negeri dan Swasta</option>
                    <option value="Negeri" {{ request('status') == 'Negeri' ? 'selected' : '' }}>Negeri</option>
                    <option value="Swasta" {{ request('status') == 'Swasta' ? 'selected' : '' }}>Swasta</option>
                </select>
            </div>

            <div class="form-group">
                <label>Kabupaten/Kota</label>
                <select name="kabupaten">
                    <option value="">Semua Wilayah</option>
                    @foreach ($daftarKabupaten as $kabupaten)
                        <option value="{{ $kabupaten }}"
                            {{ request('kabupaten') == $kabupaten ? 'selected' : '' }}>
                            {{ $kabupaten }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Kecamatan</label>
                <select name="kecamatan">
                    <option value="">Semua Kecamatan</option>
                    @foreach ($daftarKecamatan as $kecamatan)
                        <option value="{{ $kecamatan }}"
                            {{ request('kecamatan') == $kecamatan ? 'selected' : '' }}>
                            {{ $kecamatan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Cari Sekolah</button>
                <a href="{{ route('peta.index') }}" class="btn-reset">Reset</a>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Peta Persebaran Sekolah</h2>

        <div class="legend">
            <span>🔵 SMA</span>
            <span>🟠 SMK</span>
        </div>

        <p class="count">{{ $sekolahs->count() }} sekolah ditemukan</p>

        <div id="map"></div>

        <p class="map-note">
            Penanda peta hanya muncul jika sekolah memiliki koordinat.
        </p>
    </section>

    <section class="panel">
        <h2>Daftar Hasil Pencarian</h2>

        @forelse ($sekolahs as $sekolah)
            <article class="school-card">
                <span class="school-type">{{ $sekolah->jenjang }}</span>

                <h3>{{ $sekolah->nama_sekolah }}</h3>

                <p>{{ $sekolah->status }}</p>
                <p>{{ $sekolah->kecamatan }}, {{ $sekolah->kabupaten_kota }}</p>
                <p>{{ $sekolah->alamat }}</p>

                <a href="{{ route('sekolah.detail', $sekolah->id) }}">
                    Lihat Detail
                </a>
            </article>
        @empty
            <p class="empty">
                Belum ada sekolah yang sesuai dengan pencarian.
            </p>
        @endforelse
    </section>

    <section class="panel">
        <h2>Rekomendasi Sekolah SMK</h2>
        <p>Masukkan jurusan dan nilai untuk mencari sekolah yang sesuai.</p>

        <form action="{{ route('peta.index') }}" method="GET" class="recommend-form">

            <div class="form-group">
                <label>Jurusan yang diminati</label>
                <input type="text" name="minat"
                    placeholder="Contoh: RPL"
                    value="{{ request('minat') }}" required>
            </div>

            <div class="form-group">
                <label>Nilai kamu</label>
                <input type="number" name="nilai"
                    min="0" max="100" step="0.01"
                    placeholder="Contoh: 85"
                    value="{{ request('nilai') }}" required>
            </div>

            <button type="submit" class="btn-primary">
                Cari Rekomendasi
            </button>
        </form>

        @if (request()->filled('minat') && request()->filled('nilai'))
            <h3>Hasil Rekomendasi: {{ request('minat') }}</h3>

            <div class="recommend-columns">
                <div>
                    <h4>Sekolah Negeri</h4>

                    @forelse ($rekomendasiNegeri as $sekolah)
                        <article class="recommend-card">
                            <h5>{{ $sekolah->nama_sekolah }}</h5>
                            <p>{{ $sekolah->kecamatan }}, {{ $sekolah->kabupaten_kota }}</p>
                            <p>
                                Nilai minimum:
                                {{ $sekolah->nilai_minimum ?? 'Belum ada data' }}
                            </p>
                            <a href="{{ route('sekolah.detail', $sekolah->id) }}">
                                Lihat Detail
                            </a>
                        </article>
                    @empty
                        <p>Belum ada rekomendasi sekolah Negeri.</p>
                    @endforelse
                </div>

                <div>
                    <h4>Sekolah Swasta</h4>

                    @forelse ($rekomendasiSwasta as $sekolah)
                        <article class="recommend-card">
                            <h5>{{ $sekolah->nama_sekolah }}</h5>
                            <p>{{ $sekolah->kecamatan }}, {{ $sekolah->kabupaten_kota }}</p>
                            <p>
                                Nilai minimum:
                                {{ $sekolah->nilai_minimum ?? 'Belum ada data' }}
                            </p>
                            <a href="{{ route('sekolah.detail', $sekolah->id) }}">
                                Lihat Detail
                            </a>
                        </article>
                    @empty
                        <p>Belum ada rekomendasi sekolah Swasta.</p>
                    @endforelse
                </div>
            </div>
        @endif
    </section>

</main>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    window.dataSekolah = @json($dataPeta);
</script>

<script src="{{ asset('js/peta.js') }}"></script>

</body>
</html>
