<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('temuans', function (Blueprint $table) {
            $table->id();
            $table->string('no_lhp');
            $table->string('judul');
            $table->string('komponen')->nullable(); 

            $table->text('uraian')->nullable();
            $table->string('sumber'); // BPK, Inspektorat, dll
            $table->decimal('nilai_indikasi', 15, 2)->default(0);
            $table->string('penanggung_jawab');
            $table->string('status')->default('Belum TL'); // Belum TL, Proses, Selesai
            $table->date('tgl_temuan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temuans');
    }
};

