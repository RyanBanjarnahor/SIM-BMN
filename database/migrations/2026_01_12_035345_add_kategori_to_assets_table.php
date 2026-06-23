<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('assets', function (Blueprint $table) {
            // Menambahkan kolom kategori_aset jika belum ada
            if (!Schema::hasColumn('assets', 'kategori_aset')) {
                $table->enum('kategori_aset', [
                    'Tanah', 
                    'Peralatan dan Mesin', 
                    'Gedung dan Bangunan', 
                    'Jalan Irigasi dan Jaringan', 
                    'Aset Tetap Lainnya', 
                    'Konstruksi Dalam Pengerjaan'
                ])->after('nama_barang')->default('Peralatan dan Mesin');
            }

            // Menambahkan kolom akumulasi_penyusutan jika belum ada
            if (!Schema::hasColumn('assets', 'akumulasi_penyusutan')) {
                $table->decimal('akumulasi_penyusutan', 15, 2)->default(0)->after('nilai_perolehan');
            }
        });
    }

    public function down()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['kategori_aset', 'akumulasi_penyusutan']);
        });
    }
};

