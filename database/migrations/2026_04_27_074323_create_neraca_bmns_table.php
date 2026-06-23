<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
    {
        Schema::create('neraca_bmns', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            
            $kategori = [
                'peralatan_mesin', 
                'gedung_bangunan', 
                'jalan_jembatan', 
                'irigasi', 
                'jaringan', 
                'aset_lainnya', 
                'software', 
                'lisensi'
            ];
            
            foreach($kategori as $kat) {
                $table->bigInteger('perolehan_' . $kat)->default(0);
                $table->bigInteger('penyusutan_' . $kat)->default(0);
            }

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('neraca_bmns');
    }
};

