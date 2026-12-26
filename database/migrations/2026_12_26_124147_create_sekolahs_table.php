<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sekolahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah');
            $table->string('slug')->unique();
            $table->enum('jenjang', ['SMA', 'SMK']);
            $table->enum('status', ['Negeri', 'Swasta']);
            $table->string('alamat');
            $table->string('kecamatan');
            $table->string('kabupaten_kota');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('akreditasi')->nullable();
            $table->string('foto')->nullable();
            $table->text('profil')->nullable();
            $table->text('fasilitas')->nullable();
            $table->text('jurusan')->nullable();
            $table->text('kegiatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sekolahs');
    }
};