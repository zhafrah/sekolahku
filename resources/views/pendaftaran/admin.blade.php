<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar - SekolahKu</title>
    <link rel="stylesheet" href="{{ asset('css/pendaftaran.css') }}">
</head>
<body>
<header class="navbar">
    <a href="{{ route('beranda') }}" class="logo">SekolahKu</a>
    <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard Admin</a>
</header>

<main class="container">
    <section class="form-heading">
        <span class="eyebrow">PANEL ADMIN</span>
        <h1>Data Pendaftar Sekolah</h1>
        <p>Periksa data calon siswa dan perbarui status pendaftaran.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NISN</th>
                    <th>Sekolah Tujuan</th>
                    <th>Jurusan</th>
                    <th>Dokumen</th>
                    <th>Status</th>
                    <th>Perbarui</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendaftarans as $pendaftaran)
                    <tr>
                        <td>{{ $pendaftaran->nama_lengkap }}</td>
                        <td>{{ $pendaftaran->nisn }}</td>
                        <td>{{ $pendaftaran->sekolah->nama_sekolah ?? '-' }}</td>
                        <td>{{ $pendaftaran->jurusan ?? '-' }}</td>
                        <td>
                            @if ($pendaftaran->file_kk)
                                <a href="{{ asset('storage/'.$pendaftaran->file_kk) }}" target="_blank">KK</a>
                            @endif
                            @if ($pendaftaran->file_ijazah)
                                <a href="{{ asset('storage/'.$pendaftaran->file_ijazah) }}" target="_blank">Ijazah</a>
                            @endif
                            @if ($pendaftaran->file_foto)
                                <a href="{{ asset('storage/'.$pendaftaran->file_foto) }}" target="_blank">Foto</a>
                            @endif
                        </td>
                        <td>{{ $pendaftaran->status }}</td>
                        <td>
                            <form action="{{ route('pendaftaran.updateStatus', $pendaftaran->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <select name="status" required>
                                    <option value="Menunggu Verifikasi"
                                        @selected($pendaftaran->status == 'Menunggu Verifikasi')>
                                        Menunggu
                                    </option>
                                    <option value="Diterima"
                                        @selected($pendaftaran->status == 'Diterima')>
                                        Diterima
                                    </option>
                                    <option value="Ditolak"
                                        @selected($pendaftaran->status == 'Ditolak')>
                                        Ditolak
                                    </option>
                                </select>

                                <input type="text" name="catatan_admin"
                                    value="{{ $pendaftaran->catatan_admin }}"
                                    placeholder="Catatan admin">

                                <button type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada pendaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $pendaftarans->links() }}
</main>
</body>
</html>
