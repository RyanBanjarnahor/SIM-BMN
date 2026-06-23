<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Akumulasi;
use App\Models\ActivityLog; 

class AkumulasiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['satker' => 'required', 'nilai' => 'required|numeric']);
        Akumulasi::create($request->all());

        // CATAT KE LOG
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'menambahkan data baru di',
            'target' => 'Akumulasi Perolehan',
            'detail' => $request->satker,
            'color'  => 'emerald'
        ]);

        return back()->with('success', 'Data Akumulasi berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['satker' => 'required', 'nilai' => 'required|numeric']);
        $akumulasi = Akumulasi::findOrFail($id);
        $akumulasi->update($request->all());

        // CATAT KE LOG
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'mengubah data pada',
            'target' => 'Akumulasi Perolehan',
            'detail' => $request->satker,
            'color'  => 'amber'
        ]);

        return back()->with('success', 'Data Akumulasi berhasil diupdate!');
    }

    public function destroy($id)
    {
        $akumulasi = Akumulasi::findOrFail($id);
        $detail = $akumulasi->satker;
        $akumulasi->delete();

        // CATAT KE LOG
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'menghapus data dari',
            'target' => 'Akumulasi Perolehan',
            'detail' => $detail,
            'color'  => 'red'
        ]);

        return back()->with('success', 'Data Akumulasi berhasil dihapus!');
    }
}

