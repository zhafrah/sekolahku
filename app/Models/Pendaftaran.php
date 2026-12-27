<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftaran extends Model
{
    protected $table = 'pendaftarans';

    protected $fillable = [
        'sekolah_id',
        'nama_lengkap',
        'nisn',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'asal_sekolah',
        'nama_orang_tua',
        'no_whatsapp',
        'jurusan',
        'file_kk',
        'file_ijazah',
        'file_foto',
        'status',
        'catatan_admin',
    ];

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }
}
