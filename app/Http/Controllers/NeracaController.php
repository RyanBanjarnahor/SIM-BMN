<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Neraca;      
use App\Models\NeracaBmn;   
use App\Models\Satker;
use App\Models\ActivityLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Exports\NeracaExport;
use Maatwebsite\Excel\Facades\Excel;

class NeracaController extends Controller
{
    // =================================================================
    // BAGIAN 1: FITUR MENU NERACA BMN (INDEPENDEN, TANPA SATKER)
    // =================================================================

    public function index()
    {
        // Mengambil data dari tabel neraca_bmns (tanpa relasi satker)
        $riwayatNeracas = NeracaBmn::latest()->get();

        return view('admin.neraca', compact('riwayatNeracas'));
    }

    private function bersihkanRupiah($request)
    {
        $dataBersih = [
            'tahun' => $request->tahun,
        ];

        $kategori = [
            'peralatan_mesin', 'gedung_bangunan', 'jalan_jembatan', 
            'irigasi', 'jaringan', 'aset_lainnya', 'software', 'lisensi'
        ];

        foreach ($kategori as $kat) {
            $dataBersih['perolehan_' . $kat] = (int) str_replace('.', '', $request->input('perolehan_' . $kat, 0));
            $dataBersih['penyusutan_' . $kat] = (int) str_replace('.', '', $request->input('penyusutan_' . $kat, 0));
        }

        return $dataBersih;
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|numeric',
        ]);

        $dataBersih = $this->bersihkanRupiah($request);
        NeracaBmn::create($dataBersih);

        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'menambahkan',
            'target' => 'Laporan Neraca BMN',
            'detail' => 'Laporan Tahun ' . $request->tahun,
            'color'  => 'emerald' 
        ]);

        return redirect()->back()->with('success', 'Data Laporan Neraca berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tahun' => 'required|numeric',
        ]);

        $neraca = NeracaBmn::findOrFail($id);
        $dataBersih = $this->bersihkanRupiah($request);
        $neraca->update($dataBersih);

        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'mengupdate',
            'target' => 'Laporan Neraca BMN',
            'detail' => 'Laporan Tahun ' . $request->tahun,
            'color'  => 'blue' 
        ]);

        return redirect()->back()->with('success', 'Data Laporan Neraca berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $neraca = NeracaBmn::findOrFail($id);
        
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'menghapus',
            'target' => 'Laporan Neraca BMN',
            'detail' => 'Laporan Tahun ' . $neraca->tahun,
            'color'  => 'red' 
        ]);

        $neraca->delete();

        return redirect()->back()->with('success', 'Data Laporan Neraca berhasil dihapus!');
    }

    public function cetak(Request $request) 
    {
        $riwayatNeracas = NeracaBmn::all();
        
        // Ambil data gambar grafik dari kiriman form (Base64)
        $chartImage = $request->chart_image;

        $pdf = Pdf::loadView('admin.neraca_pdf', compact('riwayatNeracas', 'chartImage'));
        
        return $pdf->download('laporan_neraca_bmn.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new NeracaExport, 'Data_Neraca_BMN_' . date('Ymd') . '.xlsx');
    }


    // =================================================================
    // BAGIAN 2: KODINGAN LAMA (FITUR MODAL DI HALAMAN PROFILE)
    // =================================================================

    // UPDATE: Penanganan data kosong agar JavaScript tidak error
    public function getData($kode_unit)
    {
        $neraca = Neraca::where('kode_satker', $kode_unit)
                        ->latest('tahun')
                        ->first();
        
        // JIKA DATA KOSONG, KEMBALIKAN ARRAY KOSONG (JANGAN NULL)
        if (!$neraca) {
            return response()->json([]);
        }
        
        return response()->json($neraca);
    }

    public function storeProfile(Request $request)
    {
        $input = $request->all();

        foreach ($input as $key => $value) {
            if (!in_array($key, ['_token', 'kode_satker', 'tahun'])) {
                $input[$key] = (float) preg_replace('/[^0-9]/', '', $value);
            }
        }

        Neraca::updateOrCreate(
            ['kode_satker' => $input['kode_satker'], 'tahun' => $input['tahun']],
            $input
        );

        $satker = Satker::where('kode_unit', $input['kode_satker'])->first();
        $namaSatker = $satker ? $satker->nama : 'Kode ' . $input['kode_satker'];

        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'mengupdate',
            'target' => 'Data Neraca Satker',
            'detail' => $namaSatker . ' (Tahun ' . $input['tahun'] . ')',
            'color'  => 'blue' 
        ]);

        return redirect()->route('profile.index')->with('success', 'Data Aset Berhasil Diperbarui!');
    }
}

