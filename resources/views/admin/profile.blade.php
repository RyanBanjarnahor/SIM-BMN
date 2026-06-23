<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Satuan Kerja - SIM BMN</title>
    <link rel="icon" type="image/png" href="{{ asset('img/biro.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        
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

        .bg-pattern {
            background-color: #1d4ed8;
            background-image: radial-gradient(#3b82f6 1px, transparent 1px);
            background-size: 20px 20px;
        }
        .animate-fade-in { animation: fadeIn 0.3s ease-out; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
        
        input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }

        .custom-toast-ui { background-color: #e8f5e9 !important; border-radius: 4px !important; box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important; padding: 16px 20px !important; border: 1px solid #c8e6c9 !important; display: flex !important; align-items: flex-start !important; }
        .custom-toast-ui .swal2-title { color: #1b5e20 !important; font-size: 16px !important; font-weight: 700 !important; margin: 0 0 4px 0 !important; text-align: left !important; }
        .custom-toast-ui .swal2-html-container { color: #2e7d32 !important; font-size: 14px !important; margin: 0 !important; text-align: left !important; font-weight: 500 !important; }
        .custom-toast-ui .swal2-timer-progress-bar { background-color: #81c784 !important; height: 3px !important; }
        .custom-toast-ui .swal2-icon { border: none !important; margin: 0 16px 0 0 !important; width: 28px !important; height: 28px !important; align-self: flex-start !important; }
        
        .custom-toast-error { background-color: #fee2e2 !important; border-radius: 4px !important; box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important; padding: 16px 20px !important; border: 1px solid #fecaca !important; display: flex !important; align-items: flex-start !important; }
        .custom-toast-error .swal2-title { color: #991b1b !important; font-size: 16px !important; font-weight: 700 !important; margin: 0 0 4px 0 !important; text-align: left !important; }
        .custom-toast-error .swal2-html-container { color: #b91c1c !important; font-size: 14px !important; margin: 0 !important; text-align: left !important; font-weight: 500 !important; }
        .custom-toast-error .swal2-timer-progress-bar { background-color: #f87171 !important; height: 3px !important; }
        .custom-toast-error .swal2-icon { border: none !important; margin: 0 16px 0 0 !important; width: 28px !important; height: 28px !important; align-self: flex-start !important; }

        /* Styling Peta */
        #indonesia-map { height: 450px; width: 100%; border-radius: 12px; z-index: 10; }
        .leaflet-popup-content-wrapper { border-radius: 12px; box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1); }
        .leaflet-popup-content { margin: 12px; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div id="preloader">
        <div class="flex flex-col items-center gap-4">
            <div class="spinner"></div>
            <p class="text-slate-500 text-sm font-medium animate-pulse">Memuat Profil Satker...</p>
        </div>
    </div>

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col z-20">
            <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800 gap-3">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-8 w-auto object-contain">
                <span class="font-bold text-lg tracking-tight">SIM BMN</span>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white group' }}">
                    <svg class="h-5 w-5 transition-colors {{ request()->routeIs('dashboard') ? 'text-white' : 'group-hover:text-blue-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('profile.index') ? 'bg-blue-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white group' }}">
                    <svg class="h-5 w-5 transition-colors {{ request()->routeIs('profile.index') ? 'text-white' : 'group-hover:text-yellow-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    <span class="font-medium">Profile Satuan Kerja</span>
                </a>
                <a href="{{ route('neraca.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('neraca.index') ? 'bg-blue-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white group' }}">
                    <svg class="h-5 w-5 transition-colors {{ request()->routeIs('neraca.index') ? 'text-white' : 'group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <span class="font-medium">Neraca BMN</span>
                </a>
                 <a href="{{ route('pelaporan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('pelaporan.index') ? 'bg-blue-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white group' }}">
                    <svg class="h-5 w-5 transition-colors {{ request()->routeIs('pelaporan.index') ? 'text-white' : 'group-hover:text-blue-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <span class="font-medium">Pelaporan Barang</span>
                </a>
                <a href="{{ route('temuan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('temuan.index') ? 'bg-blue-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white group' }}">
                    <svg class="h-5 w-5 transition-colors {{ request()->routeIs('temuan.index') ? 'text-white' : 'group-hover:text-red-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <span class="font-medium">Data Temuan BMN</span>
                </a>
                <a href="{{ route('layanan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->routeIs('layanan.index') ? 'bg-blue-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white group' }}">
                    <svg class="h-5 w-5 transition-colors {{ request()->routeIs('layanan.index') ? 'text-white' : 'group-hover:text-purple-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="font-medium">Info Layanan</span>
                </a>
            </nav>

            <div class="p-4 border-t border-slate-800 bg-slate-950/50">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="h-9 w-9 rounded-full bg-slate-700 flex-shrink-0 flex items-center justify-center overflow-hidden border border-slate-600">
                        <img src="{{ asset('img/admin.png') }}" alt="User Icon" class="h-full w-full object-cover">
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name ?? 'Superadmin Utama' }}</p>
                        <p class="text-[10px] text-blue-400 uppercase tracking-widest font-bold truncate">SUPERADMIN</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 md:p-8">
            
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-8 animate-fade-in">
                <div class="h-32 bg-pattern w-full relative border-b border-blue-800/20"></div>
                <div class="px-8 pb-8">
                    <div class="flex flex-col md:flex-row justify-between items-end -mt-12 relative z-10">
                        <div class="flex items-end gap-6">
                            <div class="w-28 h-28 bg-white rounded-2xl shadow-md p-3 flex items-center justify-center border border-slate-100 flex-shrink-0">
                                <img src="{{ asset('img/biro.png') }}" alt="Logo Satker" class="h-20 w-20 object-contain">
                            </div>
                            
                            <div class="mt-6 translate-y-6"> 
                                <h1 class="text-2xl font-bold text-slate-900 leading-tight">{{ $profile->nama_satker ?? 'Biro Keuangan & Aset' }}</h1>
                                <p class="text-slate-500 text-sm mt-1">Kementerian Dalam Negeri Republik Indonesia</p>
                            </div>
                        </div>
                        <div class="mb-4 hidden md:block">
                            <span class="bg-green-50 text-green-600 text-[10px] font-bold px-3 py-1.5 rounded-full border border-green-200 uppercase tracking-wider flex items-center gap-1">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> SATKER AKTIF
                            </span>
                        </div>
                    </div>

                    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-8 border-t border-slate-100 pt-6">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">KODE SATKER</p>
                            <p class="text-lg font-bold text-slate-800 font-mono">{{ $profile->kode_satker ?? '02.01.05' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">ALAMAT KANTOR</p>
                            <p class="text-sm font-medium text-slate-700 leading-relaxed">{{ $profile->alamat ?? 'Jl. Medan Merdeka Utara No. 7, Jakarta Pusat, DKI Jakarta' }}</p>
                        </div>
                        <div class="text-right flex flex-col justify-end">
                             <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">PENANGGUNG JAWAB</p>
                             <div class="flex items-center justify-end gap-2">
                                <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-600">KB</div>
                                <span class="text-sm font-bold text-slate-700">Kepala Biro</span>
                             </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 mb-8 animate-fade-in">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Peta Sebaran Satuan Kerja
                    </h2>
                    <span class="text-xs font-medium bg-blue-50 text-blue-600 px-3 py-1 rounded-full border border-blue-100">Live Map Indonesia</span>
                </div>
                <div id="indonesia-map"></div>
            </div>

            @php
                $imgMap = [
                    'SETJEN' => 'kemendagri.png',
                    'ITJEN' => 'itjen.jpeg',
                    'POLPUM' => 'kemendagri.png',
                    'BINA ADWIL' => 'kemendagri.png',
                    'OTDA' => 'kemendagri.png',
                    'BINA PEMDES' => 'bina pemda.jpg',
                    'DUKCAPIL' => 'capil.jpg',
                    'DKPP' => 'dkpp.jpg',
                    'BPSDM' => 'bpsdm.jpg',
                    'BSKDN' => 'kemendagri.png',
                    'BANGDA' => 'kemendagri.png',
                    'KEUDA' => 'keuda.jpg',
                    'IPDN PUSAT' => 'ipdn_jatinangor.jpg',
                    'IPDN JKT' => 'ipdn_jakarta.png',
                    'IPDN SULUT' => 'ipdn_sulut.png',
                    'IPDN SULSEL' => 'ipdn_sulsel.jpg',
                    'IPDN SUMBAR' => 'ipdn_sumbar.jpg',
                    'IPDN KALBAR' => 'ipdn_kalbar.jpeg',
                    'IPDN NTB' => 'ipdn_ntb.jpeg',
                    'IPDN PAPUA' => 'ipdn_papua.jpg',
                    'BALAI DIY' => 'balai_yogyakarta.jpg',
                    'BALAI MALANG' => 'balai_malang.jpg',
                    'BALAI LAMPUNG' => 'kemendagri.png',
                    'PPSDM DIY' => 'ppsdm_yogya.png',
                    'PPSDM MKS' => 'kemendagri.png',
                    'PPSDM BDG' => 'ppsdm_bandung.jpg',
                    'PPSDM BKT' => 'kemendagri.png',
                    'DAMKAR' => 'kemendagri.png',
                ];

                // GENERATOR DATA DUMMY (Jika Database Kosong)
                if(!isset($satkers) || count($satkers) == 0) {
                    $satkers = collect();
                    $urut = 1;
                    foreach($imgMap as $singkatan => $foto) {
                        $satkers->push((object)[
                            'id' => $urut,
                            'nama' => 'Bagian ' . $singkatan,
                            'singkatan' => $singkatan,
                            'kode_satker' => '02.01.' . str_pad($urut, 2, '0', STR_PAD_LEFT),
                            'kode_unit' => '02.01.' . str_pad($urut, 2, '0', STR_PAD_LEFT),
                            'lokasi' => 'DKI Jakarta',
                            'tugas_fungsi' => 'Tugas dan fungsi ' . $singkatan . ' masih menggunakan data dummy untuk keperluan testing tampilan.',
                            'latitude' => null,
                            'longitude' => null,
                            'neraca' => null
                        ]);
                        $urut++;
                    }
                }
            @endphp
            
            <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                <div class="flex items-center gap-2">
                    <h2 class="text-lg font-bold text-slate-800">Daftar Satuan Kerja</h2>
                    <span id="totalUnit" class="bg-slate-200 text-slate-600 text-xs font-bold px-2 py-0.5 rounded-full border border-slate-300">Total: {{ count($satkers) }} Unit</span>
                </div>
                <div class="flex gap-2 w-full sm:w-auto">
                    @if(auth()->check() && auth()->user()->role === 'superadmin')
                    <button onclick="openAddModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Satker
                    </button>
                    @endif
                    <div class="relative w-full sm:w-64">
                        <input type="text" id="searchInput" placeholder="Cari nama satker..." class="w-full pl-9 pr-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                        <svg class="w-4 h-4 absolute left-3 top-2.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <select id="sortSelect" class="border border-slate-300 rounded-lg text-sm px-3 py-2 bg-white text-slate-600 outline-none shadow-sm cursor-pointer hover:border-blue-400 transition">
                        <option value="default">Urutan Bawaan</option>
                        <option value="az">Nama (A-Z)</option>
                    </select>
                </div>
            </div>

            <div id="satkerContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 pb-10">
                @forelse($satkers as $index => $satker)
                
                @php
                    $kunci = strtoupper($satker->singkatan ?? ''); 
                    $foto = $imgMap[$kunci] ?? 'kemendagri.png';
                    $urut = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                    
                    $kodeUnitAktif = $satker->kode_unit ?? ('02.01.' . $urut);
                    
                    // Tarik data Neraca secara dinamis
                    $dataNeracaProfile = \App\Models\Neraca::where('kode_satker', $kodeUnitAktif)
                                                           ->latest('tahun')
                                                           ->first();
                @endphp

                <div class="satker-card bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-lg hover:-translate-y-1 transition duration-300 group flex flex-col h-full relative" data-nama="{{ $satker->nama }}">
                    
                    @if(auth()->check() && auth()->user()->role === 'superadmin')
                    <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity z-20">
                        <button onclick="editSatker({{ $satker->id }})" class="bg-amber-500 text-white p-1.5 rounded-lg shadow-md hover:bg-amber-600 transition"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2.5"/></svg></button>
                        <button onclick="confirmDelete({{ $satker->id }}, '{{ addslashes($satker->nama) }}')" class="bg-red-500 text-white p-1.5 rounded-lg shadow-md hover:bg-red-600 transition"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2.5"/></svg></button>
                    </div>
                    @endif

                    <div class="h-28 bg-slate-50 flex items-center justify-center relative overflow-hidden border-b border-slate-100">
                        <img src="{{ asset('img/logo.png') }}" class="absolute opacity-5 w-40 h-40 scale-150 grayscale" alt="Background">
                        <img src="{{ asset('img/' . $foto) }}" onerror="this.src='{{ asset('img/kemendagri.png') }}'" class="h-16 w-auto object-contain z-10 relative drop-shadow-sm" alt="{{ $satker->nama }}">
                        
                        @if($satker->singkatan) 
                            <span class="absolute bottom-2 left-2 bg-blue-600 text-white text-[9px] font-bold px-2 py-0.5 rounded shadow-sm z-10">{{ $satker->singkatan }}</span> 
                        @endif
                    </div>

                    <div class="p-5 flex flex-col flex-1">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-[9px] font-mono text-slate-400 uppercase tracking-wide">KODE UNIT</span>
                            <span class="text-[10px] font-mono font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded">{{ $kodeUnitAktif }}</span>
                        </div>
                        <h3 class="satker-name font-bold text-slate-800 text-sm mb-3 line-clamp-2 h-10 leading-snug">{{ $satker->nama }}</h3>
                        
                        <div class="mb-4 p-3 bg-blue-50 rounded border border-blue-100 text-center">
                            <p class="text-[10px] text-slate-500 font-bold uppercase mb-1">TOTAL ASET BMN</p>
                            <p class="text-sm font-bold text-blue-700 font-mono">
                                @if($dataNeracaProfile && $dataNeracaProfile->total_nilai_neraca > 0)
                                    Rp {{ number_format($dataNeracaProfile->total_nilai_neraca, 0, ',', '.') }}
                                @elseif(isset($satker->neraca) && $satker->neraca->total_nilai_neraca > 0)
                                    Rp {{ number_format($satker->neraca->total_nilai_neraca, 0, ',', '.') }}
                                @else
                                    <span class="text-slate-400 italic font-normal text-xs">Belum Input Data</span>
                                @endif
                            </p>
                        </div>

                        <div class="mt-auto flex gap-2">
                            <button onclick="openNeracaModal('{{ $kodeUnitAktif }}', '{{ addslashes($satker->nama) }}', '{{ $urut }}')" class="flex-1 py-2 bg-blue-600 text-white text-xs font-bold rounded text-center hover:bg-blue-700 transition shadow-sm flex items-center justify-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                Update Data
                            </button>
                            <button onclick="showCombinedDetail('{{ addslashes($satker->nama) }}', '{{ $kodeUnitAktif }}', '{{ addslashes($satker->tugas_fungsi ?? '') }}', '{{ addslashes($satker->lokasi ?? '') }}', '{{ addslashes($satker->singkatan ?? '') }}', '{{ $urut }}')" class="px-3 py-2 bg-white border border-slate-200 rounded text-slate-500 hover:bg-slate-50 hover:text-blue-600 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full flex flex-col items-center justify-center py-16 px-4 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50">
                    <p class="text-sm text-slate-500">Data Satuan Kerja Kosong.</p>
                </div>
                @endforelse
            </div>
        </main>
    </div>

    <div id="modalNeraca" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden px-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl overflow-hidden animate-fade-in relative max-h-[95vh] flex flex-col">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-white">
                <div>
                    <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2"><span class="text-blue-600 text-2xl">+</span> Tambah Data Statistik</h2>
                    <p class="text-xs text-slate-500 mt-1" id="labelSatkerNeraca">Satker: -</p>
                </div>
                <button onclick="closeNeracaModal()" class="text-slate-400 hover:text-red-500 text-3xl transition">&times;</button>
            </div>
            <form action="{{ route('neraca.store_profile') ?? '#' }}" method="POST" class="p-8 overflow-y-auto custom-scrollbar flex-1">
                @csrf
                <input type="hidden" name="kode_satker" id="inputKodeSatker">
                <h3 class="text-xs font-bold text-slate-500 uppercase mb-4 tracking-wider border-b pb-2">DATA UTAMA</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div><label class="block text-xs font-bold text-red-500 mb-1">Tahun *</label><input type="number" name="tahun" id="neraca_tahun" value="{{ date('Y') }}" class="w-full bg-blue-50/50 border border-blue-100 rounded-lg p-3 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none"></div>
                    <div><label class="block text-xs font-bold text-green-600 mb-1">Total Nilai Neraca *</label><input type="text" name="total_nilai_neraca" id="neraca_total" class="w-full bg-blue-50/50 border border-blue-100 rounded-lg p-3 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none"></div>
                    <div><label class="block text-xs font-bold text-red-500 mb-1">Total Penyusutan *</label><input type="text" name="total_penyusutan" id="neraca_penyusutan" class="w-full bg-blue-50/50 border border-blue-100 rounded-lg p-3 font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none"></div>
                </div>
                <h3 class="text-xs font-bold text-slate-500 uppercase mb-4 tracking-wider border-b pb-2">DETAIL KOMPONEN ASET</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-5">
                    @foreach([
                        ['name' => 'persediaan', 'label' => 'Persediaan', 'color' => 'text-blue-500'],
                        ['name' => 'tanah', 'label' => 'Tanah', 'color' => 'text-orange-500'],
                        ['name' => 'peralatan_mesin', 'label' => 'Peralatan & Mesin', 'color' => 'text-purple-500'],
                        ['name' => 'gedung_bangunan', 'label' => 'Gedung & Bangunan', 'color' => 'text-pink-500'],
                        ['name' => 'jalan_irigasi', 'label' => 'Jalan, Irigasi & Jaringan', 'color' => 'text-orange-500'],
                        ['name' => 'aset_tetap_renovasi', 'label' => 'Aset Tetap Renovasi', 'color' => 'text-teal-500'],
                        ['name' => 'aset_tetap_lainnya', 'label' => 'Aset Tetap Lainnya', 'color' => 'text-green-600'],
                        ['name' => 'kdp', 'label' => 'KDP (Konstruksi Dalam Pengerjaan)', 'color' => 'text-cyan-500'],
                        ['name' => 'aset_tak_berwujud', 'label' => 'Aset Tak Berwujud', 'color' => 'text-slate-600'],
                    ] as $field)
                    <div><label class="block text-xs font-bold {{ $field['color'] }} mb-1">{{ $field['label'] }}</label><input type="text" name="{{ $field['name'] }}" id="neraca_{{ $field['name'] }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm focus:bg-white focus:ring-2 focus:ring-blue-200 outline-none"></div>
                    @endforeach
                </div>
                <div class="mt-8 pt-4 border-t border-slate-100 sticky bottom-0 bg-white">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-lg shadow-lg hover:shadow-blue-500/30 transition transform active:scale-[0.98]">Simpan Data Baru</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalDetail" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden px-4 animate-fade-in">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl relative overflow-hidden flex flex-col">
            <div class="h-32 bg-slate-900 relative flex-shrink-0">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=800&q=80" alt="Office" class="w-full h-full object-cover opacity-30">
                <button onclick="closeModal()" class="absolute top-4 right-4 bg-white/10 hover:bg-white/30 text-white rounded-full p-1.5 transition backdrop-blur-sm"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                <div class="absolute bottom-4 left-6"><span id="m_singkatan" class="bg-blue-600 text-white text-[10px] font-bold px-2 py-0.5 rounded mb-1 inline-block shadow-sm">UNIT</span><h2 id="m_nama" class="text-2xl font-bold text-white leading-tight drop-shadow-md">Nama Satker</h2></div>
            </div>
            <div class="flex-1 p-0">
                <div class="flex flex-col lg:flex-row h-full">
                    <div class="w-full lg:w-1/3 p-6 border-b lg:border-b-0 lg:border-r border-slate-100 bg-slate-50/50 flex flex-col gap-6">
                        <div><p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">KODE UNIT KERJA</p><span id="m_kode" class="bg-white text-slate-700 font-mono text-sm px-2 py-1 rounded border border-slate-200 shadow-sm">00</span></div>
                        <div><p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">TUGAS & FUNGSI</p><p id="m_tugas" class="text-sm text-slate-600 leading-relaxed text-justify bg-white p-3 rounded-lg border border-slate-200 shadow-sm">-</p></div>
                        <div><p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">LOKASI KANTOR</p><div class="flex items-start gap-2 bg-white p-3 rounded-lg border border-slate-200 shadow-sm"><svg class="w-4 h-4 text-red-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg><p id="m_lokasi" class="text-xs font-medium text-slate-700">-</p></div></div>
                        
                        <div class="flex flex-col gap-3 mt-auto">
                            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm relative overflow-hidden group hover:border-emerald-300 transition">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-6 h-6 rounded-md bg-emerald-100 text-emerald-600 flex items-center justify-center z-10">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <p class="text-xs font-bold text-slate-600 uppercase tracking-wider z-10">Total Neraca</p>
                                </div>
                                <p id="m_total_neraca" class="text-xl font-mono font-bold text-emerald-600 z-10 relative">Rp 0</p>
                                <div class="absolute -right-4 -bottom-4 text-emerald-500 opacity-10 group-hover:opacity-20 transition-opacity duration-500">
                                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.31-8.86c-1.77-.45-2.34-.94-2.34-1.67 0-.84.79-1.43 2.1-1.43 1.38 0 1.9.66 1.94 1.64h1.71c-.05-1.34-.87-2.57-2.49-2.97V5H10.9v1.69c-1.51.32-2.72 1.3-2.72 2.81 0 1.79 1.49 2.69 3.66 3.21 1.95.46 2.34 1.15 2.34 1.87 0 .53-.39 1.39-2.1 1.39-1.6 0-2.23-.72-2.32-1.64H8.04c.1 1.7 1.36 2.66 2.86 2.97V19h2.34v-1.67c1.52-.29 2.72-1.16 2.73-2.77-.01-2.2-1.9-2.96-3.66-3.42z"/></svg>
                                </div>
                            </div>
                            
                            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm relative overflow-hidden group hover:border-red-300 transition">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-6 h-6 rounded-md bg-red-100 text-red-600 flex items-center justify-center z-10">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                                    </div>
                                    <p class="text-xs font-bold text-slate-600 uppercase tracking-wider z-10">Penyusutan</p>
                                </div>
                                <p id="m_total_penyusutan" class="text-xl font-mono font-bold text-red-600 z-10 relative">Rp 0</p>
                                <div class="absolute -right-4 -bottom-4 text-red-500 opacity-10 group-hover:opacity-20 transition-opacity duration-500">
                                    <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M16.59 7.58L10 14.17l-3.59-3.58L5 12l5 5 8-8zM12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"/></svg>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="w-full lg:w-2/3 p-0 flex flex-col">
                        <div class="bg-slate-800 text-white px-6 py-3 flex justify-between items-center sticky top-0 z-10 flex-shrink-0"><h3 class="font-bold text-xs uppercase tracking-wider">URAIAN AKUN ASET</h3><span class="font-bold text-xs uppercase tracking-wider">NILAI RUPIAH</span></div>
                        <div id="neracaTableContent" class="divide-y divide-slate-100 text-sm flex-1 overflow-y-auto custom-scrollbar">
                            <div class="p-8 text-center text-slate-400">Memuat data...</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-4 border-t border-slate-100 bg-white flex justify-end flex-shrink-0"><button onclick="closeModal()" class="px-6 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-lg text-sm transition">Tutup</button></div>
        </div>
    </div>

    <div id="modalAdd" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden px-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden animate-fade-in">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                <h2 class="text-xl font-bold text-slate-800">Tambah Satuan Kerja</h2>
                <button onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600 text-2xl">&times;</button>
            </div>
            <form action="{{ route('satker.store') ?? '#' }}" method="POST" class="p-6 space-y-4">
                @csrf 
                <div><label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Nama Satuan Kerja</label><input type="text" name="nama" required class="w-full border border-slate-300 rounded-lg p-2.5 text-sm"></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Kode Unit</label><input type="text" name="kode_unit" required class="w-full border border-slate-300 rounded-lg p-2.5 text-sm"></div>
                    <div><label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Singkatan</label><input type="text" name="singkatan" class="w-full border border-slate-300 rounded-lg p-2.5 text-sm"></div>
                </div>
                <div><label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Lokasi</label><input type="text" name="lokasi" class="w-full border border-slate-300 rounded-lg p-2.5 text-sm"></div>
                
                <div class="grid grid-cols-2 gap-4 bg-blue-50 p-3 rounded-lg border border-blue-100">
                    <div><label class="block text-xs font-bold text-blue-700 mb-1 uppercase">Latitude</label><input type="text" name="latitude" placeholder="Contoh: -6.1751" class="w-full border border-blue-200 rounded-lg p-2.5 text-sm focus:ring-blue-500"></div>
                    <div><label class="block text-xs font-bold text-blue-700 mb-1 uppercase">Longitude</label><input type="text" name="longitude" placeholder="Contoh: 106.8272" class="w-full border border-blue-200 rounded-lg p-2.5 text-sm focus:ring-blue-500"></div>
                </div>

                <div><label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Tugas & Fungsi</label><textarea name="tugas_fungsi" rows="3" class="w-full border border-slate-300 rounded-lg p-2.5 text-sm"></textarea></div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeAddModal()" class="flex-1 bg-slate-100 text-slate-600 font-bold py-2.5 rounded-lg text-sm">Batal</button>
                    <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-2.5 rounded-lg text-sm">Simpan Satker</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="modalEdit" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden px-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden animate-fade-in">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                <h2 class="text-xl font-bold text-slate-800">Edit Satuan Kerja</h2>
                <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-2xl">&times;</button>
            </div>
            <form id="formEdit" method="POST" class="p-6 space-y-4">
                @csrf 
                @method('PUT') 
                <div><label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Nama Satuan Kerja</label><input type="text" name="nama" id="edit_nama" required class="w-full border border-slate-300 rounded-lg p-2.5 text-sm"></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Kode Unit</label><input type="text" name="kode_unit" id="edit_kode" required class="w-full border border-slate-300 rounded-lg p-2.5 text-sm"></div>
                    <div><label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Singkatan</label><input type="text" name="singkatan" id="edit_singkatan" class="w-full border border-slate-300 rounded-lg p-2.5 text-sm"></div>
                </div>
                <div><label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Lokasi</label><input type="text" name="lokasi" id="edit_lokasi" class="w-full border border-slate-300 rounded-lg p-2.5 text-sm"></div>
                
                <div class="grid grid-cols-2 gap-4 bg-amber-50 p-3 rounded-lg border border-amber-100">
                    <div><label class="block text-xs font-bold text-amber-700 mb-1 uppercase">Latitude</label><input type="text" name="latitude" id="edit_latitude" class="w-full border border-amber-200 rounded-lg p-2.5 text-sm focus:ring-amber-500"></div>
                    <div><label class="block text-xs font-bold text-amber-700 mb-1 uppercase">Longitude</label><input type="text" name="longitude" id="edit_longitude" class="w-full border border-amber-200 rounded-lg p-2.5 text-sm focus:ring-amber-500"></div>
                </div>

                <div><label class="block text-xs font-bold text-slate-500 mb-1 uppercase">Tugas & Fungsi</label><textarea name="tugas_fungsi" id="edit_tugas" rows="3" class="w-full border border-slate-300 rounded-lg p-2.5 text-sm"></textarea></div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeEditModal()" class="flex-1 bg-slate-100 text-slate-600 font-bold py-2.5 rounded-lg text-sm">Batal</button>
                    <button type="submit" class="flex-1 bg-amber-500 text-white font-bold py-2.5 rounded-lg text-sm">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ==========================================
        // LOGIKA LEAFLET.JS (PETA KHUSUS INDONESIA)
        // ==========================================
        var southWest = L.latLng(-11.0, 95.0); 
        var northEast = L.latLng(6.0, 141.0);  
        var bounds = L.latLngBounds(southWest, northEast);

        var map = L.map('indonesia-map', {
            center: [-2.5489, 118.0149],
            zoom: 5,                    
            minZoom: 5,                  
            maxBounds: bounds,           
            maxBoundsViscosity: 1.0      
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 18 
        }).addTo(map);

        @foreach($satkers as $index => $s)
            @php
                $urut = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                $kodeUnitAktif = $s->kode_unit ?? ('02.01.' . $urut);
                
                // KOORDINAT: Ambil dari DB, kalau kosong sebar acak di Indo
                $lat = $s->latitude ?? (mt_rand(-100000, 50000) / 10000); 
                $lng = $s->longitude ?? (mt_rand(960000, 1400000) / 10000);
            @endphp
            
            var marker = L.marker([{{ $lat }}, {{ $lng }}]).addTo(map);
            
            // POP-UP DENGAN TOMBOL EDIT
            marker.bindPopup(`
                <div class="text-center min-w-[160px]">
                    <div class="bg-blue-50 w-10 h-10 rounded-full flex items-center justify-center mx-auto mb-2 border border-blue-100 shadow-sm">
                        <img src="{{ asset('img/biro.png') }}" class="h-6 w-auto">
                    </div>
                    <b class="text-blue-700 text-[13px] block mb-1 leading-tight">{{ $s->nama }}</b>
                    <span class="text-[10px] font-mono bg-slate-100 px-2 py-0.5 rounded text-slate-600 border border-slate-200 block mb-3">{{ $kodeUnitAktif }}</span>
                    
                    <div class="flex flex-col gap-1.5">
                        <button onclick="showCombinedDetail('{{ addslashes($s->nama) }}', '{{ $kodeUnitAktif }}', '{{ addslashes($s->tugas_fungsi ?? '') }}', '{{ addslashes($s->lokasi ?? '') }}', '{{ addslashes($s->singkatan ?? '') }}', '{{ $urut }}')" class="bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-bold px-3 py-1.5 rounded shadow-sm w-full transition flex justify-center items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            Lihat Detail Aset
                        </button>

                        @if(auth()->check() && auth()->user()->role === 'superadmin')
                        <button onclick="editSatker({{ $s->id }})" class="bg-amber-500 hover:bg-amber-600 text-white text-[10px] font-bold px-3 py-1.5 rounded shadow-sm w-full transition flex justify-center items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            Edit Data & Lokasi Maps
                        </button>
                        @endif
                    </div>
                </div>
            `);
        @endforeach
        // ==========================================

        async function showCombinedDetail(nama, kode, tugas, lokasi, singkatan, urutan) {
            document.getElementById('m_nama').innerText = nama;
            document.getElementById('m_kode').innerText = urutan;
            document.getElementById('m_tugas').innerText = tugas || 'Data tugas dan fungsi belum tersedia.';
            document.getElementById('m_lokasi').innerText = lokasi || 'Lokasi belum diatur.';
            document.getElementById('m_singkatan').innerText = singkatan || 'SATKER';
            
            const tableContent = document.getElementById('neracaTableContent');
            tableContent.innerHTML = '<div class="p-8 text-center text-slate-400 italic">Memuat data aset...</div>';
            
            document.getElementById('m_total_neraca').innerText = 'Rp 0';
            document.getElementById('m_total_penyusutan').innerText = 'Rp 0';
            document.getElementById('modalDetail').classList.remove('hidden');
            
            try {
                let response = await fetch(`/profile/neraca-data/${kode}`);
                let data = await response.json();
                
                if (data && data.total_nilai_neraca) {
                    const fmt = (num) => 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
                    
                    document.getElementById('m_total_neraca').innerText = fmt(data.total_nilai_neraca);
                    document.getElementById('m_total_penyusutan').innerText = fmt(data.total_penyusutan);
                    
                    const fields = [
                        ['Persediaan', 'persediaan', 'bg-blue-50 text-blue-500', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>'],
                        ['Tanah', 'tanah', 'bg-amber-50 text-amber-600', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
                        ['Peralatan dan Mesin', 'peralatan_mesin', 'bg-purple-50 text-purple-500', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>'],
                        ['Gedung dan Bangunan', 'gedung_bangunan', 'bg-pink-50 text-pink-500', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>'],
                        ['Jalan, Irigasi dan Jaringan', 'jalan_irigasi', 'bg-orange-50 text-orange-500', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>'],
                        ['Aset Tetap Renovasi', 'aset_tetap_renovasi', 'bg-teal-50 text-teal-500', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/>'],
                        ['Aset Tetap Lainnya', 'aset_tetap_lainnya', 'bg-lime-50 text-lime-500', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>'],
                        ['Konstruksi Dalam Pengerjaan', 'kdp', 'bg-cyan-50 text-cyan-500', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>'],
                        ['Aset Tak Berwujud', 'aset_tak_berwujud', 'bg-slate-100 text-slate-500', '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>']
                    ];
                    
                    let html = '';
                    fields.forEach(item => { 
                        let val = data[item[1]] ? fmt(data[item[1]]) : 'Rp 0'; 
                        html += `
                        <div class="px-6 py-3 flex justify-between items-center hover:bg-slate-50 transition border-b border-slate-50 last:border-0">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg ${item[2]} flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">${item[3]}</svg>
                                </div>
                                <span class="font-medium text-slate-700">${item[0]}</span>
                            </div>
                            <span class="font-mono font-bold text-slate-800">${val}</span>
                        </div>`; 
                    });
                    
                    tableContent.innerHTML = html;
                    
                } else { 
                    tableContent.innerHTML = `<div class="p-10 text-center flex flex-col items-center justify-center text-slate-400"><svg class="w-12 h-12 mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg><p>Belum ada data aset untuk satker ini.</p><p class="text-xs mt-1">Silakan klik tombol "Update Data" di halaman depan.</p></div>`; 
                }
            } catch (e) { 
                tableContent.innerHTML = '<div class="p-8 text-center text-red-400">Gagal memuat data.</div>'; 
            }
        }
        function closeModal() { document.getElementById('modalDetail').classList.add('hidden'); }

        async function openNeracaModal(kodeUnit, namaSatker, urutan) {
            document.getElementById('inputKodeSatker').value = kodeUnit;
            document.getElementById('labelSatkerNeraca').innerText = "Satuan Kerja: " + namaSatker + " (" + urutan + ")";
            document.querySelectorAll('#modalNeraca input[type="text"]').forEach(input => input.value = '');
            document.getElementById('neraca_tahun').value = new Date().getFullYear();
            try {
                let response = await fetch(`/profile/neraca-data/${kodeUnit}`);
                let data = await response.json();
                if (data) {
                    document.getElementById('neraca_tahun').value = data.tahun || '';
                    document.getElementById('neraca_total').value = data.total_nilai_neraca ? Math.floor(data.total_nilai_neraca) : '';
                    document.getElementById('neraca_penyusutan').value = data.total_penyusutan ? Math.floor(data.total_penyusutan) : '';
                    ['persediaan', 'tanah', 'peralatan_mesin', 'gedung_bangunan', 'jalan_irigasi', 'aset_tetap_renovasi', 'aset_tetap_lainnya', 'kdp', 'aset_tak_berwujud'].forEach(field => { document.getElementById('neraca_' + field).value = data[field] ? Math.floor(data[field]) : ''; });
                }
            } catch (e) { console.log("Belum ada data neraca, form kosong."); }
            document.getElementById('modalNeraca').classList.remove('hidden');
        }
        function closeNeracaModal() { document.getElementById('modalNeraca').classList.add('hidden'); }

        const searchInput = document.getElementById('searchInput');
        const sortSelect = document.getElementById('sortSelect');
        const originalCards = Array.from(document.getElementsByClassName('satker-card'));
        
        searchInput.addEventListener('input', function() {
            const searchTerm = searchInput.value.toLowerCase();
            originalCards.forEach(card => { const name = card.dataset.nama.toLowerCase(); if (name.includes(searchTerm)) { card.style.display = "flex"; } else { card.style.display = "none"; } });
            let visibleCount = originalCards.filter(c => c.style.display !== 'none').length;
            document.getElementById('totalUnit').innerText = `Total: ${visibleCount} Unit`;
        });
        
        sortSelect.addEventListener('change', function() {
            let currentCards = Array.from(document.getElementsByClassName('satker-card'));
            if (sortSelect.value === 'az') { currentCards.sort((a, b) => a.dataset.nama.localeCompare(b.dataset.nama)); } 
            else { currentCards = [...originalCards]; }
            const container = document.getElementById('satkerContainer');
            container.innerHTML = '';
            currentCards.forEach(card => container.appendChild(card));
        });

        function openAddModal() { document.getElementById('modalAdd').classList.remove('hidden'); }
        function closeAddModal() { document.getElementById('modalAdd').classList.add('hidden'); }
        
        async function editSatker(id) { 
            try { 
                const response = await fetch(`/profile/satker/${id}/edit`); 
                const data = await response.json(); 
                document.getElementById('edit_nama').value = data.nama; 
                document.getElementById('edit_kode').value = data.kode_unit; 
                document.getElementById('edit_singkatan').value = data.singkatan; 
                document.getElementById('edit_lokasi').value = data.lokasi; 
                document.getElementById('edit_tugas').value = data.tugas_fungsi; 
                
                // DATA KOORDINAT DIMUAT KE MODAL
                document.getElementById('edit_latitude').value = data.latitude || ''; 
                document.getElementById('edit_longitude').value = data.longitude || ''; 

                document.getElementById('formEdit').action = `/profile/satker/${id}`; 
                document.getElementById('modalEdit').classList.remove('hidden'); 
            } catch (error) { 
                Swal.fire('Error', 'Gagal mengambil data satker', 'error'); 
            } 
        }
        function closeEditModal() { document.getElementById('modalEdit').classList.add('hidden'); }
        
        function confirmDelete(id, nama) { 
            Swal.fire({ 
                title: 'Hapus Satuan Kerja?', 
                text: `Apakah Anda yakin ingin menghapus ${nama}?`, 
                icon: 'warning', 
                showCancelButton: true, 
                confirmButtonColor: '#ef4444', 
                cancelButtonColor: '#64748b', 
                confirmButtonText: 'Ya, Hapus!' 
            }).then((result) => { 
                if (result.isConfirmed) { 
                    let form = document.createElement('form'); 
                    form.action = `/profile/satker/${id}`; 
                    form.method = 'POST'; 
                    form.innerHTML = `@csrf @method('DELETE')`; 
                    document.body.appendChild(form); 
                    form.submit(); 
                } 
            }); 
        }

        const Toast = Swal.mixin({
            toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true
        });

        @if(session('success'))
            Toast.fire({
                customClass: { popup: 'custom-toast-ui' },
                iconHtml: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="#16a34a" style="width: 28px; height: 28px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`,
                title: 'Berhasil!',
                text: "{{ session('success') }}"
            });
        @endif

        @if($errors->any())
            Toast.fire({
                customClass: { popup: 'custom-toast-error' },
                iconHtml: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="#dc2626" style="width: 28px; height: 28px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>`,
                title: 'Gagal!',
                html: '<ul class="text-left text-sm mt-1">@foreach($errors->all() as $error)<li>- {{ $error }}</li>@endforeach</ul>'
            });
        @endif

        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            preloader.classList.add('hidden-preloader');
            setTimeout(() => { 
                preloader.style.display = 'none'; 
                // Fix map container rendering issues on hidden tabs/divs
                setTimeout(() => { map.invalidateSize(); }, 200);
            }, 500);
        });
    </script>
</body>
</html>

