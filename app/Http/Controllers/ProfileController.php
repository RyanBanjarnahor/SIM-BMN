<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\Satker;
use App\Models\ActivityLog; 

class ProfileController extends Controller
{
    public function index()
    {
        // 1. Ambil Data Header (Biro Keuangan)
        $profile = Profile::first();
        
        // Buat default jika kosong (safety net)
        if (!$profile) {
            $profile = Profile::create([
                'nama_satker' => 'Biro Keuangan & Aset',
                'kode_satker' => '02.01.05',
                'alamat' => 'Jl. Medan Merdeka Utara No. 7, Jakarta Pusat, DKI Jakarta',
            ]);
        }

        // 2. Ambil Data List Kartu (Satker-satker) — diurutkan dari terbaru
        $satkers = Satker::latest()->get();

        return view('admin.profile', compact('profile', 'satkers'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_satker' => 'required|string',
            'kode_satker' => 'required|string',
        ]);

        $profile = Profile::first();
        $profile->update($request->all());

        // REKAM LOG AKTIVITAS (Warna Biru)
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'memperbarui',
            'target' => 'Profil Biro',
            'detail' => 'Informasi Utama',
            'color'  => 'blue' 
        ]);

        return redirect()->back()->with('success', 'Profile berhasil diperbarui!');
    }

    public function storeSatker(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode_unit' => 'required|string|unique:satkers,kode_unit',
            'singkatan' => 'nullable|string',
            'lokasi' => 'nullable|string',
            'tugas_fungsi' => 'nullable|string',
    
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        // Menyimpan data satker termasuk koordinat
        Satker::create($request->only([
            'nama', 'kode_unit', 'singkatan', 'lokasi', 'tugas_fungsi', 'latitude', 'longitude'
        ]));

        // REKAM LOG AKTIVITAS (Warna Hijau/Emerald)
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'menambahkan',
            'target' => 'Satuan Kerja',
            'detail' => $request->nama,
            'color'  => 'emerald'
        ]);

        return redirect()->back()->with('success', 'Satuan Kerja baru berhasil ditambahkan!');
    }

    public function editSatker($id)
    {
        $satker = Satker::findOrFail($id);
        return response()->json($satker);
    }

    /**
     * UPDATE: Menyimpan perubahan data Satker.
     */
    public function updateSatker(Request $request, $id)
    {
        $satker = Satker::findOrFail($id);
        
        $request->validate([
            'nama' => 'required|string|max:255',
            'kode_unit' => 'required|string|unique:satkers,kode_unit,' . $id,
            'singkatan' => 'nullable|string',
            'lokasi' => 'nullable|string',
            'tugas_fungsi' => 'nullable|string',
            
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        // Mengupdate data satker termasuk koordinat
        $satker->update($request->only([
            'nama', 'kode_unit', 'singkatan', 'lokasi', 'tugas_fungsi', 'latitude', 'longitude'
        ]));

        // REKAM LOG AKTIVITAS (Warna Kuning/Amber)
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'merevisi',
            'target' => 'Data Satker',
            'detail' => $request->nama,
            'color'  => 'amber' 
        ]);

        return redirect()->back()->with('success', 'Data Satker berhasil diperbarui!');
    }

    /**
     * DELETE: Menghapus data Satker.
     */
    public function destroySatker($id)
    {
        $satker = Satker::findOrFail($id);
        $namaSatker = $satker->nama;
        $satker->delete();

        // REKAM LOG AKTIVITAS (Warna Merah/Red)
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'menghapus',
            'target' => 'Satuan Kerja',
            'detail' => $namaSatker,
            'color'  => 'red' 
        ]);

        return redirect()->back()->with('success', 'Satuan Kerja berhasil dihapus!');
    }
}




