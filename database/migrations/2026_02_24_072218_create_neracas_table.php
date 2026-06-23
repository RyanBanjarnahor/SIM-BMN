<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('neracas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_satker'); // Penghubung ke Satker
            $table->year('tahun'); // Tahun Pelaporan (misal: 2026)
            
            // Kolom Data Utama (Angka Rupiah Besar)
            $table->decimal('total_nilai_neraca', 20, 2)->default(0);
            $table->decimal('total_penyusutan', 20, 2)->default(0);
            
            // Kolom Detail Aset
            $table->decimal('persediaan', 20, 2)->default(0);
            $table->decimal('tanah', 20, 2)->default(0);
            $table->decimal('peralatan_mesin', 20, 2)->default(0);
            $table->decimal('gedung_bangunan', 20, 2)->default(0);
            $table->decimal('jalan_irigasi', 20, 2)->default(0);
            $table->decimal('aset_tetap_renovasi', 20, 2)->default(0);
            $table->decimal('aset_tetap_lainnya', 20, 2)->default(0);
            $table->decimal('kdp', 20, 2)->default(0); // Konstruksi Dlm Pengerjaan
            $table->decimal('aset_tak_berwujud', 20, 2)->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('neracas');
    }
};

