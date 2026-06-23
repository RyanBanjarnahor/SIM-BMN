<?php

namespace App\Http\Controllers;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // 1. TAMPILKAN DATA (READ)
    public function index()
    {
        // Ambil data terbaru dari database
        $laporans = Laporan::latest()->get();
        
        // Kirim ke view
        return view('admin.pelaporan', compact('laporans'));
    }

    // 2. SIMPAN DATA BARU (CREATE)
    public function store(Request $request)
    {
        $request->validate([
            'judul_laporan'   => 'required',
            'jenis_laporan'   => 'required',
            'tahun'           => 'required|numeric',
            'tanggal_laporan' => 'nullable|date',
            'keterangan'      => 'nullable',
            'foto'            => 'nullable|image|file|max:2048' 
        ]);

        $data = $request->except(['foto']); 
        $data['status'] = 'Pending'; 

        if ($request->hasFile('foto')) {
            $data['bukti_foto'] = $request->file('foto')->store('bukti-laporan', 'public');
        }

        Laporan::create($data);

        return redirect()->route('pelaporan.index')->with('success', 'Laporan berhasil dibuat!');
    }

    // 3. UPDATE DATA (UPDATE)
    public function update(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);
        
        if($request->has('status')) { 
             $laporan->update([
                 'status'     => $request->status,
                 'keterangan' => $request->keterangan 
             ]);
        } else {
             $laporan->update($request->all());
        }

        return redirect()->route('pelaporan.index')->with('success', 'Data Laporan berhasil diperbarui!');
    }

    // 4. HAPUS DATA (DELETE)
    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        
        if($laporan->bukti_foto) {
            Storage::delete('public/' . $laporan->bukti_foto);
        }
        
        $laporan->delete();

        return redirect()->route('pelaporan.index')->with('success', 'Laporan berhasil dihapus secara permanen!');
    }

    // 5. CETAK PDF (DENGAN DUKUNGAN FILTER DINAMIS)
    public function cetak(Request $request) 
    {
        // Siapkan Query Dasar
        $query = Laporan::query();

        // Saring data berdasarkan parameter yang dikirim oleh JavaScript
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis_laporan')) {
            $query->where('jenis_laporan', $request->jenis_laporan);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        // Eksekusi penarikan data yang sudah tersaring
        $laporans = $query->latest()->get();

        // Cetak ke PDF
        $pdf = Pdf::loadView('admin.laporan_pdf', compact('laporans'));
        
        return $pdf->download('laporan_bmn_filtered_' . date('Ymd') . '.pdf');
    }
}





