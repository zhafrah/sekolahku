<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran - SekolahKu</title>
    <link rel="stylesheet" href="{{ asset('css/pendaftaran.css') }}">
</head>
<body>

<header class="navbar">
    <a href="{{ route('beranda') }}" class="logo">SekolahKu</a>
    <a href="{{ route('sekolah.index') }}" class="nav-link">Daftar Sekolah</a>
</header>

<main class="container">
    <section class="form-heading">
        <span class="eyebrow">PENERIMAAN PESERTA DIDIK BARU</span>
        <h1>Formulir Pendaftaran</h1>
        <p>Lengkapi informasi berikut dengan benar untuk mendaftarkan diri ke sekolah pilihanmu.</p>
    </section>

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Periksa kembali formulirmu.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pendaftaran.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="formPendaftaran">
        @csrf

        <section class="form-card">
            <div class="section-heading">
                <span>01</span>
                <div>
                    <h2>Sekolah Tujuan</h2>
                    <p>Pilih sekolah tempat kamu ingin mendaftar.</p>
                </div>
            </div>

            <div class="form-group">
                <label for="sekolah_id">Nama Sekolah <b>*</b></label>
                <select name="sekolah_id" id="sekolah_id" required>
                    <option value="">-- Pilih Sekolah --</option>
                    @foreach ($sekolahs as $sekolah)
                        <option value="{{ $sekolah->id }}"
                            data-jenjang="{{ $sekolah->jenjang }}"
                            data-jurusan="{{ $sekolah->jurusan }}"
                            @selected(old('sekolah_id', $sekolahTerpilih) == $sekolah->id)>
                            {{ $sekolah->nama_sekolah }}
                            ({{ $sekolah->jenjang }} - {{ $sekolah->status }})
                        </option>
                    @endforeach
                </select>
                <small id="infoSekolah">Pilih sekolah untuk melihat informasi jenjangnya.</small>
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan yang diminati</label>
                <input type="text" name="jurusan" id="jurusan"
                    value="{{ old('jurusan') }}"
                    placeholder="Contoh: RPL, TKJ, IPA, IPS">
                <small>Isi sesuai jurusan yang tersedia di sekolah tujuan.</small>
            </div>
        </section>

        <section class="form-card">
            <div class="section-heading">
                <span>02</span>
                <div>
                    <h2>Data Calon Siswa</h2>
                    <p>Masukkan identitas diri sesuai dokumen resmi.</p>
                </div>
            </div>

            <div class="form-group">
                <label>Nama Lengkap <b>*</b></label>
                <input type="text" name="nama_lengkap"
                    value="{{ old('nama_lengkap') }}"
                    placeholder="Nama lengkap calon siswa" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>NISN <b>*</b></label>
                    <input type="text" name="nisn"
                        value="{{ old('nisn') }}"
                        maxlength="20" placeholder="Nomor NISN" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Lahir <b>*</b></label>
                    <input type="date" name="tanggal_lahir"
                        value="{{ old('tanggal_lahir') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin <b>*</b></label>
                <select name="jenis_kelamin" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" @selected(old('jenis_kelamin') == 'Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected(old('jenis_kelamin') == 'Perempuan')>Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Alamat Lengkap <b>*</b></label>
                <textarea name="alamat" rows="3"
                    placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
            </div>

            <div class="form-group">
                <label>Asal Sekolah <b>*</b></label>
                <input type="text" name="asal_sekolah"
                    value="{{ old('asal_sekolah') }}"
                    placeholder="Nama SMP/MTs asal" required>
            </div>
        </section>

        <section class="form-card">
            <div class="section-heading">
                <span>03</span>
                <div>
                    <h2>Data Orang Tua / Wali</h2>
                    <p>Informasi kontak orang tua atau wali calon siswa.</p>
                </div>
            </div>

            <div class="form-group">
                <label>Nama Orang Tua / Wali <b>*</b></label>
                <input type="text" name="nama_orang_tua"
                    value="{{ old('nama_orang_tua') }}"
                    placeholder="Nama orang tua atau wali" required>
            </div>

            <div class="form-group">
                <label>Nomor WhatsApp <b>*</b></label>
                <input type="tel" name="no_whatsapp"
                    value="{{ old('no_whatsapp') }}"
                    placeholder="Contoh: 081234567890" required>
            </div>
        </section>

        <section class="form-card">
            <div class="section-heading">
                <span>04</span>
                <div>
                    <h2>Dokumen Persyaratan</h2>
                    <p>Format JPG, PNG, atau PDF. Ukuran maksimal 2 MB per file.</p>
                </div>
            </div>

            <div class="form-group">
                <label>Kartu Keluarga (KK) <b>*</b></label>
                <input type="file" name="file_kk" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>

            <div class="form-group">
                <label>Ijazah / Surat Keterangan Lulus <b>*</b></label>
                <input type="file" name="file_ijazah" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>

            <div class="form-group">
                <label>Pas Foto <b>*</b></label>
                <input type="file" name="file_foto" accept=".jpg,.jpeg,.png" required>
            </div>
        </section>

        <div class="form-footer">
            <p>Pastikan seluruh data sudah benar sebelum mengirim formulir.</p>
            <button type="submit" id="submitButton">Kirim Pendaftaran</button>
        </div>
    </form>
</main>

<script src="{{ asset('js/pendaftaran.js') }}"></script>
</body>
</html>
