<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Neraca;
use App\Models\Laporan; 
use App\Models\Temuan;
use Illuminate\Http\Request;

class IntegrasiApiController extends Controller
{
    /**
     * 1. API GIS / Peta (Menyajikan Titik Koordinat Satker)
     */
    public function lokasiSatker()
    {
        // Menggunakan Model Profile
        $profiles = Profile::all();

        return response()->json([
            'success' => true,
            'message' => 'Data Koordinat Peta Satuan Kerja berhasil diambil',
            'total_data' => $profiles->count(),                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         
            'data'    => $profiles
        ], 200);
    }

    /**
     * 2. API STATISTIK (Ringkasan Cepat untuk Dashboard Pimpinan)
     */
    public function statistikDashboard()
    {
        $totalSatker = Profile::count(); // Menggunakan Profile
        $neracaTerbaru = Neraca::orderBy('tahun', 'desc')->first();

        $totalAsetTerbaru = 0;
        $tahunLaporan = 'Belum Ada Data';

        if ($neracaTerbaru) {
            $tahunLaporan = $neracaTerbaru->tahun;
            $totalAsetTerbaru = $neracaTerbaru->perolehan_peralatan_mesin + 
                                $neracaTerbaru->perolehan_gedung_bangunan + 
                                $neracaTerbaru->perolehan_jalan_jembatan + 
                                $neracaTerbaru->perolehan_irigasi + 
                                $neracaTerbaru->perolehan_jaringan + 
                                $neracaTerbaru->perolehan_aset_lainnya + 
                                $neracaTerbaru->perolehan_software + 
                                $neracaTerbaru->perolehan_lisensi;
        }

        return response()->json([
            'success' => true,
            'message' => 'Ringkasan Statistik BMN Nasional',
            'data'    => [
                'jumlah_satker_aktif' => $totalSatker,
                'tahun_laporan_terakhir' => $tahunLaporan,
                'total_nilai_aset_rp' => (float) $totalAsetTerbaru
            ]
        ], 200);
    }

    /**
     * 3. API NERACA BMN (Data Keuangan Mentah untuk Sinkronisasi)
     */
    public function riwayatNeraca()
    {
        $neracas = Neraca::orderBy('tahun', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar Riwayat Neraca BMN berhasil diambil',
            'data'    => $neracas
        ], 200);
    }

    /**
     * 4. API PELAPORAN BARANG (Data barang rusak/hilang/mutasi)
     */
    public function dataPelaporan()
    {
        // Menggunakan Model Laporan
        $laporan = Laporan::all(); 

        return response()->json([
            'success' => true,
            'message' => 'Data Pelaporan Barang BMN berhasil diambil',
            'total_data' => $laporan->count(),
            'data'    => $laporan
        ], 200);
    }

    /**
     * 5. API DATA TEMUAN (Data hasil audit/pemeriksaan)
     */
    public function dataTemuan()
    {
        $temuan = Temuan::all();

        return response()->json([
            'success' => true,
            'message' => 'Data Temuan Audit BMN berhasil diambil',
            'total_data' => $temuan->count(),
            'data'    => $temuan
        ], 200);
    }
}


