<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Temuan; 
use App\Models\Laporan; 
use App\Models\Satker; 
use App\Models\Statistik; 
use App\Models\Agenda; 
use App\Models\ActivityLog;
use App\Models\Akumulasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Barryvdh\DomPDF\Facade\Pdf; 
use Carbon\Carbon;

class DashboardController extends Controller
{
    // =================================================================
    // 1. HALAMAN DASHBOARD
    // =================================================================
    public function index()
    {
        $laporans = Laporan::latest()->get();
        $totalLaporan = $laporans->count();

        $totalTemuan  = Temuan::count();
        $totalAssets  = Asset::count();
        
        // ---------------------------------------------------------
        // DATA STATISTIK CHART (DINAMIS DARI DATABASE)
        // ---------------------------------------------------------
        $statistiks = Statistik::orderBy('tahun', 'desc')->get();
        
        $currentStatistik = $statistiks->first();
        
        $totalValue = $currentStatistik ? $currentStatistik->nilai_neraca : 0;
        $totalPenyusutan = $currentStatistik ? $currentStatistik->nilai_penyusutan : 0;

        // STATUS PELAPORAN TERBARU (Gaya Changelog)
        $recentReports = $laporans->take(5)->map(function($item) {
            $status = $item->status ?? 'Draft';
            
            $tanggal = !empty($item->tanggal_laporan) ? $item->tanggal_laporan : $item->created_at;
            try {
                $waktu = Carbon::parse($tanggal)->locale('en')->diffForHumans();
            } catch (\Exception $e) {
                $waktu = 'A few moments ago';
            }

            $displayStatus = strtoupper($status);
            if ($status == 'Pending') {
                $displayStatus = 'DRAFT'; 
            } elseif ($status == 'Proses') {
                $displayStatus = 'MENUNGGU VERIFIKASI';
            }

            return [
                'judul'   => $item->judul_laporan ?? 'Laporan Baru',
                'waktu'   => $waktu,
                'status'  => $displayStatus,
            ];
        })->toArray();

        // INFO LAYANAN
        $serviceInfo = [
            'Pemantauan & Evaluasi',
            'Penatausahaan',
            'Penghapusan'
        ];

        $recentAssets = Asset::latest()->take(5)->get();

        // ---------------------------------------------------------
        // AMBIL DATA AGENDA DARI DATABASE
        // ---------------------------------------------------------
        $agendas = Agenda::orderBy('tanggal', 'asc')->get();

        // ---------------------------------------------------------
        // AMBIL DATA AKUMULASI DARI DATABASE
        // ---------------------------------------------------------
        $akumulasis = Akumulasi::latest()->get();

        return view('admin.dashboard', compact(
            'totalLaporan', 'totalTemuan', 'totalAssets', 'totalValue', 
            'recentReports', 'serviceInfo', 'recentAssets', 'totalPenyusutan', 
            'statistiks', 'agendas', 'akumulasis'
        ));
    }

