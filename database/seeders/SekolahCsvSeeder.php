<?php

namespace Database\Seeders;

use App\Models\Sekolah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SekolahCsvSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('data/data-sekolah.csv');

        if (!file_exists($file)) {
            $this->command->error('File data-sekolah.csv tidak ditemukan!');
            return;
        }

        $handle = fopen($file, 'r');

        if (!$handle) {
            $this->command->error('File CSV gagal dibuka!');
            return;
        }

        $jumlah = 0;

        while (($data = fgetcsv($handle, 0, ',', '"')) !== false) {

            if (count($data) < 7) {
                continue;
            }

            $tahun = trim($data[0]);
            $nama = trim($data[1]);
            $alamat = trim($data[2]);
            $kecamatan = trim($data[3]);
            $kabupaten = trim($data[4]);
            $jenjang = strtoupper(trim($data[5]));
            $status = ucfirst(strtolower(trim($data[6])));

            if (
                $nama === '' ||
                !in_array($jenjang, ['SMA', 'SMK']) ||
                !in_array($status, ['Negeri', 'Swasta'])
            ) {
                continue;
            }

            $slugDasar = Str::slug($nama);
            $slug = $slugDasar;
            $nomor = 1;

            while (
                Sekolah::where('slug', $slug)->exists()
            ) {
                $slug = $slugDasar . '-' . $nomor;
                $nomor++;
            }

            Sekolah::create([
                'nama_sekolah' => $nama,
                'slug' => $slug,
                'jenjang' => $jenjang,
                'status' => $status,
                'alamat' => $alamat,
                'kecamatan' => $kecamatan,
                'kabupaten_kota' => $kabupaten,
                'latitude' => null,
                'longitude' => null,
                'akreditasi' => null,
                'foto' => null,
                'profil' => 'Data tahun ' . $tahun,
                'fasilitas' => null,
                'jurusan' => null,
                'nilai_minimum' => null,
                'kegiatan' => null,
            ]);

            $jumlah++;
        }

        fclose($handle);

        $this->command->info(
            "Berhasil mengimpor {$jumlah} data sekolah."
        );
    }
}
