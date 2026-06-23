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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            
            // Kolom Identitas
            $table->string('nama_satker')->nullable();
            $table->string('kode_satker')->nullable();
            $table->text('alamat')->nullable();

            // Kolom Nilai Aset (Menggunakan bigInteger agar muat angka Triliunan)
            $table->bigInteger('persediaan')->default(0);
            $table->bigInteger('tanah')->default(0);
            $table->bigInteger('peralatan_mesin')->default(0);
            $table->bigInteger('gedung_bangunan')->default(0);
            $table->bigInteger('jalan_irigasi_jaringan')->default(0);
            $table->bigInteger('aset_tetap_renovasi')->default(0);
            $table->bigInteger('aset_tetap_lainnya')->default(0);
            $table->bigInteger('kdp')->default(0); // Konstruksi Dalam Pengerjaan
            $table->bigInteger('aset_tak_berwujud')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};

