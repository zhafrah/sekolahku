<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sekolah_id')
                ->constrained('sekolahs')
                ->restrictOnDelete();

            $table->string('nama_lengkap');
            $table->string('nisn', 20);
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin', 20);
            $table->text('alamat');
            $table->string('asal_sekolah');

            $table->string('nama_orang_tua');
            $table->string('no_whatsapp', 20);
            $table->string('jurusan')->nullable();

            $table->string('file_kk')->nullable();
            $table->string('file_ijazah')->nullable();
            $table->string('file_foto')->nullable();

            $table->string('status')->default('Menunggu Verifikasi');
            $table->text('catatan_admin')->nullable();

            $table->timestamps();

            $table->unique('nisn');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
