<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agenda;
use App\Models\ActivityLog; 

class AgendaController extends Controller
{
    // Fungsi Menyimpan Data Baru   
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu' => 'required|string|max:100',
            'lokasi' => 'required|string|max:255',
        ]);

        Agenda::create($request->all());

        // REKAM LOG AKTIVITAS (Warna Ungu untuk Tambah Agenda)
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin', 
            'action' => 'menjadwalkan', 
            'target' => 'Agenda Baru', 
            'detail' => $request->judul, 
            'color'  => 'purple' 
        ]);

        return back()->with('success', 'Agenda kegiatan berhasil ditambahkan!');
    }

    // Fungsi Update Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu' => 'required|string|max:100',
            'lokasi' => 'required|string|max:255',
        ]);

        $agenda = Agenda::findOrFail($id);
        $agenda->update($request->all());

        // REKAM LOG AKTIVITAS (Warna Kuning untuk Update Agenda)
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin', 
            'action' => 'mengubah', 
            'target' => 'Jadwal Agenda', 
            'detail' => $request->judul, 
            'color'  => 'amber'
        ]);

        return back()->with('success', 'Agenda kegiatan berhasil diperbarui!');
    }

    // Fungsi Hapus Data
    public function destroy($id)
    {
        $agenda = Agenda::findOrFail($id);
        $judul = $agenda->judul; // Simpan nama judul dulu sebelum dihapus permanen
        $agenda->delete();

        // REKAM LOG AKTIVITAS (Warna Merah untuk Hapus Agenda)
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin', 
            'action' => 'membatalkan', 
            'target' => 'Agenda', 
            'detail' => $judul, 
            'color'  => 'red'
        ]);

        return back()->with('success', 'Agenda kegiatan berhasil dihapus!');
    }
}

