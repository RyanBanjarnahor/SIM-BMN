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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('name');    // Contoh: "Superadmin"
            $table->string('action');  // Contoh: "menambahkan data"
            $table->string('target');  // Contoh: "Statistik Neraca"
            $table->string('detail')->nullable(); // Contoh: "Tahun 2026"
            $table->string('color')->default('emerald'); // Pilihan: blue, emerald, amber, slate, purple, pink
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};

