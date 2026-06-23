<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neraca BMN - SIM BMN</title>
    
    <link rel="icon" type="image/png" href="{{ asset('img/biro.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }

        #preloader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: #ffffff; z-index: 9999; display: flex;
            justify-content: center; align-items: center;
            transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
        }
        
        .spinner {
            width: 50px; height: 50px; border: 5px solid #e2e8f0;
            border-top: 5px solid #2563eb; border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .hidden-preloader { opacity: 0; visibility: hidden; }
        
        .hover-card { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .hover-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.1); }
        
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }

        .table-neraca th { padding: 12px 16px; font-size: 11px; font-weight: 700; letter-spacing: 0.05em; }
        .table-neraca td { padding: 12px 16px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }
        .table-neraca tr:last-child td { border-bottom: none; }
        .table-neraca tr:hover td { background-color: #f8fafc; }
        .text-minus { color: #ef4444; } 
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div id="preloader">
        <div class="flex flex-col items-center gap-4">
            <div class="spinner"></div>
            <p class="text-slate-500 text-sm font-medium animate-pulse">Memuat Data Neraca...</p>
        </div>
    </div>

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col z-20">
            <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800 gap-3">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-8 w-auto object-contain">
                <span class="font-bold text-lg tracking-tight">SIM BMN</span>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                    <svg class="h-5 w-5 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                    <svg class="h-5 w-5 group-hover:text-yellow-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    <span class="font-medium">Profile Satuan Kerja</span>
                </a>
                <a href="{{ route('neraca.index') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-lg shadow-md transition-transform active:scale-95">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <span class="font-medium">Neraca BMN</span>
                </a>
                <a href="{{ route('pelaporan.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                    <svg class="h-5 w-5 group-hover:text-blue-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <span class="font-medium">Pelaporan Barang</span>
                </a>
                <a href="{{ route('temuan.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                    <svg class="h-5 w-5 group-hover:text-red-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <span class="font-medium">Data Temuan BMN</span>
                </a>
                <a href="{{ route('layanan.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                    <svg class="h-5 w-5 group-hover:text-purple-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="font-medium">Info Layanan</span>
                </a>
            </nav>
            
            <div class="p-4 border-t border-slate-800 bg-slate-950/50">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="h-9 w-9 rounded-full bg-slate-700 flex-shrink-0 flex items-center justify-center overflow-hidden border border-slate-600">
                        <img src="{{ asset('img/admin.png') }}" alt="User Icon" class="h-full w-full object-cover">
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name ?? 'Admin Aset' }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ Auth::user()->role ?? 'Administrator' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-100 p-6 md:p-8">
            
            <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 mb-6 text-center hover-card">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Instansi" class="h-20 mx-auto mb-4 object-contain">
                <h2 class="text-xl font-bold text-slate-900 uppercase">Kementerian Dalam Negeri Republik Indonesia</h2>
                <h3 class="text-lg font-semibold text-slate-700 uppercase">Laporan Posisi Neraca BMN (Aset Tetap)</h3>
                <p class="text-sm text-slate-500 mt-1">Per Tanggal: {{ date('d F Y') }}</p>
            </div>

            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 gap-4">
                <div class="flex items-center gap-3 w-full lg:w-auto">
                    <select class="border border-slate-300 rounded-lg px-4 py-2.5 text-sm outline-none focus:border-blue-500 bg-white shadow-sm font-medium text-slate-600 cursor-pointer w-full sm:w-auto">
                        <option value="2026">Tahun 2026</option>
                        <option value="2025">Tahun 2025</option>
                    </select>
                </div>

                <div class="flex flex-wrap gap-2 w-full lg:w-auto">
                    <button onclick="openNeracaModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-bold flex items-center justify-center gap-2 shadow-sm transition active:scale-95 flex-1 sm:flex-none hover:-translate-y-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Data
                    </button>
                    
                    <a href="{{ route('neraca.export.excel') ?? '#' }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg text-sm font-bold flex items-center justify-center gap-2 shadow-sm transition active:scale-95 flex-1 sm:flex-none hover:-translate-y-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Export Excel
                    </a>

                    <button onclick="cetakDenganGrafik()" class="flex items-center justify-center gap-2 px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-white text-sm font-medium rounded-lg shadow-sm transition flex-1 sm:flex-none hover:-translate-y-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                        Cetak PDF
                    </button>
                </div>
            </div>

            {{-- PROSES DATA UNTUK CHART & TABEL --}}
            @php
                $kategoriAset = [
                    'Peralatan dan Mesin' => 'peralatan_mesin',
                    'Gedung dan Bangunan' => 'gedung_bangunan',
                    'Jalan dan Jembatan' => 'jalan_jembatan',
                    'Irigasi' => 'irigasi',
                    'Jaringan' => 'jaringan',
                    'Aset Tetap Lainnya' => 'aset_lainnya',
                    'Software' => 'software',
                    'Lisensi' => 'lisensi',
                ];

                $calcTotalPerolehan = 0; 
                $calcTotalPenyusutan = 0;

                $chartLabels = [];
                $chartPerolehan = [];
                $chartPenyusutan = [];

                foreach($kategoriAset as $label => $field) {
                    $sumPerolehan = collect($riwayatNeracas ?? [])->sum('perolehan_' . $field);
                    $sumPenyusutan = collect($riwayatNeracas ?? [])->sum('penyusutan_' . $field);

                    $calcTotalPerolehan += $sumPerolehan;
                    $calcTotalPenyusutan += $sumPenyusutan;

                    $chartLabels[] = $label;
                    $chartPerolehan[] = $sumPerolehan;
                    $chartPenyusutan[] = $sumPenyusutan;
                }

                // SENSOR NOL: Cek apakah datanya 0 semua
                $isDataEmpty = ($calcTotalPerolehan == 0 && $calcTotalPenyusutan == 0);
            @endphp

            <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-slate-200 mb-8 p-6 hover-card">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Visualisasi Neraca BMN</h3>
                        <p class="text-sm text-slate-500">Perbandingan Nilai Perolehan dan Akumulasi Penyusutan per Kategori</p>
                    </div>
                </div>
                
                <div class="h-80 w-full relative flex items-center justify-center bg-slate-50/50 rounded-xl">
                    @if($isDataEmpty)
                        <div class="flex flex-col items-center justify-center text-slate-400">
                            <svg class="w-16 h-16 mb-3 opacity-40 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002-2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            <p class="font-bold text-slate-500">Grafik Belum Tersedia</p>
                            <p class="text-xs text-slate-400 mt-1">Belum ada data neraca yang diinputkan ke dalam sistem.</p>
                        </div>
                    @else
                        <canvas id="neracaChart"></canvas>
                    @endif
                </div>
            </div>

            <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-slate-200 mb-8 hover-card">
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="min-w-full text-left table-neraca whitespace-nowrap">
                        <thead class="bg-[#1e293b] text-white uppercase">
                            <tr>
                                <th class="w-1/3 text-sm">URAIAN AKUN ASET</th>
                                <th class="text-right w-1/3 text-sm">NILAI PEROLEHAN (RP)</th>
                                <th class="text-right w-1/3 text-sm">AKUMULASI PENYUSUTAN/AMORTISASI (RP)</th>
                            </tr>
                        </thead>
                        <tbody class="font-mono divide-y divide-slate-100">
                            @foreach($kategoriAset as $label => $field)
                                @php 
                                    $valPerolehan = collect($riwayatNeracas ?? [])->sum('perolehan_' . $field);
                                    $valPenyusutan = collect($riwayatNeracas ?? [])->sum('penyusutan_' . $field);
                                @endphp
                                <tr class="hover:bg-slate-50 transition duration-200">
                                    <td class="font-sans font-medium text-slate-800">{{ $label }}</td>
                                    
                                    <td class="text-right text-slate-600 count-up" data-value="{{ $valPerolehan }}">0</td>
                                    <td class="text-right text-minus font-medium">
                                        @if($valPenyusutan > 0)
                                            (<span class="count-up" data-value="{{ $valPenyusutan }}">0</span>)
                                        @else
                                            0
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-100 font-mono divide-y divide-slate-100 border-t border-slate-300">
                             <tr>
                                <td class="font-sans font-bold text-slate-900 uppercase">TOTAL KESELURUHAN</td>
                                <td class="text-right text-slate-900 font-bold count-up text-base" data-value="{{ $calcTotalPerolehan }}">0</td>
                                <td class="text-right text-minus font-bold text-base">
                                     @if($calcTotalPenyusutan > 0)
                                        (<span class="count-up" data-value="{{ $calcTotalPenyusutan }}">0</span>)
                                     @else
                                        0
                                     @endif
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-10 hover-card">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Riwayat Input Data Neraca
                    </h3>
                </div>
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-white border-b border-slate-200 text-slate-600">
                            <tr>
                                <th class="px-6 py-3 font-semibold text-center">Tahun</th>
                                <th class="px-6 py-3 font-semibold text-right">Total Perolehan (Rp)</th>
                                <th class="px-6 py-3 font-semibold text-right">Total Penyusutan (Rp)</th>
                                <th class="px-6 py-3 font-semibold text-center w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($riwayatNeracas ?? [] as $history)
                            @php
                                $rowPerolehan = $history->perolehan_peralatan_mesin + $history->perolehan_gedung_bangunan + $history->perolehan_jalan_jembatan + $history->perolehan_irigasi + $history->perolehan_jaringan + $history->perolehan_aset_lainnya + $history->perolehan_software + $history->perolehan_lisensi;
                                $rowPenyusutan = $history->penyusutan_peralatan_mesin + $history->penyusutan_gedung_bangunan + $history->penyusutan_jalan_jembatan + $history->penyusutan_irigasi + $history->penyusutan_jaringan + $history->penyusutan_aset_lainnya + $history->penyusutan_software + $history->penyusutan_lisensi;
                            @endphp
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-3 text-center font-bold text-slate-600 bg-slate-50">{{ $history->tahun }}</td>
                                <td class="px-6 py-3 text-right font-mono text-blue-600 font-medium">{{ number_format($rowPerolehan, 0, ',', '.') }}</td>
                                <td class="px-6 py-3 text-right font-mono text-red-500 font-medium">({{ number_format($rowPenyusutan, 0, ',', '.') }})</td>
                                <td class="px-6 py-3 text-center">
                                    <div class="flex justify-center gap-2">
                                        <button onclick="editNeraca({{ json_encode($history) }})" class="bg-amber-100 text-amber-600 hover:bg-amber-200 px-3 py-1.5 rounded text-xs font-bold transition">Edit</button>
                                        <button onclick="deleteNeraca({{ $history->id }})" class="bg-red-100 text-red-600 hover:bg-red-200 px-3 py-1.5 rounded text-xs font-bold transition">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-400 italic text-sm">
                                    Belum ada data riwayat neraca yang diinput. Silakan tambah data baru.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <div id="modalNeracaCRUD" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden px-4 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl overflow-hidden transform scale-95 transition-transform duration-300 relative max-h-[90vh] flex flex-col" id="modalBox">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-white">
                <div>
                    <h2 id="modalTitle" class="text-xl font-bold text-slate-800 flex items-center gap-2">Tambah Data Neraca BMN</h2>
                    <p class="text-xs text-slate-500 mt-1">Masukkan Nilai Perolehan & Penyusutan/Amortisasi</p>
                </div>
                <button type="button" onclick="closeNeracaModal()" class="text-slate-400 hover:text-red-500 text-3xl transition">&times;</button>
            </div>
            
            <form id="formNeraca" action="{{ route('neraca.store') ?? '#' }}" method="POST" class="p-6 overflow-y-auto custom-scrollbar flex-1 bg-slate-50/50">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                
                <div class="mb-6">
                    <label class="block text-xs font-bold text-slate-600 mb-1">Tahun Laporan *</label>
                    <input type="number" name="tahun" id="n_tahun" value="{{ date('Y') }}" required class="w-full border border-slate-300 rounded-lg p-2.5 text-sm outline-none focus:border-blue-500 shadow-sm transition">
                </div>

                <div class="bg-white rounded-xl border border-slate-200 p-5 mb-4 shadow-sm hover-card">
                    <h4 class="text-sm font-bold text-slate-700 mb-4 border-b border-slate-100 pb-2">Rincian Nilai Aset</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                        @php
                            $inputs = [
                                ['id' => 'peralatan_mesin', 'label' => 'Peralatan dan Mesin'],
                                ['id' => 'gedung_bangunan', 'label' => 'Gedung dan Bangunan'],
                                ['id' => 'jalan_jembatan', 'label' => 'Jalan dan Jembatan'],
                                ['id' => 'irigasi', 'label' => 'Irigasi'],
                                ['id' => 'jaringan', 'label' => 'Jaringan'],
                                ['id' => 'aset_lainnya', 'label' => 'Aset Tetap Lainnya'],
                                ['id' => 'software', 'label' => 'Software', 'amortisasi' => true],
                                ['id' => 'lisensi', 'label' => 'Lisensi', 'amortisasi' => true],
                            ];
                        @endphp
                        @foreach($inputs as $input)
                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100 hover:border-blue-300 transition duration-300">
                            <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-2">{{ $input['label'] }}</label>
                            <div class="flex gap-2">
                                <div class="w-1/2 relative">
                                    <span class="absolute left-2 top-2 text-xs text-slate-400 font-bold">Rp</span>
                                    <input type="text" name="perolehan_{{ $input['id'] }}" id="p_perolehan_{{ $input['id'] }}" placeholder="Perolehan" class="w-full border border-slate-300 rounded p-2 pl-7 text-sm font-mono focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition" oninput="formatRupiah(this)">
                                </div>
                                <div class="w-1/2 relative">
                                    <span class="absolute left-2 top-2 text-xs text-red-400 font-bold">Rp</span>
                                    <input type="text" name="penyusutan_{{ $input['id'] }}" id="p_penyusutan_{{ $input['id'] }}" 
                                           placeholder="{{ isset($input['amortisasi']) ? 'Amortisasi' : 'Penyusutan' }}" 
                                           class="w-full border border-red-200 bg-red-50/50 rounded p-2 pl-7 text-sm font-mono text-red-600 focus:border-red-500 focus:ring-1 focus:ring-red-500 outline-none transition" oninput="formatRupiah(this)">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 pt-4 sticky bottom-0">
                    <button type="submit" id="btnSubmitModal" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-lg shadow-lg hover:shadow-blue-500/30 transition transform active:scale-[0.98]">Simpan Data Neraca</button>
                </div>
            </form>
        </div>
    </div>

    <form id="formCetakPdf" action="{{ route('neraca.cetak') }}" method="POST" target="_blank" style="display:none;">
        @csrf
        <input type="hidden" name="chart_image" id="chart_image_input">
    </form>

    <form id="formDelete" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        function cetakDenganGrafik() {
            const chartCanvas = document.getElementById('neracaChart');
            
            // CEK DULU: Kalau kanvas tidak ada (karena data 0 / disembunyikan), langsung cetak tanpa grafik
            if (!chartCanvas) {
                document.getElementById('formCetakPdf').submit();
                return;
            }

            const tmpCanvas = document.createElement('canvas');
            tmpCanvas.width = chartCanvas.width;
            tmpCanvas.height = chartCanvas.height;
            const ctx = tmpCanvas.getContext('2d');
            ctx.fillStyle = 'white';
            ctx.fillRect(0, 0, tmpCanvas.width, tmpCanvas.height);
            ctx.drawImage(chartCanvas, 0, 0);

            const chartBase64 = tmpCanvas.toDataURL('image/png');
            
            document.getElementById('chart_image_input').value = chartBase64;
            document.getElementById('formCetakPdf').submit();
        }

        function animateNumberCounters() {
            const counters = document.querySelectorAll('.count-up');
            const speed = 100; 

            counters.forEach(counter => {
                const target = +counter.getAttribute('data-value');
                if (target === 0) return; 

                const updateCount = () => {
                    const current = +counter.innerText.replace(/\./g, '');
                    const increment = target / speed;

                    if (current < target) {
                        let nextValue = Math.ceil(current + increment);
                        if (nextValue > target) nextValue = target; 
                        
                        counter.innerText = nextValue.toLocaleString('id-ID');
                        requestAnimationFrame(updateCount); 
                    } else {
                        counter.innerText = target.toLocaleString('id-ID'); 
                    }
                };

                updateCount();
            });
        }

        // =========================================================
        // SENSOR GRAFIK: HANYA GAMBAR JIKA DATA TIDAK KOSONG
        // =========================================================
        @if(!$isDataEmpty)
            const ctx = document.getElementById('neracaChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [
                        {
                            label: 'Nilai Perolehan (Rp)',
                            data: {!! json_encode($chartPerolehan) !!},
                            backgroundColor: 'rgba(22, 163, 74, 0.2)', // Hijau Pastel
                            borderColor: 'rgba(22, 163, 74, 1)',       // Hijau Solid
                            borderWidth: 2,
                            borderRadius: 4,
                            barPercentage: 0.8,
                            categoryPercentage: 0.8,
                            minBarLength: 20
                        },
                        {
                            label: 'Akumulasi Penyusutan (Rp)',
                            data: {!! json_encode($chartPenyusutan) !!},
                            backgroundColor: 'rgba(220, 38, 38, 0.2)', // Merah Pastel
                            borderColor: 'rgba(220, 38, 38, 1)',       // Merah Solid
                            borderWidth: 2,
                            borderRadius: 4,
                            barPercentage: 0.8,
                            categoryPercentage: 0.8,
                            minBarLength: 20
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 500, 
                        easing: 'easeOutQuart',
                        delay: function(context) {
                            if (context.type !== 'data' || context.mode !== 'default') {
                                return 0;
                            }
                            let urutanAntrean = (context.dataIndex * 2) + context.datasetIndex;
                            return urutanAntrean * 300; 
                        }
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                callback: function(value) {
                                    if (value >= 1000000000) return (value / 1000000000).toFixed(1) + ' Miliar';
                                    if (value >= 1000000) return (value / 1000000).toFixed(1) + ' Juta';
                                    return value.toLocaleString('id-ID');
                                }
                            }
                        },
                        x: { grid: { display: false } }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { usePointStyle: true, boxWidth: 8, padding: 20, font: { family: 'Inter', weight: 'bold' } }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleFont: { size: 13, family: 'Inter' },
                            bodyFont: { size: 13, family: 'Inter' },
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': Rp ' + context.raw.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        @endif
        // =========================================================

        function openNeracaModal() { 
            const modal = document.getElementById('modalNeracaCRUD');
            const box = document.getElementById('modalBox');

            document.getElementById('modalTitle').innerText = 'Tambah Data Neraca BMN';
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('formNeraca').action = "{{ route('neraca.store') ?? '#' }}";
            document.getElementById('btnSubmitModal').innerText = 'Simpan Data Baru';
            document.getElementById('formNeraca').reset(); 
            
            modal.classList.remove('hidden'); 
            
            setTimeout(() => {
                modal.classList.add('opacity-100');
                box.classList.remove('scale-95');
                box.classList.add('scale-100');
            }, 10);
        }
        
        function closeNeracaModal() { 
            const modal = document.getElementById('modalNeracaCRUD');
            const box = document.getElementById('modalBox');

            box.classList.remove('scale-100');
            box.classList.add('scale-95');
            modal.classList.remove('opacity-100');
            
            setTimeout(() => {
                modal.classList.add('hidden'); 
            }, 300); 
        }

        function editNeraca(data) {
            document.getElementById('modalTitle').innerText = 'Edit Data Neraca BMN';
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('formNeraca').action = `/neraca/${data.id}`;
            document.getElementById('btnSubmitModal').innerText = 'Update Data';

            document.getElementById('n_tahun').value = data.tahun;

            const categories = [
                'peralatan_mesin', 'gedung_bangunan', 'jalan_jembatan', 
                'irigasi', 'jaringan', 'aset_lainnya', 'software', 'lisensi'
            ];
            
            categories.forEach(cat => {
                let perolehanInput = document.getElementById('p_perolehan_' + cat);
                let penyusutanInput = document.getElementById('p_penyusutan_' + cat);
                
                if(perolehanInput && data['perolehan_' + cat]) {
                    perolehanInput.value = data['perolehan_' + cat];
                    formatRupiah(perolehanInput);
                }
                if(penyusutanInput && data['penyusutan_' + cat]) {
                    penyusutanInput.value = data['penyusutan_' + cat];
                    formatRupiah(penyusutanInput);
                }
            });

            const modal = document.getElementById('modalNeracaCRUD');
            const box = document.getElementById('modalBox');
            modal.classList.remove('hidden'); 
            setTimeout(() => {
                modal.classList.add('opacity-100');
                box.classList.remove('scale-95');
                box.classList.add('scale-100');
            }, 10);
        }

        function deleteNeraca(id) {
            Swal.fire({
                title: 'Hapus Laporan Ini?',
                text: "Data neraca yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.getElementById('formDelete');
                    form.action = `/neraca/${id}`;
                    form.submit();
                }
            })
        }

        function formatRupiah(element) {
            let angka = element.value.replace(/[^,\d]/g, '').toString();
            let split = angka.split(',');
            let sisa = split[0].length % 3;
            let rupiah = split[0].substr(0, sisa);
            let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            element.value = rupiah;
        }

        const Toast = Swal.mixin({
            toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true
        });

        @if(session('success'))
            Toast.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}" });
        @endif
        
        @if($errors->any())
            Toast.fire({ icon: 'error', title: 'Gagal!', text: "Terjadi kesalahan saat menyimpan data." });
        @endif

        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            preloader.classList.add('hidden-preloader');
            setTimeout(() => { 
                preloader.style.display = 'none'; 
                animateNumberCounters();
            }, 500);
        });
    </script>
</body>
</html>

