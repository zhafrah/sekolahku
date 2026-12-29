<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $table = 'sekolahs';

    protected $fillable = [
        'nama_sekolah',
        'slug',
        'jenjang',
        'status',
        'alamat',
        'kecamatan',
        'kabupaten_kota',
        'latitude',
        'longitude',
        'akreditasi',
        'foto',
        'profil',
        'fasilitas',
        'jurusan',
        'nilai_minimum',
        'kegiatan',
    ];
}