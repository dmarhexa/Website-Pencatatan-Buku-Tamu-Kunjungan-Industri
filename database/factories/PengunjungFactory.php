<?php

namespace Database\Factories;

use App\Models\Pengunjung;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pengunjung>
 */
class PengunjungFactory extends Factory
{
    protected $model = Pengunjung::class;

    private array $instansi = [
        'SMK Negeri 1 Semarang',
        'SMK Negeri 2 Ungaran',
        'SMK Muhammadiyah Salatiga',
        'Universitas Diponegoro',
        'STMIK AKI Pati',
        'Politeknik Negeri Semarang',
        'SMK PGRI Kudus',
        'Universitas Negeri Semarang',
        'SMK NU Banat Kudus',
        'AMIK JTC Semarang',
        'SMK Batik 1 Surakarta',
        'SMA Negeri 3 Magelang',
        'SMK Telkom Semarang',
    ];

    private array $tujuan = [
        'Studi banding sistem produksi',
        'Kunjungan industri program PKL',
        'Orientasi dunia kerja siswa',
        'Penelitian tugas akhir mahasiswa',
        'Observasi teknologi manufaktur',
        'Magang dan pembelajaran lapangan',
        'Kunjungan riset dan pengembangan',
        'Program link and match industri',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pengunjung'  => $this->faker->name('male'),
            'instansi_asal'    => $this->faker->randomElement($this->instansi),
            'tanggal_kunjungan' => $this->faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'no_kontak'        => '08' . $this->faker->numerify('#########'),
            'jumlah_rombongan' => $this->faker->numberBetween(5, 50),
            'tujuan_kunjungan' => $this->faker->randomElement($this->tujuan),
            'status'           => $this->faker->randomElement(['hadir', 'hadir', 'hadir', 'batal', 'pending']),
        ];
    }
}