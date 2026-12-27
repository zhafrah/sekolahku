<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PendaftaranController extends Controller
{
    // Menampilkan formulir pendaftaran
    public function create()
    {
        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();

        $sekolahTerpilih = request('sekolah_id');

        return view('pendaftaran.create', compact(
            'sekolahs',
            'sekolahTerpilih'
        ));
    }

    // Menyimpan pendaftaran
    public function store(Request $request)
    {
        $data = $request->validate([
            'sekolah_id' => [
                'required',
                'exists:sekolahs,id'
            ],
            'nama_lengkap' => [
                'required',
                'string',
                'max:255'
            ],
            'nisn' => [
                'required',
                'string',
                'max:20',
                'unique:pendaftarans,nisn'
            ],
            'tanggal_lahir' => [
                'required',
                'date',
                'before:today'
            ],
            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan'])
            ],
            'alamat' => [
                'required',
                'string'
            ],
            'asal_sekolah' => [
                'required',
                'string',
                'max:255'
            ],
            'nama_orang_tua' => [
                'required',
                'string',
                'max:255'
            ],
            'no_whatsapp' => [
                'required',
                'string',
                'max:20'
            ],
            'jurusan' => [
                'nullable',
                'string',
                'max:255'
            ],
            'file_kk' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048'
            ],
            'file_ijazah' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048'
            ],
            'file_foto' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ],
        ], [
            'sekolah_id.required' => 'Silakan pilih sekolah tujuan.',
            'sekolah_id.exists' => 'Sekolah yang dipilih tidak ditemukan.',
            'nisn.unique' => 'NISN tersebut sudah pernah digunakan.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'file_kk.required' => 'Kartu Keluarga wajib diunggah.',
            'file_ijazah.required' => 'Ijazah atau SKL wajib diunggah.',
            'file_foto.required' => 'Pas foto wajib diunggah.',
            '*.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $data['file_kk'] = $request->file('file_kk')
            ->store('pendaftaran/kk', 'public');

        $data['file_ijazah'] = $request->file('file_ijazah')
            ->store('pendaftaran/ijazah', 'public');

        $data['file_foto'] = $request->file('file_foto')
            ->store('pendaftaran/foto', 'public');

        $data['status'] = 'Menunggu Verifikasi';

        Pendaftaran::create($data);

        return redirect()
            ->route('pendaftaran.sukses')
            ->with('success', 'Pendaftaran berhasil dikirim.');
    }

    // Halaman sukses
    public function sukses()
    {
        return view('pendaftaran.sukses');
    }

    // Daftar pendaftar untuk admin
    public function adminIndex()
    {
        $pendaftarans = Pendaftaran::with('sekolah')
            ->latest()
            ->paginate(10);

        return view('pendaftaran.admin', compact('pendaftarans'));
    }

    // Mengubah status pendaftaran
    public function updateStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'Menunggu Verifikasi',
                    'Diterima',
                    'Ditolak'
                ])
            ],
            'catatan_admin' => ['nullable', 'string']
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);
        $pendaftaran->update($data);

        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
