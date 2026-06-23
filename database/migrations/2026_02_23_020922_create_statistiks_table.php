<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statistiks', function (Blueprint $table) {
            $table->id();
            $table->string('tahun', 4)->unique(); 
            
            // Kolom Utama
            $table->bigInteger('nilai_neraca')->default(0);
            $table->bigInteger('nilai_penyusutan')->default(0);

            // KOLOM RINCIAN (YANG MEMBUAT ERROR SEBELUMNYA)
            $table->bigInteger('persediaan')->default(0);
            $table->bigInteger('tanah')->default(0);
            $table->bigInteger('peralatan_mesin')->default(0);
            $table->bigInteger('gedung_bangunan')->default(0);
            $table->bigInteger('jalan_irigasi_jaringan')->default(0);
            $table->bigInteger('aset_tetap_renovasi')->default(0);
            $table->bigInteger('aset_tetap_lainnya')->default(0);
            $table->bigInteger('kdp')->default(0); 
            $table->bigInteger('aset_tak_berwujud')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statistiks');
    }
};

