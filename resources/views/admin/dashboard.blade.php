<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIM BMN</title>
    
    <link rel="icon" type="image/png" href="{{ asset('img/biro.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hover-card { transition: all 0.3s ease; }
        .hover-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; }
        .animate-fade-in-up { animation: fadeIn 0.5s ease-out forwards; }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        
        #preloader { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: #ffffff; z-index: 9999; display: flex; justify-content: center; align-items: center; transition: opacity 0.5s ease-out, visibility 0.5s ease-out; }
        .spinner { width: 50px; height: 50px; border: 5px solid #e2e8f0; border-top: 5px solid #2563eb; border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .hidden-preloader { opacity: 0; visibility: hidden; }

        .dots-container { overflow-x: auto; max-width: 100%; white-space: nowrap; padding-bottom: 5px; scrollbar-width: none; }
        .dots-container::-webkit-scrollbar { display: none; }
        
        .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
        
        /* Animasi khusus item log baru */
        @keyframes slideDownFade {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .log-item-new { animation: slideDownFade 0.6s ease-out forwards; }

        /* CUSTOM NOTIFIKASI TOAST SESUAI GAMBAR (BERHASIL) */
        .custom-toast-ui { background-color: #e8f5e9 !important; border-radius: 4px !important; box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important; padding: 16px 20px !important; border: 1px solid #c8e6c9 !important; display: flex !important; align-items: flex-start !important; }
        .custom-toast-ui .swal2-title { color: #1b5e20 !important; font-size: 16px !important; font-weight: 700 !important; margin: 0 0 4px 0 !important; text-align: left !important; }
        .custom-toast-ui .swal2-html-container { color: #2e7d32 !important; font-size: 14px !important; margin: 0 !important; text-align: left !important; font-weight: 500 !important; }
        .custom-toast-ui .swal2-timer-progress-bar { background-color: #81c784 !important; height: 3px !important; }
        .custom-toast-ui .swal2-icon { border: none !important; margin: 0 16px 0 0 !important; width: 28px !important; height: 28px !important; align-self: flex-start !important; }
        
        /* CUSTOM NOTIFIKASI TOAST SESUAI GAMBAR (GAGAL) */
        .custom-toast-error { background-color: #fee2e2 !important; border-radius: 4px !important; box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important; padding: 16px 20px !important; border: 1px solid #fecaca !important; display: flex !important; align-items: flex-start !important; }
        .custom-toast-error .swal2-title { color: #991b1b !important; font-size: 16px !important; font-weight: 700 !important; margin: 0 0 4px 0 !important; text-align: left !important; }
        .custom-toast-error .swal2-html-container { color: #b91c1c !important; font-size: 14px !important; margin: 0 !important; text-align: left !important; font-weight: 500 !important; }
        .custom-toast-error .swal2-timer-progress-bar { background-color: #f87171 !important; height: 3px !important; }
        .custom-toast-error .swal2-icon { border: none !important; margin: 0 16px 0 0 !important; width: 28px !important; height: 28px !important; align-self: flex-start !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div id="preloader">
        <div class="flex flex-col items-center gap-4">
            <div class="spinner"></div>
            <p class="text-slate-500 text-sm font-medium animate-pulse">Memuat Dashboard...</p>
        </div>
    </div>

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col transition-all duration-300 z-20">
            <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800 gap-3">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-8 w-auto object-contain">
                <span class="font-bold text-lg tracking-tight">SIM BMN</span>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-lg shadow-md transition-transform active:scale-95">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                    <svg class="h-5 w-5 group-hover:text-yellow-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    <span class="font-medium">Profile Satuan Kerja</span>
                </a>
                <a href="{{ route('neraca.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                    <svg class="h-5 w-5 group-hover:text-cyan-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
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
                
                @if(auth()->check() && auth()->user()->role === 'superadmin')
                <div class="pt-2 mt-2 border-t border-slate-800">
                    <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                        <svg class="h-5 w-5 group-hover:text-emerald-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        <span class="font-medium">Kelola Pengguna</span>
                    </a>
                </div>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-800 bg-slate-950/50">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="h-9 w-9 rounded-full bg-slate-700 flex-shrink-0 flex items-center justify-center overflow-hidden border border-slate-600">
                        <img src="{{ asset('img/admin.png') }}" alt="User Icon" class="h-full w-full object-cover">
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name ?? 'Guest' }}</p>
                        <p class="text-[10px] text-blue-400 uppercase tracking-widest font-bold truncate">
                            {{ Auth::user()->role === 'superadmin' ? 'Superadmin' : 'User Biasa' }}
                        </p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-100 p-6 md:p-8">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 animate-fade-in gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Dashboard Utama</h1>
                    <p class="text-slate-500 mt-1">Selamat datang di Sistem Informasi Manajemen Barang Milik Negara.</p>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-slate-200 px-4 py-2 flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name ?? 'Guest' }}</p>
                        <p class="text-[10px] text-blue-500 uppercase tracking-widest font-bold">
                            {{ Auth::user()->role === 'superadmin' ? 'Superadmin' : 'User Biasa' }}
                        </p>
                    </div>
                    <div class="h-8 w-px bg-slate-200"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-bold flex items-center gap-1 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3h4a3 3 0 013 3v1" /></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <div class="mb-8 animate-fade-in delay-100 relative group">
                <div class="overflow-hidden rounded-2xl shadow-sm border border-slate-200">
                    <div id="summaryTrack" class="flex transition-transform duration-700 ease-in-out h-56 bg-white">
                        
                        <div class="w-full flex-shrink-0 px-8 py-8 flex items-center justify-between carousel-item bg-white h-full relative">
                            <div class="flex flex-col">
                                <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">TOTAL LAPORAN BARANG</h3>
                                <div class="flex items-baseline gap-2 mb-4">
                                    <span class="text-6xl font-bold text-slate-900 leading-none">{{ $totalLaporan ?? 0 }}</span>
                                    <span class="text-lg text-slate-400 font-medium">Laporan</span>
                                </div>
                                </div>
                            <div class="opacity-[0.15]">
                                <svg class="w-32 h-32 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M4 14h4v6H4zm6-9h4v15h-4zm6 4h4v11h-4z"/></svg>
                            </div>
                        </div>

                        <div class="w-full flex-shrink-0 px-6 py-8 flex items-center justify-between bg-[#1e293b] text-white carousel-item">
                            <div class="z-10">
                                <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-2">TOTAL TEMUAN</p>
                                <h3 class="text-4xl font-bold">{{ $totalTemuan ?? 0 }} <span class="text-lg text-slate-400 font-normal">Temuan</span></h3>
                                <div class="mt-4">
                                    <span class="text-xs bg-slate-700/50 px-3 py-1.5 rounded text-slate-300 border border-slate-600">Perlu Tindak Lanjut</span>
                                </div>
                            </div>
                            <div class="opacity-10">
                                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                            </div>
                        </div>

                        @forelse($akumulasis ?? [] as $akumulasi)
                            @php
                                $nilai = $akumulasi->nilai;
                                $satuan_teks = '';
                                if ($nilai >= 1000000000000) { $satuan_teks = 'TRILIUN'; } 
                                elseif ($nilai >= 1000000000) { $satuan_teks = 'MILYAR'; } 
                                elseif ($nilai >= 1000000) { $satuan_teks = 'JUTA'; }
                            @endphp
                            <div class="w-full flex-shrink-0 px-6 py-8 flex items-center justify-between bg-gradient-to-r from-emerald-500 to-teal-600 text-white carousel-item">
                                <div class="z-10">
                                    <p class="text-teal-100 text-xs font-bold uppercase tracking-wider mb-2">AKUMULASI PEROLEHAN</p>
                                    <h3 class="text-xl font-bold truncate pr-4 leading-tight">{{ $akumulasi->satker }}</h3>
                                    
                                    <div class="mt-3 inline-block bg-white px-4 py-2 rounded-lg shadow-sm">
                                        <span class="text-3xl font-extrabold text-green-600">Rp {{ number_format($nilai, 0, ',', '.') }}</span>
                                        @if($satuan_teks)
                                            <span class="text-sm font-bold text-green-500 ml-1">{{ $satuan_teks }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="opacity-15">
                                    <svg class="w-32 h-32" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                    </svg>
                                </div>
                            </div>
                        @empty
                            <div class="w-full flex-shrink-0 px-6 py-8 flex items-center justify-center bg-gradient-to-r from-emerald-500 to-teal-600 text-white carousel-item">
                                <div class="text-center z-10">
                                    <p class="text-teal-100 text-xs font-bold uppercase tracking-wider mb-2">AKUMULASI PEROLEHAN</p>
                                    <h3 class="text-lg font-medium italic">Belum ada data akumulasi satker.</h3>
                                </div>
                            </div>
                        @endforelse

                        <div class="w-full flex-shrink-0 px-6 py-8 flex flex-col justify-center carousel-item bg-white">
                            <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-4">PROFILE BIRO</p>
                            <div class="flex items-center gap-6">
                                <div class="w-16 h-16 bg-blue-50 rounded-xl flex items-center justify-center text-4xl">🏢</div>
                                <div>
                                    <h5 class="font-bold text-slate-900 text-xl">Biro Keuangan & Aset</h5>
                                    <p class="text-sm text-slate-500 mt-1">Kode Satker: 02.01.05</p>
                                    <p class="text-xs text-slate-400 mt-1">Jl. Medan Merdeka Utara No. 7</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="flex justify-center mt-4 gap-2 dots-container px-4"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-in delay-200 mb-10">
                
                <div class="lg:col-span-2 space-y-8">
                    
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover-card">
                        <div class="flex justify-between items-center mb-6 border-b border-slate-100 pb-4">
                            <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                                <svg class="w-6 h-6 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path>
                                </svg>
                                Statistik Nilai Neraca & Penyusutan
                            </h3>
                            <div class="flex items-center gap-2">
                                @if(auth()->check() && auth()->user()->role === 'superadmin')
                                <button onclick="openStatistikModal()" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-1.5 px-3 rounded-lg border border-slate-200 transition" title="Tambah Data Baru">
                                    ➕ Tambah
                                </button>
                                @endif
                                <select id="tahunFilter" onchange="updateChart()" class="text-sm border-slate-300 rounded-lg text-slate-600 focus:ring-blue-500 bg-white py-1.5 px-3 shadow-sm cursor-pointer border outline-none">
                                    @foreach($statistiks as $stat)
                                        <option value="{{ $stat->tahun }}">{{ $stat->tahun }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="h-64 w-full flex justify-center items-center relative mb-4">
                            <canvas id="monevChart"></canvas>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-y-5 gap-x-4 mt-8 px-2 border-t border-slate-100 pt-6">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                                <span class="text-sm font-bold text-slate-700 truncate">Total Nilai Neraca</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded bg-red-100 text-red-600 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg></div>
                                <span class="text-sm font-bold text-slate-700 truncate">Total Penyusutan</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg></div>
                                <span class="text-sm font-medium text-slate-600 truncate">Persediaan</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                                <span class="text-sm font-medium text-slate-600 truncate">Tanah</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded bg-purple-100 text-purple-600 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                                <span class="text-sm font-medium text-slate-600 truncate">Peralatan & Mesin</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded bg-pink-100 text-pink-600 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div>
                                <span class="text-sm font-medium text-slate-600 truncate">Gedung & Bangunan</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded bg-orange-100 text-orange-600 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg></div>
                                <span class="text-sm font-medium text-slate-600 truncate">Jalan, Irigasi & Jaringan</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded bg-teal-100 text-teal-600 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/></svg></div>
                                <span class="text-sm font-medium text-slate-600 truncate">Aset Tetap Renovasi</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded bg-yellow-100 text-yellow-600 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg></div>
                                <span class="text-sm font-medium text-slate-600 truncate">Aset Tetap Lainnya</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded bg-cyan-100 text-cyan-600 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg></div>
                                <span class="text-sm font-medium text-slate-600 truncate">KDP</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded bg-slate-100 text-slate-600 flex items-center justify-center flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
                                <span class="text-sm font-medium text-slate-600 truncate">Aset Tak Berwujud</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover-card flex flex-col h-auto">
                        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/30 shrink-0">
                            <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                Dasar Hukum & Peraturan
                            </h3>
                        </div>
                        <div class="p-6 flex-1">
                            <div class="space-y-4">
                                <div class="group flex flex-col 2xl:flex-row gap-3 items-start 2xl:items-center p-3 rounded-xl hover:bg-indigo-50/50 transition border border-transparent hover:border-indigo-100 justify-between">
                                    <div class="flex gap-3 items-start">
                                        <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 mt-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-slate-800 group-hover:text-indigo-700 transition">Permendagri No. 47 Tahun 2021</h4>
                                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Tata Cara Pelaksanaan Pembukuan, Inventarisasi, dan Pelaporan BMD.</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-2 pl-12 2xl:pl-0 w-full 2xl:w-auto justify-end mt-2 2xl:mt-0">
                                        <a href="https://peraturan.bpk.go.id/Details/182815/permendagri-no-47-tahun-2021" target="_blank" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg> Kunjungi JDIH BPK
                                        </a>
                                    </div>
                                </div>
                                
                                <div class="group flex flex-col 2xl:flex-row gap-3 items-start 2xl:items-center p-3 rounded-xl hover:bg-indigo-50/50 transition border border-transparent hover:border-indigo-100 justify-between">
                                    <div class="flex gap-3 items-start">
                                        <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 mt-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-slate-800 group-hover:text-indigo-700 transition">Permendagri No. 19 Tahun 2016</h4>
                                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Pedoman Pengelolaan Barang Milik Daerah, mencakup perencanaan, penggunaan, hingga pemindahtanganan.</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-2 pl-12 2xl:pl-0 w-full 2xl:w-auto justify-end mt-2 2xl:mt-0">
                                        <a href="https://peraturan.bpk.go.id/Details/139268/permendagri-no-19-tahun-2016" target="_blank" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg> Kunjungi JDIH BPK
                                        </a>
                                    </div>
                                </div>

                                <div class="group flex flex-col 2xl:flex-row gap-3 items-start 2xl:items-center p-3 rounded-xl hover:bg-indigo-50/50 transition border border-transparent hover:border-indigo-100 justify-between">
                                    <div class="flex gap-3 items-start">
                                        <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0 mt-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-slate-800 group-hover:text-indigo-700 transition">Permendagri No. 108 Tahun 2016</h4>
                                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Penggolongan dan Kodefikasi Barang Milik Daerah untuk keseragaman.</p>
                                        </div>
                                    </div>
                                    <div class="flex gap-2 pl-12 2xl:pl-0 w-full 2xl:w-auto justify-end mt-2 2xl:mt-0">
                                        <a href="https://peraturan.bpk.go.id/Details/122097/permendagri-no-108-tahun-2016" target="_blank" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-700 transition flex items-center gap-1.5 shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg> Kunjungi JDIH BPK
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover-card">
                        <div class="flex justify-between items-center mb-6 border-b border-slate-100 pb-4">
                            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Log Aktivitas
                            </h3>
                            <span class="flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-full text-[10px] font-bold border border-emerald-100 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Live
                            </span>
                        </div>
                        <div class="relative border-l border-slate-200 ml-3 space-y-6 pb-2 max-h-[300px] overflow-y-auto custom-scrollbar pr-2" id="liveActivityContainer">
                            </div>
                    </div>

                </div>

                <div class="space-y-8">
                    
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover-card flex flex-col h-[380px]">
                        <div class="mb-5"><h4 class="text-base font-bold text-slate-900">Status Pelaporan Terbaru</h4></div>
                        <div class="flex-1 overflow-y-auto pr-3 custom-scrollbar">
                            <div class="space-y-0 pl-2">
                                @forelse($recentReports ?? [] as $report)
                                @php
                                    $reportStatus = strtoupper($report['status'] ?? '');
                                    if ($reportStatus == 'DRAFT' || str_contains($reportStatus, 'PENDING')) { $dotColor = 'bg-red-500'; $badgeClass = 'bg-red-50 text-red-600 border-red-200'; } 
                                    elseif ($reportStatus == 'MENUNGGU VERIFIKASI' || str_contains($reportStatus, 'PROSES')) { $dotColor = 'bg-yellow-500'; $badgeClass = 'bg-yellow-50 text-yellow-600 border-yellow-200'; } 
                                    elseif ($reportStatus == 'SELESAI') { $dotColor = 'bg-green-500'; $badgeClass = 'bg-green-50 text-green-600 border-green-200'; } 
                                    else { $dotColor = 'bg-slate-400'; $badgeClass = 'bg-slate-50 text-slate-500 border-slate-200'; }
                                @endphp
                                <div class="relative pb-6 last:pb-2 group">
                                    @if(!$loop->last)<div class="absolute left-[3px] top-2 bottom-[-8px] w-[1.5px] bg-slate-200"></div>@endif
                                    <div class="absolute left-[-1px] top-1.5 w-2 h-2 rounded-full {{ $dotColor }}"></div>
                                    <div class="ml-6">
                                        <div class="flex items-center gap-2 mb-1">
                                            <p class="text-[13px] text-slate-500 font-medium">{{ $report['waktu'] }}</p>
                                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded tracking-wide border {{ $badgeClass }}">{{ $report['status'] }}</span>
                                        </div>
                                        <p class="text-[14px] font-medium text-slate-800 leading-snug">{{ $report['judul'] }}</p>
                                    </div>
                                </div>
                                @empty
                                    <p class="text-sm text-slate-400 py-4 text-center">Belum ada laporan terbaru.</p>
                                @endforelse
                            </div>
                        </div>
                        @if(count($recentReports ?? []) > 0)
                        <div class="pt-4 mt-2 border-t border-slate-100">
                            <a href="{{ route('pelaporan.index') }}" class="text-sm text-slate-600 hover:text-blue-600 transition flex items-center gap-1 font-medium">View changelog &rarr;</a>
                        </div>
                        @endif
                    </div>

                    <div class="bg-blue-50/80 p-6 rounded-2xl border border-blue-100 hover-card">
                        <h4 class="text-blue-800 font-bold mb-4 flex items-center gap-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Info Layanan
                        </h4>
                        <div class="space-y-3">
                            @foreach($serviceInfo ?? [] as $info)
                            <div class="bg-white p-3 rounded-lg border border-blue-100/50 shadow-sm transition hover:shadow-md">
                                <p class="text-xs text-slate-700 leading-relaxed font-medium">{{ isset($info['pesan']) ? $info['pesan'] : $info }}</p>
                            </div>
                            @endforeach
                        </div>
                        <a href="#" class="block w-full mt-5 text-center text-xs text-blue-600 font-bold hover:underline transition">Hubungi Helpdesk</a>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 hover-card relative">
                        <div class="flex justify-between items-center mb-5 border-b border-slate-100 pb-4">
                            <h3 class="text-base font-bold text-slate-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Agenda & Jadwal
                            </h3>
                            <div class="flex gap-3 items-center">
                                @if(auth()->check() && auth()->user()->role === 'superadmin')
                                <button onclick="openAddAgendaModal()" class="text-xs bg-purple-50 text-purple-600 hover:bg-purple-100 font-bold py-1 px-2.5 rounded border border-purple-100 transition">
                                    + Tambah
                                </button>
                                @endif
                                </div>
                        </div>

                        <div class="flex flex-col gap-3 max-h-[350px] overflow-y-auto custom-scrollbar pr-2">
                            @forelse($agendas ?? [] as $agenda)
                            <div class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-100 hover:border-purple-200 hover:bg-purple-50/50 transition group relative">
                                <div class="w-12 h-12 flex flex-col items-center justify-center rounded-lg bg-purple-100 text-purple-700 font-bold shrink-0">
                                    <span class="text-[9px] uppercase tracking-wider">{{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('M') }}</span>
                                    <span class="text-lg leading-none mt-0.5">{{ \Carbon\Carbon::parse($agenda->tanggal)->format('d') }}</span>
                                </div>
                                <div class="flex-1 pr-6">
                                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-purple-700 transition leading-tight mb-1.5">{{ $agenda->judul }}</h4>
                                    <div class="flex flex-col gap-1 text-[11px] text-slate-500">
                                        <span class="flex items-center gap-1.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> {{ $agenda->waktu }}</span>
                                        <span class="flex items-center gap-1.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> {{ $agenda->lokasi }}</span>
                                    </div>
                                </div>
                                
                                @if(auth()->check() && auth()->user()->role === 'superadmin')
                                <div class="absolute right-2 top-2 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col gap-1">
                                    <button type="button" onclick="editAgenda({{ json_encode($agenda) }})" class="p-1 bg-amber-100 text-amber-600 hover:bg-amber-200 rounded text-xs" title="Edit"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg></button>
                                    <form action="{{ route('agenda.destroy', $agenda->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="button" onclick="confirmDeleteAgenda('{{ $agenda->id }}')" id="btn-del-agenda-{{ $agenda->id }}" class="p-1 bg-red-100 text-red-600 hover:bg-red-200 rounded text-xs" title="Hapus"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                                    </form>
                                </div>
                                @endif
                            </div>
                            @empty
                            <div class="text-center text-xs text-slate-400 py-4">Belum ada agenda kegiatan.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-10">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Riwayat Data Statistik</h3>
                </div>
                <div class="overflow-x-auto custom-scrollbar pb-2">
                    <table class="min-w-full text-left text-sm divide-y divide-slate-200">
                        <thead class="bg-slate-800 text-white">
                            <tr>
                                <th class="px-4 py-3 font-semibold whitespace-nowrap">Tahun</th>
                                <th class="px-4 py-3 font-semibold text-right whitespace-nowrap">Total Neraca (Rp)</th>
                                <th class="px-4 py-3 font-semibold text-right whitespace-nowrap">Penyusutan (Rp)</th>
                                <th class="px-4 py-3 font-semibold text-right whitespace-nowrap">Persediaan</th>
                                <th class="px-4 py-3 font-semibold text-right whitespace-nowrap">Tanah</th>
                                <th class="px-4 py-3 font-semibold text-right whitespace-nowrap">Peralatan & Mesin</th>
                                <th class="px-4 py-3 font-semibold text-right whitespace-nowrap">Gedung</th>
                                <th class="px-4 py-3 font-semibold text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($statistiks as $stat)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-bold">{{ $stat->tahun }}</td>
                                <td class="px-4 py-3 text-right font-mono text-xs text-emerald-600 font-medium">{{ number_format($stat->nilai_neraca, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-mono text-xs text-red-500 font-medium">{{ number_format($stat->nilai_penyusutan, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-mono text-xs text-slate-500">{{ number_format($stat->persediaan, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-mono text-xs text-slate-500">{{ number_format($stat->tanah, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-mono text-xs text-slate-500">{{ number_format($stat->peralatan_mesin, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right font-mono text-xs text-slate-500">{{ number_format($stat->gedung_bangunan, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    @if(auth()->check() && auth()->user()->role === 'superadmin')
                                    <div class="flex justify-center gap-2 items-center">
                                        <button type="button" data-stat="{{ json_encode($stat) }}" onclick="editStatistik(JSON.parse(this.dataset.stat))" class="text-amber-500 hover:text-amber-700 font-bold bg-amber-50 px-2 py-1 rounded text-xs">Edit Detail</button>
                                        
                                        <form action="{{ route('statistik.destroy', $stat->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDeleteStat('{{ $stat->id }}', '{{ $stat->tahun }}')" class="text-red-500 hover:text-red-700 font-bold bg-red-50 px-2 py-1 rounded text-xs" id="btn-del-{{ $stat->id }}">Hapus</button>
                                        </form>
                                    </div>
                                    @else
                                    <span class="text-xs text-slate-400 italic">Hanya Superadmin</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="text-center py-4 text-slate-400 text-sm">Belum ada data statistik.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if(auth()->check() && auth()->user()->role === 'superadmin')
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-10">
                <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Manajemen Data Akumulasi Satker</h3>
                    <button onclick="openAkumulasiModal()" class="text-xs bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-1.5 px-3 rounded-lg shadow transition">➕ Tambah Akumulasi</button>
                </div>
                <div class="overflow-x-auto custom-scrollbar pb-2">
                    <table class="min-w-full text-left text-sm divide-y divide-slate-200">
                        <thead class="bg-slate-100 text-slate-600">
                            <tr>
                                <th class="px-6 py-3 font-semibold whitespace-nowrap">Nama Satuan Kerja</th>
                                <th class="px-6 py-3 font-semibold text-right whitespace-nowrap">Nilai Rupiah (Rp)</th>
                                <th class="px-6 py-3 font-semibold text-center whitespace-nowrap w-40">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($akumulasis ?? [] as $akumulasi)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-3 font-bold text-slate-800">{{ $akumulasi->satker }}</td>
                                <td class="px-6 py-3 text-right font-mono text-emerald-600 font-bold tracking-tight">Rp {{ number_format($akumulasi->nilai, 0, ',', '.') }}</td>
                                <td class="px-6 py-3 text-center whitespace-nowrap">
                                    <div class="flex justify-center gap-2 items-center">
                                        <button type="button" onclick="editAkumulasi({{ json_encode($akumulasi) }})" class="text-amber-500 hover:text-amber-700 bg-amber-50 px-2 py-1 rounded text-xs font-bold">Edit</button>
                                        <form action="{{ route('akumulasi.destroy', $akumulasi->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDeleteAkumulasi('{{ $akumulasi->id }}')" id="btn-del-akumulasi-{{ $akumulasi->id }}" class="text-red-500 hover:text-red-700 bg-red-50 px-2 py-1 rounded text-xs font-bold">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-6 text-slate-400 text-sm italic">Belum ada data akumulasi. Silakan tambah data baru.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

        </main>
    </div>

    <form id="formStatistik" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="_method" id="statMethod" value="POST">
        <input type="hidden" name="tahun" id="edit_tahun">
        <input type="hidden" name="nilai_neraca" id="edit_neraca">
        <input type="hidden" name="nilai_penyusutan" id="edit_penyusutan">
        <input type="hidden" name="persediaan" id="edit_persediaan">
        <input type="hidden" name="tanah" id="edit_tanah">
        <input type="hidden" name="peralatan_mesin" id="edit_peralatan_mesin">
        <input type="hidden" name="gedung_bangunan" id="edit_gedung_bangunan">
        <input type="hidden" name="jalan_irigasi_jaringan" id="edit_jalan_irigasi_jaringan">
        <input type="hidden" name="aset_tetap_renovasi" id="edit_aset_tetap_renovasi">
        <input type="hidden" name="aset_tetap_lainnya" id="edit_aset_tetap_lainnya">
        <input type="hidden" name="kdp" id="edit_kdp">
        <input type="hidden" name="aset_tak_berwujud" id="edit_aset_tak_berwujud">
    </form>

    <form id="formAgenda" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="_method" id="agendaMethod" value="POST">
        <input type="hidden" name="judul" id="h_ag_judul">
        <input type="hidden" name="tanggal" id="h_ag_tanggal">
        <input type="hidden" name="waktu" id="h_ag_waktu">
        <input type="hidden" name="lokasi" id="h_ag_lokasi">
    </form>

    <form id="formAkumulasi" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="_method" id="akumulasiMethod" value="POST">
        <input type="hidden" name="satker" id="h_ak_satker">
        <input type="hidden" name="nilai" id="h_ak_nilai">
    </form>

    <script>
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            preloader.classList.add('hidden-preloader');
            setTimeout(() => { preloader.style.display = 'none'; }, 500);
            generateDots(); updateSummaryCarousel(); slideInterval = setInterval(nextSummarySlide, 4000); 
            initLiveActivityLog();
        });

        // --------------------------------------------------------
        // LOGIKA CRUD AKUMULASI
        // --------------------------------------------------------
        function openAkumulasiModal() {
            Swal.fire({
                title: '➕ Tambah Akumulasi Satker', width: '500px',
                html: `
                    <div class="text-left space-y-4 mt-2 p-1">
                        <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Nama Satuan Kerja *</label><input type="text" id="e_ak_satker" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-blue-400" placeholder="Contoh: Sekretariat Jenderal"></div>
                        <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Total Nilai (Rp) *</label><input type="text" id="e_ak_nilai" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-blue-400 font-mono text-emerald-600 font-bold" placeholder="Contoh: 1209134108760"></div>
                    </div>
                `,
                showCancelButton: true, confirmButtonColor: '#059669', confirmButtonText: 'Simpan', cancelButtonText: 'Batal',
                preConfirm: () => {
                    const s = document.getElementById('e_ak_satker').value;
                    const n = document.getElementById('e_ak_nilai').value;
                    if(!s || !n) { Swal.showValidationMessage('Semua kolom wajib diisi!'); return false; }
                    
                    document.getElementById('akumulasiMethod').value = 'POST';
                    document.getElementById('formAkumulasi').action = "{{ route('akumulasi.store') ?? '#' }}";
                    document.getElementById('h_ak_satker').value = s;
                    document.getElementById('h_ak_nilai').value = n;
                    document.getElementById('formAkumulasi').submit();
                }
            });
        }

        function editAkumulasi(data) {
            Swal.fire({
                title: '✏️ Edit Akumulasi Satker', width: '500px',
                html: `
                    <div class="text-left space-y-4 mt-2 p-1">
                        <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Nama Satuan Kerja *</label><input type="text" id="e_ak_satker" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-blue-400" value="${data.satker}"></div>
                        <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Total Nilai (Rp) *</label><input type="text" id="e_ak_nilai" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-blue-400 font-mono text-emerald-600 font-bold" value="${data.nilai}"></div>
                    </div>
                `,
                showCancelButton: true, confirmButtonColor: '#f59e0b', confirmButtonText: 'Update', cancelButtonText: 'Batal',
                preConfirm: () => {
                    const s = document.getElementById('e_ak_satker').value;
                    const n = document.getElementById('e_ak_nilai').value;
                    if(!s || !n) { Swal.showValidationMessage('Semua kolom wajib diisi!'); return false; }
                    
                    document.getElementById('akumulasiMethod').value = 'PUT';
                    document.getElementById('formAkumulasi').action = `/akumulasi/${data.id}`;
                    document.getElementById('h_ak_satker').value = s;
                    document.getElementById('h_ak_nilai').value = n;
                    document.getElementById('formAkumulasi').submit();
                }
            });
        }

        function confirmDeleteAkumulasi(id) {
            Swal.fire({ title: 'Hapus Akumulasi?', text: "Data ini akan dihapus permanen!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#94a3b8', confirmButtonText: 'Ya, Hapus!'
            }).then((result) => { if (result.isConfirmed) { document.getElementById('btn-del-akumulasi-' + id).parentElement.submit(); } })
        }

        // --------------------------------------------------------
        // LOGIKA CRUD AGENDA & JADWAL
        // --------------------------------------------------------
        function openAddAgendaModal() {
            Swal.fire({
                title: '📅 Tambah Agenda Baru', width: '500px',
                html: `
                    <div class="text-left space-y-4 mt-2 p-1">
                        <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Judul Kegiatan *</label><input type="text" id="e_ag_judul" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-purple-400" placeholder="Contoh: Rapat Evaluasi"></div>
                        <div class="grid grid-cols-2 gap-3">
                            <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Tanggal *</label><input type="date" id="e_ag_tanggal" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-purple-400"></div>
                            <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Waktu *</label><input type="text" id="e_ag_waktu" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-purple-400" placeholder="09.00 - Selesai"></div>
                        </div>
                        <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Lokasi *</label><input type="text" id="e_ag_lokasi" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-purple-400" placeholder="Ruang Rapat Utama"></div>
                    </div>
                `,
                showCancelButton: true, confirmButtonColor: '#9333ea', confirmButtonText: 'Simpan', cancelButtonText: 'Batal',
                preConfirm: () => {
                    const j = document.getElementById('e_ag_judul').value;
                    const t = document.getElementById('e_ag_tanggal').value;
                    const w = document.getElementById('e_ag_waktu').value;
                    const l = document.getElementById('e_ag_lokasi').value;
                    if(!j || !t || !w || !l) { Swal.showValidationMessage('Semua kolom wajib diisi!'); return false; }
                    
                    document.getElementById('agendaMethod').value = 'POST';
                    document.getElementById('formAgenda').action = "{{ route('agenda.store') ?? '#' }}";
                    document.getElementById('h_ag_judul').value = j;
                    document.getElementById('h_ag_tanggal').value = t;
                    document.getElementById('h_ag_waktu').value = w;
                    document.getElementById('h_ag_lokasi').value = l;
                    document.getElementById('formAgenda').submit();
                }
            });
        }

        function editAgenda(agenda) {
            Swal.fire({
                title: '✏️ Edit Agenda', width: '500px',
                html: `
                    <div class="text-left space-y-4 mt-2 p-1">
                        <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Judul Kegiatan *</label><input type="text" id="e_ag_judul" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-purple-400" value="${agenda.judul}"></div>
                        <div class="grid grid-cols-2 gap-3">
                            <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Tanggal *</label><input type="date" id="e_ag_tanggal" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-purple-400" value="${agenda.tanggal}"></div>
                            <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Waktu *</label><input type="text" id="e_ag_waktu" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-purple-400" value="${agenda.waktu}"></div>
                        </div>
                        <div><label class="block text-[11px] font-bold text-slate-500 mb-1 uppercase tracking-wider">Lokasi *</label><input type="text" id="e_ag_lokasi" class="w-full bg-slate-50 border border-slate-200 rounded p-2 text-sm outline-none focus:border-purple-400" value="${agenda.lokasi}"></div>
                    </div>
                `,
                showCancelButton: true, confirmButtonColor: '#f59e0b', confirmButtonText: 'Update', cancelButtonText: 'Batal',
                preConfirm: () => {
                    const j = document.getElementById('e_ag_judul').value;
                    const t = document.getElementById('e_ag_tanggal').value;
                    const w = document.getElementById('e_ag_waktu').value;
                    const l = document.getElementById('e_ag_lokasi').value;
                    if(!j || !t || !w || !l) { Swal.showValidationMessage('Semua kolom wajib diisi!'); return false; }
                    
                    document.getElementById('agendaMethod').value = 'PUT';
                    document.getElementById('formAgenda').action = `/agenda/${agenda.id}`;
                    document.getElementById('h_ag_judul').value = j;
                    document.getElementById('h_ag_tanggal').value = t;
                    document.getElementById('h_ag_waktu').value = w;
                    document.getElementById('h_ag_lokasi').value = l;
                    document.getElementById('formAgenda').submit();
                }
            });
        }

        function confirmDeleteAgenda(id) {
            Swal.fire({
                title: 'Hapus Agenda?', text: "Agenda kegiatan ini akan dihapus permanen!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#94a3b8', confirmButtonText: 'Ya, Hapus!'
            }).then((result) => { if (result.isConfirmed) { document.getElementById('btn-del-agenda-' + id).parentElement.submit(); } })
        }

        // --------------------------------------------------------
        // LOGIKA CRUD STATISTIK
        // --------------------------------------------------------
        function openStatistikModal() {
            Swal.fire({
                title: '➕ Tambah Data Statistik', width: '700px',
                html: `
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 text-left mt-2 overflow-y-auto max-h-[60vh] p-2 custom-scrollbar">
                        <div class="col-span-2 md:col-span-3 border-b pb-1 mb-1"><span class="font-bold text-[11px] text-slate-700 tracking-wider uppercase">Data Utama</span></div>
                        <div><label class="text-[10px] font-bold text-blue-600">Tahun</label><input id="e_tahun" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                        <div><label class="text-[10px] font-bold text-emerald-600">Total Nilai Neraca</label><input id="e_neraca" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                        <div><label class="text-[10px] font-bold text-red-500">Total Penyusutan</label><input id="e_penyusutan" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                        
                        <div class="col-span-2 md:col-span-3 border-b pb-1 mb-1 mt-3"><span class="font-bold text-[11px] text-slate-700 tracking-wider uppercase">Detail Komponen Anggaran</span></div>
                        <div><label class="text-[10px] font-bold text-blue-500">Persediaan</label><input id="e_persediaan" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                        <div><label class="text-[10px] font-bold text-amber-500">Tanah</label><input id="e_tanah" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                        <div><label class="text-[10px] font-bold text-purple-500">Peralatan & Mesin</label><input id="e_peralatan" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                        <div><label class="text-[10px] font-bold text-pink-500">Gedung & Bangunan</label><input id="e_gedung" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                        <div><label class="text-[10px] font-bold text-orange-500">Jalan, Irigasi & Jaringan</label><input id="e_jalan" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                        <div><label class="text-[10px] font-bold text-teal-500">Aset Tetap Renovasi</label><input id="e_renovasi" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                        <div><label class="text-[10px] font-bold text-lime-500">Aset Tetap Lainnya</label><input id="e_lainnya" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                        <div><label class="text-[10px] font-bold text-cyan-500">KDP</label><input id="e_kdp" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                        <div><label class="text-[10px] font-bold text-slate-500">Aset Tak Berwujud</label><input id="e_takberwujud" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value=""></div>
                    </div>
                `,
                showCancelButton: true, confirmButtonColor: '#2563eb', confirmButtonText: 'Simpan', cancelButtonText: 'Batal',
                preConfirm: () => {
                    const thn = document.getElementById('e_tahun').value;
                    const nrc = document.getElementById('e_neraca').value;
                    const pys = document.getElementById('e_penyusutan').value;
                    if(!thn || !nrc || !pys) { Swal.showValidationMessage('Tahun, Neraca, dan Penyusutan wajib diisi!'); return false; }

                    document.getElementById('statMethod').value = 'POST';
                    document.getElementById('formStatistik').action = "{{ route('statistik.store') ?? '#' }}";
                    document.getElementById('edit_tahun').value = thn; 
                    document.getElementById('edit_neraca').value = nrc;
                    document.getElementById('edit_penyusutan').value = pys;
                    document.getElementById('edit_persediaan').value = document.getElementById('e_persediaan').value;
                    document.getElementById('edit_tanah').value = document.getElementById('e_tanah').value;
                    document.getElementById('edit_peralatan_mesin').value = document.getElementById('e_peralatan').value;
                    document.getElementById('edit_gedung_bangunan').value = document.getElementById('e_gedung').value;
                    document.getElementById('edit_jalan_irigasi_jaringan').value = document.getElementById('e_jalan').value;
                    document.getElementById('edit_aset_tetap_renovasi').value = document.getElementById('e_renovasi').value;
                    document.getElementById('edit_aset_tetap_lainnya').value = document.getElementById('e_lainnya').value;
                    document.getElementById('edit_kdp').value = document.getElementById('e_kdp').value;
                    document.getElementById('edit_aset_tak_berwujud').value = document.getElementById('e_takberwujud').value;
                    document.getElementById('formStatistik').submit();
                }
            });
        }

        function editStatistik(stat) {
            Swal.fire({
                title: '✏️ Edit Statistik ' + stat.tahun, width: '700px',
                html: `
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 text-left mt-2 overflow-y-auto max-h-[60vh] p-2 custom-scrollbar">
                        <div class="col-span-2 md:col-span-3 border-b pb-1 mb-1"><span class="font-bold text-[11px] text-slate-700 tracking-wider uppercase">Data Utama</span></div>
                        <div><label class="text-[10px] font-bold text-emerald-600">Total Nilai Neraca</label><input id="e_neraca" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value="${stat.nilai_neraca}"></div>
                        <div><label class="text-[10px] font-bold text-red-500">Total Penyusutan</label><input id="e_penyusutan" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value="${stat.nilai_penyusutan}"></div>
                        
                        <div class="col-span-2 md:col-span-3 border-b pb-1 mb-1 mt-3"><span class="font-bold text-[11px] text-slate-700 tracking-wider uppercase">Detail Komponen Anggaran</span></div>
                        <div><label class="text-[10px] font-bold text-blue-500">Persediaan</label><input id="e_persediaan" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value="${stat.persediaan}"></div>
                        <div><label class="text-[10px] font-bold text-amber-500">Tanah</label><input id="e_tanah" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value="${stat.tanah}"></div>
                        <div><label class="text-[10px] font-bold text-purple-500">Peralatan & Mesin</label><input id="e_peralatan" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value="${stat.peralatan_mesin}"></div>
                        <div><label class="text-[10px] font-bold text-pink-500">Gedung & Bangunan</label><input id="e_gedung" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value="${stat.gedung_bangunan}"></div>
                        <div><label class="text-[10px] font-bold text-orange-500">Jalan, Irigasi & Jaringan</label><input id="e_jalan" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value="${stat.jalan_irigasi_jaringan || stat.jalan_irigasi || 0}"></div>
                        <div><label class="text-[10px] font-bold text-teal-500">Aset Tetap Renovasi</label><input id="e_renovasi" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value="${stat.aset_tetap_renovasi}"></div>
                        <div><label class="text-[10px] font-bold text-lime-500">Aset Tetap Lainnya</label><input id="e_lainnya" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value="${stat.aset_tetap_lainnya}"></div>
                        <div><label class="text-[10px] font-bold text-cyan-500">KDP</label><input id="e_kdp" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value="${stat.kdp}"></div>
                        <div><label class="text-[10px] font-bold text-slate-500">Aset Tak Berwujud</label><input id="e_takberwujud" type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="swal2-input !w-full !m-0 !px-2 !py-1 !text-sm !h-8" value="${stat.aset_tak_berwujud}"></div>
                    </div>
                `,
                showCancelButton: true, confirmButtonColor: '#10b981', confirmButtonText: 'Update', cancelButtonText: 'Batal',
                preConfirm: () => {
                    document.getElementById('statMethod').value = 'PUT';
                    document.getElementById('formStatistik').action = `/statistik/${stat.id}`; 
                    document.getElementById('edit_tahun').value = stat.tahun; 
                    document.getElementById('edit_neraca').value = document.getElementById('e_neraca').value;
                    document.getElementById('edit_penyusutan').value = document.getElementById('e_penyusutan').value;
                    document.getElementById('edit_persediaan').value = document.getElementById('e_persediaan').value;
                    document.getElementById('edit_tanah').value = document.getElementById('e_tanah').value;
                    document.getElementById('edit_peralatan_mesin').value = document.getElementById('e_peralatan').value;
                    document.getElementById('edit_gedung_bangunan').value = document.getElementById('e_gedung').value;
                    document.getElementById('edit_jalan_irigasi_jaringan').value = document.getElementById('e_jalan').value;
                    document.getElementById('edit_aset_tetap_renovasi').value = document.getElementById('e_renovasi').value;
                    document.getElementById('edit_aset_tetap_lainnya').value = document.getElementById('e_lainnya').value;
                    document.getElementById('edit_kdp').value = document.getElementById('e_kdp').value;
                    document.getElementById('edit_aset_tak_berwujud').value = document.getElementById('e_takberwujud').value;
                    document.getElementById('formStatistik').submit();
                }
            });
        }

        function confirmDeleteStat(id, thn) {
            Swal.fire({ title: 'Hapus Data?', text: "Statistik tahun " + thn + " akan dihapus secara permanen!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#94a3b8', confirmButtonText: 'Ya, Hapus!'
            }).then((result) => { if (result.isConfirmed) { document.getElementById('btn-del-' + id).parentElement.submit(); } })
        }

        // --------------------------------------------------------
        // LOGIKA JS: REAL-TIME ACTIVITY LOG
        // --------------------------------------------------------
        const colorStyles = {
            blue: { bg: 'bg-blue-100', text: 'text-blue-600', ring: 'bg-blue-500' },
            emerald: { bg: 'bg-emerald-100', text: 'text-emerald-600', ring: 'bg-emerald-500' },
            amber: { bg: 'bg-amber-100', text: 'text-amber-600', ring: 'bg-amber-500' },
            slate: { bg: 'bg-slate-100', text: 'text-slate-600', ring: 'bg-slate-400' },
            purple: { bg: 'bg-purple-100', text: 'text-purple-600', ring: 'bg-purple-500' },
            pink: { bg: 'bg-pink-100', text: 'text-pink-600', ring: 'bg-pink-500' },
        };

        function fetchLiveLogs() {
            fetch("{{ route('logs.live') }}")
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('liveActivityContainer');
                    container.innerHTML = ''; 
                    
                    if(data.length === 0) {
                        container.innerHTML = '<p class="text-xs text-slate-400 text-center py-4">Belum ada aktivitas terbaru.</p>';
                        return;
                    }

                    data.forEach(log => {
                        const style = colorStyles[log.color] || colorStyles['slate'];
                        const logHTML = `
                            <div class="relative pl-6 animate-fade-in-up">
                                <span class="absolute -left-[5.5px] top-1.5 w-2.5 h-2.5 rounded-full ${style.ring} ring-4 ring-white"></span>
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full ${style.bg} ${style.text} flex items-center justify-center shrink-0 shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-800"><span class="font-bold">${log.name}</span> ${log.action} <span class="${style.text} font-semibold">${log.target}</span> ${log.detail || ''}</p>
                                        <p class="text-xs text-slate-500 mt-1 font-mono">${log.time}</p>
                                    </div>
                                </div>
                            </div>
                        `;
                        container.insertAdjacentHTML('beforeend', logHTML);
                    });
                })
                .catch(error => console.error('Gagal mengambil live logs:', error));
        }

        function initLiveActivityLog() {
            fetchLiveLogs();
            setInterval(fetchLiveLogs, 5000); 
        }

        // --------------------------------------------------------
        // GLOBAL ALERTS (TOAST NOTIFICATION SESUAI GAMBAR)
        // --------------------------------------------------------
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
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
                html: '<ul class="text-left">@foreach($errors->all() as $error)<li>- {{ $error }}</li>@endforeach</ul>'
            });
        @endif

        // LOGIKA CHART
        const dataStatistikDB = @json($statistiks ?? []);
        let monevChart;
        const ctx = document.getElementById('monevChart').getContext('2d');
        
        function extractChartData(d) {
            if (!d) return [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
            return [
                parseFloat(d.nilai_neraca) || 0, parseFloat(d.nilai_penyusutan) || 0, parseFloat(d.persediaan) || 0,
                parseFloat(d.tanah) || 0, parseFloat(d.peralatan_mesin) || 0, parseFloat(d.gedung_bangunan) || 0,
                parseFloat(d.jalan_irigasi) || parseFloat(d.jalan_irigasi_jaringan) || 0, parseFloat(d.aset_tetap_renovasi) || 0,
                parseFloat(d.aset_tetap_lainnya) || 0, parseFloat(d.kdp) || 0, parseFloat(d.aset_tak_berwujud) || 0
            ];
        }

        function formatSingkat(value) {
            if (value >= 1e12) return (value / 1e12).toFixed(2) + ' T';
            if (value >= 1e9) return (value / 1e9).toFixed(2) + ' M';
            if (value >= 1e6) return (value / 1e6).toFixed(2) + ' Jt';
            return new Intl.NumberFormat('id-ID').format(value);
        }

        const centerTextPlugin = {
            id: 'centerText',
            beforeDraw: function(chart) {
                if (chart.config.type !== 'doughnut') return;
                let width = chart.width, height = chart.height, ctx = chart.ctx;
                ctx.restore();

                let totalValue = chart.data.datasets[0].data[0] || 0; 
                let text = formatSingkat(totalValue);

                let fontSize = (height / 90).toFixed(2);
                ctx.font = "bold " + fontSize + "em Inter, sans-serif";
                ctx.textBaseline = "middle";
                ctx.fillStyle = "#334155"; 

                let textX = Math.round((width - ctx.measureText(text).width) / 2);
                let textY = height / 2 - 12;
                ctx.fillText(text, textX, textY);

                ctx.font = "600 " + (fontSize * 0.30) + "em Inter, sans-serif";
                ctx.fillStyle = "#94a3b8"; 
                let subText = "Total Neraca";
                let subTextX = Math.round((width - ctx.measureText(subText).width) / 2);
                ctx.fillText(subText, subTextX, textY + 28);

                ctx.save();
            }
        };

        let initialData = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
        if(dataStatistikDB.length > 0) { initialData = extractChartData(dataStatistikDB[0]); }

        monevChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Total Nilai Neraca', 'Total Penyusutan', 'Persediaan', 'Tanah', 'Peralatan & Mesin', 'Gedung & Bangunan', 'Jalan, Irigasi & Jaringan', 'Aset Tetap Renovasi', 'Aset Tetap Lainnya', 'KDP', 'Aset Tak Berwujud'],
                datasets: [{ 
                    data: initialData, 
                    backgroundColor: ['#10b981', '#facc15', '#ef4444', '#3b82f6', '#8b5cf6', '#ec4899', '#f97316', '#14b8a6', '#eab308', '#06b6d4', '#64748b'], 
                    borderWidth: 0, 
                    borderRadius: 0, 
                    spacing: 0, 
                    hoverOffset: 6 
                }]
            },
            plugins: [centerTextPlugin], 
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                cutout: '75%', 
                animation: {
                    animateRotate: true, 
                    animateScale: true,  
                    duration: 1500,      
                    easing: 'easeOutQuart' 
                },
                plugins: { 
                    legend: { display: false }, 
                    tooltip: { 
                        enabled: true, 
                        callbacks: { 
                            label: function(context) { 
                                let label = context.label || ''; 
                                if (label) { label += ': '; } 
                                if (context.raw !== null) { 
                                    label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(context.raw); 
                                } 
                                return label; 
                            } 
                        } 
                    } 
                } 
            }
        });

        function updateChart() {
            const selectedTahun = document.getElementById('tahunFilter').value;
            const d = dataStatistikDB.find(item => item.tahun == selectedTahun);
            if(d) { 
                monevChart.data.datasets[0].data = extractChartData(d); 
                monevChart.update(); 
            }
        }

        // CAROUSEL LOGIC
        let summaryIndex = 0;
        const summaryTrack = document.getElementById('summaryTrack');
        const dotsContainer = document.querySelector('.dots-container');
        const satkerCount = {{ isset($akumulasis) ? count($akumulasis) : 0 }};
        const totalSummarySlides = 3 + satkerCount; 
        
        let slideInterval;

        function generateDots() {
            dotsContainer.innerHTML = '';
            for (let i = 0; i < totalSummarySlides; i++) {
                const dot = document.createElement('button');
                dot.className = 'w-1.5 h-1.5 rounded-full transition-all duration-300 dot-indicator bg-slate-300 flex-shrink-0';
                dot.onclick = () => goToSlide(i);
                dotsContainer.appendChild(dot);
            }
        }
        function updateSummaryCarousel() {
            const offset = -summaryIndex * 100;
            summaryTrack.style.transform = `translateX(${offset}%)`;
            const allDots = document.querySelectorAll('.dot-indicator');
            allDots.forEach((dot, idx) => {
                if(idx === summaryIndex) { dot.classList.remove('bg-slate-300', 'w-1.5'); dot.classList.add('bg-blue-600', 'w-4'); } 
                else { dot.classList.remove('bg-blue-600', 'w-4'); dot.classList.add('bg-slate-300', 'w-1.5'); }
            });
        }
        function nextSummarySlide() { summaryIndex = (summaryIndex + 1) % totalSummarySlides; updateSummaryCarousel(); }
        function goToSlide(index) { summaryIndex = index; updateSummaryCarousel(); clearInterval(slideInterval); slideInterval = setInterval(nextSummarySlide, 4000); }

        const mainScrollArea = document.querySelector('main');
        let scrollTimer;

        if (mainScrollArea) {
            mainScrollArea.addEventListener('scroll', function() {
                clearTimeout(scrollTimer);
                scrollTimer = setTimeout(function() {
                    if (monevChart) {
                        monevChart.reset();  
                        monevChart.update(); 
                    }
                }, 250); 
            });
        }
    </script>
</body>
</html>

