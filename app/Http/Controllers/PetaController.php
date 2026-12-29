<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use Illuminate\Http\Request;

class PetaController extends Controller
{
    public function index(Request $request)
    {
        // Pilihan wilayah untuk filter
        $daftarKabupaten = Sekolah::select('kabupaten_kota')
            ->distinct()
            ->orderBy('kabupaten_kota')
            ->pluck('kabupaten_kota');

        $daftarKecamatan = Sekolah::select('kecamatan')
            ->distinct()
            ->orderBy('kecamatan')
            ->pluck('kecamatan');

        // Filter sekolah
        $query = Sekolah::query();

        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->jenjang);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kabupaten')) {
            $query->where('kabupaten_kota', $request->kabupaten);
        }

        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        if ($request->filled('cari')) {
    $kataKunci = preg_split('/\s+/', trim($request->cari));

    $query->where(function ($q) use ($kataKunci) {
        foreach ($kataKunci as $kata) {
            $q->where(function ($subQuery) use ($kata) {
                $subQuery->where('nama_sekolah', 'like', '%' . $kata . '%')
                    ->orWhere('alamat', 'like', '%' . $kata . '%')
                    ->orWhere('kecamatan', 'like', '%' . $kata . '%')
                    ->orWhere('kabupaten_kota', 'like', '%' . $kata . '%');
            });
        }
    });
}

        $sekolahs = $query->orderBy('nama_sekolah')->get();

        // Hanya sekolah berkoordinat yang menjadi marker peta
        $dataPeta = $sekolahs->filter(function ($sekolah) {
            return $sekolah->latitude !== null
                && $sekolah->longitude !== null;
        })->values();

        // Persiapan rekomendasi
        $rekomendasiNegeri = collect();
        $rekomendasiSwasta = collect();

        if ($request->filled('minat') && $request->filled('nilai')) {
            $minat = $request->minat;
            $nilai = (float) $request->nilai;

            $hasilRekomendasi = Sekolah::query()
                ->where('jenjang', 'SMK')
                ->whereNotNull('jurusan')
                ->where('jurusan', 'like', '%' . $minat . '%')
                ->where(function ($q) use ($nilai) {
                    $q->whereNull('nilai_minimum')
                      ->orWhere('nilai_minimum', '<=', $nilai);
                })
                ->orderBy('nama_sekolah')
                ->get();

            $rekomendasiNegeri = $hasilRekomendasi
                ->where('status', 'Negeri')
                ->values();

            $rekomendasiSwasta = $hasilRekomendasi
                ->where('status', 'Swasta')
                ->values();
        }

        return view('peta.index', compact(
            'sekolahs',
            'dataPeta',
            'daftarKabupaten',
            'daftarKecamatan',
            'rekomendasiNegeri',
            'rekomendasiSwasta'
        ));
    }
}
