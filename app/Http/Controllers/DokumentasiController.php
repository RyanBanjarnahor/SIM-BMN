<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokumentasi;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;

class DokumentasiController extends Controller
{
    public function index()
    {
        $dokumentasis = Dokumentasi::latest()->get();
        return view('admin.layanan', compact('dokumentasis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required|string',
            'judul' => 'required|string',
            'keterangan' => 'required|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Proses Simpan Foto
        $path = $request->file('foto')->store('dokumentasi', 'public');

        Dokumentasi::create([
            'kategori' => $request->kategori,
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'foto' => $path,
        ]);

        // CATAT KE LOG
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'mengunggah dokumentasi baru',
            'target' => 'Info Layanan',
            'detail' => $request->judul,
            'color'  => 'purple'
        ]);

        return back()->with('success', 'Dokumentasi berhasil diupload!');
    }

    public function destroy($id)
    {
        $dok = Dokumentasi::findOrFail($id);
        
        // Hapus Foto Fisik
        if (Storage::disk('public')->exists($dok->foto)) {
            Storage::disk('public')->delete($dok->foto);
        }

        $judul = $dok->judul;
        $dok->delete();

        // CATAT KE LOG
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'menghapus dokumentasi',
            'target' => 'Info Layanan',
            'detail' => $judul,
            'color'  => 'red'
        ]);

        return back()->with('success', 'Dokumentasi berhasil dihapus!');
    }
}

