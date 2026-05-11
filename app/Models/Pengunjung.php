<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Pengunjung extends Model
{
    use HasFactory;  // ← aktifkan Factory

    protected $fillable = [  // ← kolom yang boleh diisi massal
        'nama_pengunjung',
        'instansi_asal',
        'tanggal_kunjungan',
        'no_kontak',
        'jumlah_rombongan',
        'tujuan_kunjungan',
        'status',
    ];
}