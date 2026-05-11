<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengunjungs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengunjung');
            $table->string('instansi_asal');
            $table->date('tanggal_kunjungan');
            $table->string('no_kontak', 15)->nullable();
            $table->integer('jumlah_rombongan')->default(1);
            $table->text('tujuan_kunjungan')->nullable();
            $table->enum('status', ['hadir', 'batal', 'pending'])->default('hadir');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengunjungs');
    }
};