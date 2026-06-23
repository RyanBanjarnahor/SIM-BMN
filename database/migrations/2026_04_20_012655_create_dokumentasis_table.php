<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('dokumentasis', function (Blueprint $table) {
        $table->id();
        $table->string('kategori'); // Cth: Rapat Persiapan...
        $table->string('judul');    // Cth: Pembahasan RKBMN 2026
        $table->string('keterangan'); // Cth: 19 s.d 21 Januari...
        $table->string('foto');     // Menyimpan path foto kegiatan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumentasis');
    }
};

