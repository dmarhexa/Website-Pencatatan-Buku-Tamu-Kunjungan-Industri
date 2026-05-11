<?php

namespace Database\Seeders;

use App\Models\Pengunjung;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Generate 12 data otomatis menggunakan Factory
        Pengunjung::factory(12)->create();

        // Data manual tambahan untuk contoh spesifik
        Pengunjung::create([
            'nama_pengunjung'   => 'Budi Santoso',
            'instansi_asal'     => 'SMK Negeri 1 Ungaran',
            'tanggal_kunjungan' => now()->format('Y-m-d'),
            'no_kontak'         => '081234567890',
            'jumlah_rombongan'  => 35,
            'tujuan_kunjungan'  => 'Kunjungan industri siswa kelas XII program keahlian TKJ',
            'status'            => 'hadir',
        ]);
    }
}