    // =================================================================
    // 2. CRUD STATISTIK NERACA & PENYUSUTAN
    // =================================================================
    public function storeStatistik(Request $request)
    {
        $request->validate([
            'tahun'                  => 'required|unique:statistiks,tahun',
            'nilai_neraca'           => 'required|numeric',
            'nilai_penyusutan'       => 'required|numeric',
            'persediaan'             => 'required|numeric',
            'tanah'                  => 'required|numeric',
            'peralatan_mesin'        => 'required|numeric',
            'gedung_bangunan'        => 'required|numeric',
            'jalan_irigasi_jaringan' => 'required|numeric',
            'aset_tetap_renovasi'    => 'required|numeric',
            'aset_tetap_lainnya'     => 'required|numeric',
            'kdp'                    => 'required|numeric',
            'aset_tak_berwujud'      => 'required|numeric',
        ]);
        
        Statistik::create($request->all());

        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'menambahkan',
            'target' => 'Statistik Neraca',
            'detail' => 'Tahun ' . $request->tahun,
            'color'  => 'emerald'
        ]);
        
        return redirect()->back()->with('success', 'Data Statistik Tahun ' . $request->tahun . ' berhasil ditambahkan!');
    }

    public function updateStatistik(Request $request, $id)
    {
        $request->validate([
            'tahun'                  => 'required|unique:statistiks,tahun,'.$id,
            'nilai_neraca'           => 'required|numeric',
            'nilai_penyusutan'       => 'required|numeric',
            'persediaan'             => 'required|numeric',
            'tanah'                  => 'required|numeric',
            'peralatan_mesin'        => 'required|numeric',
            'gedung_bangunan'        => 'required|numeric',
            'jalan_irigasi_jaringan' => 'required|numeric',
            'aset_tetap_renovasi'    => 'required|numeric',
            'aset_tetap_lainnya'     => 'required|numeric',
            'kdp'                    => 'required|numeric',
            'aset_tak_berwujud'      => 'required|numeric',
        ]);
        
        Statistik::findOrFail($id)->update($request->all());

        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'merevisi',
            'target' => 'Statistik Neraca',
            'detail' => 'Tahun ' . $request->tahun,
            'color'  => 'amber'
        ]);
        
        return redirect()->back()->with('success', 'Data Statistik berhasil diperbarui!');
    }

    public function destroyStatistik($id)
    {
        $stat = Statistik::findOrFail($id);
        $tahun = $stat->tahun;
        $stat->delete();

        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'menghapus',
            'target' => 'Statistik Neraca',
            'detail' => 'Tahun ' . $tahun,
            'color'  => 'red'
        ]);

        return redirect()->back()->with('success', 'Data Statistik berhasil dihapus!');
    }

    // =================================================================
    // 3. HALAMAN PROFILE & LAYANAN
    // =================================================================
    public function profile()
    {
        return view('admin.profile');
    }

    public function layanan()
    {
        return view('admin.layanan');
    }

    // =================================================================
    // 4. STORE ASSET (CREATE ASET)
    // =================================================================
    public function store(Request $request)
    {
        $request->validate([
            'kode_barang'     => 'required',
            'nama_barang'     => 'required',
            'nup'             => 'required|numeric',
            'nilai_perolehan' => 'required|numeric',
            'tahun_perolehan' => 'required|numeric',
            'kondisi'         => 'required',
            'foto'            => 'image|file|max:2048'
        ]);

        $data = $request->all();

        if ($request->file('foto')) {
            $data['foto'] = $request->file('foto')->store('assets-images', 'public');
        }

        Asset::create($data);

        return Redirect::route('dashboard')->with('success', 'Data aset berhasil ditambahkan!');
    }

    // =================================================================
    // 5. CRUD PELAPORAN
    // =================================================================
    public function pelaporan() 
    { 
        $laporans = Laporan::latest()->get(); 
        return view('admin.pelaporan', compact('laporans')); 
    }

    public function pelaporanStore(Request $request)
    {
        $request->validate([
            'judul_laporan'   => 'required|string|max:255', 
            'jenis_laporan'   => 'required', 
            'tahun'           => 'required', 
            'tanggal_laporan' => 'nullable|date', 
            'foto'            => 'nullable|image|max:2048' 
        ]);

        $data = $request->all();
        $data['status'] = 'Pending'; 
        
        if ($request->hasFile('foto')) {
            $data['bukti_foto'] = $request->file('foto')->store('laporan-foto', 'public');
        }

        Laporan::create($data);

        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'membuat',
            'target' => 'Laporan Barang',
            'detail' => $request->judul_laporan,
            'color'  => 'blue'
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil dibuat!');
    }

    public function pelaporanUpdate(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);
        
        $laporan->update([
            'status'     => $request->status,
            'keterangan' => $request->keterangan
        ]);

        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'mengupdate status',
            'target' => 'Laporan Barang',
            'detail' => $laporan->judul_laporan,
            'color'  => 'amber'
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil diperbarui!');
    }

    public function pelaporanDestroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        $judul = $laporan->judul_laporan;
        $laporan->delete();

        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'menghapus',
            'target' => 'Laporan Barang',
            'detail' => $judul,
            'color'  => 'red'
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil dihapus!');
    }

    // =================================================================
    // 6. CRUD TEMUAN BMN
    // =================================================================
    public function temuan()
    {
        $temuans = Temuan::latest()->get();
        
        $stats = [
            'total'    => $temuans->count(),
            'belum_tl' => $temuans->where('status', 'Belum TL')->count(),
            'proses'   => $temuans->where('status', 'Proses')->count(),
            'selesai'  => $temuans->where('status', 'Selesai')->count()
        ];
        
        return view('admin.temuan', compact('stats', 'temuans'));
    }

    public function temuanStore(Request $request)
    {
        $request->validate([
            'no_lhp'           => 'required',
            'judul'            => 'required',
            'komponen'         => 'required', 
            'sumber'           => 'required',
            'nilai_indikasi'   => 'numeric',
            'penanggung_jawab' => 'required',
        ]);

        Temuan::create([
            'no_lhp'           => $request->no_lhp,
            'judul'            => $request->judul,
            'uraian'           => $request->uraian,
            'komponen'         => $request->komponen, 
            'sumber'           => $request->sumber,
            'nilai_indikasi'   => $request->nilai_indikasi,
            'penanggung_jawab' => $request->penanggung_jawab,
            'status'           => 'Belum TL', 
            'tgl_temuan'       => now(), 
        ]);

        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'mencatat',
            'target' => 'Temuan Baru',
            'detail' => $request->judul,
            'color'  => 'emerald'
        ]);

        return redirect()->back()->with('success', 'Data Temuan berhasil ditambahkan!');
    }

    public function temuanUpdate(Request $request, $id)
    {
        $temuan = Temuan::findOrFail($id);
        
        $temuan->update([
            'judul'            => $request->judul,
            'komponen'         => $request->komponen,
            'status'           => $request->status,
            'nilai_indikasi'   => $request->nilai_indikasi,
            'penanggung_jawab' => $request->penanggung_jawab,
        ]);
        
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'merevisi',
            'target' => 'Data Temuan',
            'detail' => $request->judul,
            'color'  => 'amber'
        ]);

        return redirect()->back()->with('success', 'Data Temuan berhasil diperbarui!');
    }

    public function temuanDestroy($id)
    {
        $temuan = Temuan::findOrFail($id);
        $judul = $temuan->judul;
        $temuan->delete();
        
        ActivityLog::create([
            'name'   => auth()->user()->name ?? 'Admin',
            'action' => 'menghapus',
            'target' => 'Data Temuan',
            'detail' => $judul,
            'color'  => 'red'
        ]);

        return redirect()->back()->with('success', 'Data Temuan berhasil dihapus!');
    }

    // =================================================================
    // 7. CETAK PDF
    // =================================================================
    public function cetakTemuan()
    {
        $temuans = Temuan::all();
        $pdf = Pdf::loadView('admin.temuan_pdf', compact('temuans'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('laporan_temuan_bmn.pdf');
    }

    public function cetakPelaporan()
    {
        $laporans = Laporan::all(); 
        $pdf = Pdf::loadView('admin.pelaporan_pdf', compact('laporans'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('Daftar_Pelaporan_BMN_'.date('YmdHis').'.pdf');
    }

    // =================================================================
    // 8. FUNGSI UNTUK MENGAMBIL LOG AKTIVITAS REAL-TIME (AJAX)
    // =================================================================
    public function getLiveLogs()
    {
        try {
            $logs = \App\Models\ActivityLog::orderBy('id', 'desc')->take(6)->get();
            
            $formattedLogs = $logs->map(function($log) {
                return [
                    'name'   => $log->name ?? 'Sistem',
                    'action' => $log->action ?? '-',
                    'target' => $log->target ?? '-',
                    'detail' => $log->detail ?? '',
                    'color'  => $log->color ?? 'slate',
                    'time'   => $log->created_at ? $log->created_at->diffForHumans() : 'Baru saja'
                ];
            });

            return response()->json($formattedLogs);
            
        } catch (\Exception $e) {
            return response()->json([
                [
                    'name'   => 'System Error', 
                    'action' => 'gagal memuat data:', 
                    'target' => $e->getMessage(), 
                    'detail' => '', 
                    'color'  => 'red', 
                    'time'   => 'Baru saja'
                ]
            ]);
        }
    }
}

