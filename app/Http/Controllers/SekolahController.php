<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;

class SekolahController extends Controller
{
    public function index()
    {
        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();

        return view('sekolah.index', compact('sekolahs'));
    }

    public function show($id)
    {
        $sekolah = Sekolah::findOrFail($id);

        return view('sekolah.detail', compact('sekolah'));
    }
}
