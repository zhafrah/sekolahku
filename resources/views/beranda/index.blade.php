<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Direktori SMA dan SMK</title>
    <meta name="description" content="Temukan, bandingkan, dan pilih SMA atau SMK sesuai kebutuhan dan rencana masa depanmu.">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="container">

            <a href="{{ url('/') }}" class="logo-SekolahKu">
                <span>SekolahKu</span>
            </a>

            <nav class="nav-menu" id="navMenu">
                <a href="{{ url('/') }}" class="nav-link active">Beranda</a>
                <a href="{{ url('/perbandingan') }}" class="nav-link">Perbandingan</a>
                <a href="{{ url('/peta') }}" class="nav-link">Peta & Rekomendasi</a>
                <a href="{{ url('/tentang') }}" class="nav-link">Tentang Kami</a>
            </nav>

            <div class="nav-actions">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-login">Logout</button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="btn-login">Masuk</a>
                    <a href="{{ url('/register') }}" class="btn-primary">Daftar</a>
                @endauth
            </div>

            <button
                type="button"
                class="menu-toggle"
                id="menuToggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="navMenu"
            >
                ☰
            </button>

        </div>
    </header>

    <main>

        <!-- HERO SECTION -->
        <section class="hero">
            <div class="container">

                <div class="hero-content">

                    <div class="hero-badge">
                        <span class="badge-dot"></span>
                        DIREKTORI SMA DAN SMK
                    </div>

                    <h1>
                        <span>Temukan Sekolah Terbaik
                        untuk Masa Depan.</span>
                    </h1>

                    <p class="hero-description">
                        Jelajahi, bandingkan, dan temukan SMA atau SMK
                        yang sesuai dengan minat, kebutuhan, dan impian
                        masa depanmu.
                    </p>

                    <div class="pilih-jenjang">

                        <label class="jenjang-card">
                            <input type="radio" name="jenjang" value="SMA">
                            <div class="jenjang-content">
                                <h3>SMA</h3>
                                <p>Sekolah Menengah Atas</p>
                                <span>Jelajahi SMA</span>
                            </div>
                        </label>

                        <label class="jenjang-card">
                            <input type="radio" name="jenjang" value="SMK">
                            <div class="jenjang-content">
                                <h3>SMK</h3>
                                <p>Sekolah Menengah Kejuruan</p>
                                <span>Jelajahi SMK</span>
                            </div>
                        </label>

                    </div>

                    <div class="hero-note">
                        <span>✓</span> Informasi sekolah lebih terarah
                        <span>✓</span> Pilihan sesuai kebutuhan
                    </div>

                </div>

                <!-- ILUSTRASI SEKOLAH -->
                <div class="hero-visual">

                    <div class="visual-glow"></div>

                    <div class="visual-card">

                        <div class="school-illustration">
                            <div class="school-roof"></div>

                            <div class="school-building">
                                <div class="school-sign">SEKOLAHKU</div>

                                <div class="school-windows">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>

                                <div class="school-door"></div>
                            </div>

                            <div class="school-ground"></div>
                        </div>

                        <div class="visual-card-footer">
                            <div>
                                <strong>Mulai Jelajahi</strong>
                                <p>Temukan pilihan sekolahmu</p>
                            </div>

                            <span class="arrow-circle">↗</span>
                        </div>

                    </div>

                    <div class="floating-card card-top">
                        <span class="floating-icon">⌕</span>
                        <div>
                            <strong>Pencarian Mudah</strong>
                            <small>Temukan sekolah pilihan</small>
                        </div>
                    </div>

                    <div class="floating-card card-bottom">
                        <span class="floating-icon blue-icon">✓</span>
                        <div>
                            <strong>Pilihan Terarah</strong>
                            <small>Bandingkan sekolah</small>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- JENJANG SEKOLAH -->
        <section class="statistics" id="jenjang-sekolah">
            <div class="container">

                <div class="section-heading">
                    <span class="eyebrow">JENJANG PENDIDIKAN</span>
                    <h2>Kenali Pilihan Sekolahmu</h2>
                    <p>
                        Temukan informasi SMA dan SMK dalam satu
                        platform yang mudah digunakan.
                    </p>
                </div>

                <div class="stats-grid">

                    <div class="stat-card">
                        <div class="stat-icon">🏫</div>
                        <div>
                            <h3>SMA</h3>
                            <p>Sekolah Menengah Atas</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">🛠️</div>
                        <div>
                            <h3>SMK</h3>
                            <p>Sekolah Menengah Kejuruan</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">🔎</div>
                        <div>
                            <h3>Informasi</h3>
                            <p>Kenali profil sekolah</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">⭐</div>
                        <div>
                            <h3>Perbandingan</h3>
                            <p>Pertimbangkan pilihanmu</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- FITUR UNGGULAN -->
        <section class="features" id="fitur">
            <div class="container">

                <div class="section-heading">
                    <span class="eyebrow">FITUR UNGGULAN</span>
                    <h2>Memilih Sekolah Jadi Lebih Mudah</h2>
                    <p>
                        Bantu siswa dan orang tua mengenali pilihan
                        pendidikan menengah sebelum menentukan sekolah.
                    </p>
                </div>

                <div class="features-grid">

                    <article class="feature-card">
                        <div class="feature-icon">⌕</div>
                        <h3>Direktori SMA dan SMK</h3>
                        <p>
                            Cari sekolah berdasarkan nama, lokasi,
                            dan jenis sekolah.
                        </p>
                        <a href="{{ url('/peta') }}">Jelajahi sekolah</a>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon">⇄</div>
                        <h3>Perbandingan Sekolah</h3>
                        <p>
                            Bandingkan informasi fasilitas,
                            akreditasi, prestasi, dan program sekolah
                            berdasarkan data yang tersedia.
                        </p>
                        <a href="{{ url('/perbandingan') }}">Bandingkan sekolah</a>
                    </article>

                    <article class="feature-card">
                        <div class="feature-icon">✧</div>
                        <h3>Rekomendasi Sekolah</h3>
                        <p>
                            Temukan pilihan SMA atau SMK berdasarkan
                            lokasi, minat, dan kebutuhanmu.
                        </p>
                        <a href="{{ url('/peta') }}">Lihat rekomendasi</a>
                    </article>

                </div>
            </div>
        </section>

        <!-- AJAKAN -->
        <section class="cta-section">
            <div class="container">

                <div class="cta-content">
                    <div>
                        <span class="eyebrow">LANGKAH AWAL MASA DEPAN</span>

                        <h2>
                            Sekolah yang Tepat,
                            Awal Masa Depan Hebat.
                        </h2>

                        <p>
                            Mulai perjalananmu menemukan SMA atau SMK
                            yang sesuai dengan harapan dan kebutuhanmu.
                        </p>

                        <a class="btn-primary" href="{{ url('/peta') }}">
                            Jelajahi Sekolah
                        </a>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">

            <div class="footer-main">

                <div>
                    <a href="{{ url('/') }}" class="logo-SekolahKu">
                        <span>SekolahKu</span>
                    </a>

                    <p class="footer-description">
                        Platform direktori, transparansi kualitas,
                        dan rekomendasi SMA serta SMK untuk membantu
                        siswa menemukan pilihan pendidikan.
                    </p>
                </div>

                <div>
                    <h4>Navigasi</h4>
                    <div class="footer-links">
                        <a href="{{ url('/') }}">Beranda</a>
                        <a href="{{ url('/perbandingan') }}">Perbandingan</a>
                        <a href="{{ url('/peta') }}">Rekomendasi</a>
                    </div>
                </div>

                <div>
                    <h4>Informasi</h4>
                    <div class="footer-links">
                        <a href="{{ url('/tentang') }}">Tentang Kami</a>
                        <a href="mailto:info@sekolahku.id">Hubungi Kami</a>
                    </div>
                </div>

            </div>

            <div class="footer-bottom">
                <p>
                    © <span id="currentYear">{{ date('Y') }}</span> SEKOLAHKU.
                    Semua hak dilindungi.
                </p>

                <p>
                    Temukan pilihanmu, persiapkan masa depanmu.
                </p>
            </div>

        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}" defer></script>

</body>
</html>