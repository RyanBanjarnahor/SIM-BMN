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
    Schema::create('satkers', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('kode_unit')->unique();
        $table->string('singkatan')->nullable();
        $table->string('lokasi')->nullable();
        $table->text('tugas_fungsi')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('satkers');
    }
};
