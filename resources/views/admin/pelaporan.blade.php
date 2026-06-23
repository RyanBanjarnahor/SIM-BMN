<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelaporan Barang - SIM BMN</title>
    
    <link rel="icon" type="image/png" href="{{ asset('img/biro.png') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }

        /* PRELOADER */
        #preloader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: #ffffff; z-index: 9999;
            display: flex; justify-content: center; align-items: center;
            transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
        }
        
        .spinner {
            width: 50px; height: 50px; border: 5px solid #e2e8f0;
            border-top: 5px solid #2563eb; border-radius: 50%; animation: spin 1s linear infinite;
        }

        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .hidden-preloader { opacity: 0; visibility: hidden; }

        /* ANIMATIONS */
        @keyframes slideInLeft { from { transform: translateX(-100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes fadeInUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes zoomIn { from { transform: scale(0.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        .animate-slide-in-left { animation: slideInLeft 0.5s ease-out forwards; }
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
        .animate-zoom-in { animation: zoomIn 0.3s ease-out forwards; }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        
        /* Hover Card Effect */
        .hover-card { transition: all 0.3s ease; }
        .hover-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div id="preloader">
        <div class="flex flex-col items-center gap-4">
            <div class="spinner"></div>
            <p class="text-slate-500 text-sm font-medium animate-pulse">Memuat Data Laporan...</p>
        </div>
    </div>

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col transition-all duration-300 animate-slide-in-left z-20">
            <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800 gap-3">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-8 w-auto object-contain">
                <span class="font-bold text-lg tracking-tight">SIM BMN</span>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                    <svg class="h-5 w-5 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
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

                <a href="{{ route('pelaporan.index') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-lg shadow-md transition-transform active:scale-95">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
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
                        <p class="text-xs text-slate-500 truncate">Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-100 p-6 md:p-8">
            
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end mb-8 gap-4 animate-fade-in-up">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Pelaporan Barang Pengguna BMN</h1>
                    <p class="text-slate-500 mt-1">Kelola laporan kerusakan, kehilangan, atau temuan aset BMN.</p>
                </div>
                
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('pelaporan.cetak') }}" target="_blank" id="btnCetakPdf" class="flex items-center gap-2 px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white font-bold rounded-lg shadow-md transition transform active:scale-95 hover:shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak PDF
                    </a>

                    <button onclick="toggleModal('laporanModal')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-lg shadow-md flex items-center gap-2 transition transform active:scale-95 hover:shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Buat Laporan Baru
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4 hover-card animate-fade-in-up delay-100">
                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 font-bold text-xl animate-pulse">
                        {{ collect($laporans ?? [])->count() }}
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Total Laporan</p>
                        <p class="text-sm text-slate-400">Semua Kategori</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border-l-4 border-red-500 shadow-sm flex items-center gap-4 hover-card animate-fade-in-up delay-200">
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center text-red-600 font-bold text-xl">
                        {{ collect($laporans ?? [])->where('status', 'Pending')->count() }}
                    </div>
                    <div>
                        <p class="text-xs text-red-600 uppercase font-bold tracking-wider">Pending</p>
                        <p class="text-sm text-slate-400">Belum Diproses</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border-l-4 border-yellow-500 shadow-sm flex items-center gap-4 hover-card animate-fade-in-up delay-300">
                    <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 font-bold text-xl">
                        {{ collect($laporans ?? [])->where('status', 'Proses')->count() }}
                    </div>
                    <div>
                        <p class="text-xs text-yellow-600 uppercase font-bold tracking-wider">Dalam Proses</p>
                        <p class="text-sm text-slate-400">Sedang Dikerjakan</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl border-l-4 border-green-500 shadow-sm flex items-center gap-4 hover-card animate-fade-in-up delay-300">
                    <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold text-xl">
                        {{ collect($laporans ?? [])->where('status', 'Selesai')->count() }}
                    </div>
                    <div>
                        <p class="text-xs text-green-600 uppercase font-bold tracking-wider">Selesai (Closed)</p>
                        <p class="text-sm text-slate-400">Tuntas</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden animate-fade-in-up delay-100 hover-card mb-6 p-5">
                <div class="flex flex-col md:flex-row gap-4 items-end">
                    <div class="flex-1 w-full">
                        <label class="block text-sm font-bold text-slate-600 mb-2">Filter Status:</label>
                        <select id="statusFilter" onchange="filterTable()" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 bg-slate-50 cursor-pointer transition">
                            <option value="all">Semua Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Proses">Sedang Diproses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                    <div class="flex-1 w-full">
                        <label class="block text-sm font-bold text-slate-600 mb-2">Filter Jenis Laporan:</label>
                        <select id="jenisFilter" onchange="filterTable()" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 bg-slate-50 cursor-pointer transition">
                            <option value="all">Semua Jenis Laporan</option>
                            <option value="Laporan Semester I">Laporan Semester I</option>
                            <option value="Laporan Tahunan (Unaudited)">Laporan Tahunan (Unaudited)</option>
                            <option value="Laporan Tahunan (Audited)">Laporan Tahunan (Audited)</option>
                        </select>
                    </div>
                    <div class="flex-1 w-full">
                        <label class="block text-sm font-bold text-slate-600 mb-2">Filter Tahun:</label>
                        <select id="tahunFilter" onchange="filterTable()" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 bg-slate-50 cursor-pointer transition">
                            <option value="all">Semua Tahun</option>
                            @for($i = 2025; $i <= 2035; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <button onclick="resetFilters()" class="w-full md:w-auto px-5 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-bold rounded-lg transition active:scale-95 shadow-sm">
                            Reset Filter
                        </button>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden animate-fade-in-up delay-100 hover-card">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200" id="laporanTable">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Foto</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Judul</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Jenis</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Tahun</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-100">
                            @forelse($laporans ?? [] as $laporan)
                            <tr class="hover:bg-slate-50 transition duration-200 status-row" 
                                data-status="{{ $laporan->status }}" 
                                data-jenis="{{ $laporan->jenis_laporan }}" 
                                data-tahun="{{ $laporan->tahun }}">
                                
                                <td class="px-6 py-4 whitespace-nowrap flex justify-center">
                                    @if($laporan->bukti_foto)
                                        <div class="h-10 w-10 rounded border border-slate-200 overflow-hidden cursor-pointer hover:opacity-80 transition" onclick="toggleModal('viewModal{{ $laporan->id }}')">
                                            <img src="{{ asset('storage/' . $laporan->bukti_foto) }}" class="h-full w-full object-cover">
                                        </div>
                                    @else
                                        <div class="h-10 w-10 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 font-medium">
                                            Img
                                        </div>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-slate-800">{{ $laporan->judul_laporan }}</div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-xs font-medium bg-slate-100 text-slate-600 px-3 py-1 rounded-md border border-slate-200">
                                        {{ $laporan->jenis_laporan }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-500">
                                    {{ $laporan->tanggal_laporan ? \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('d M Y') : '-' }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-slate-600">
                                    {{ $laporan->tahun }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @php
                                        $statusClass = match($laporan->status) {
                                            'Pending' => 'bg-red-100 text-red-600 border-red-200',
                                            'Proses' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                            'Selesai' => 'bg-green-100 text-green-700 border-green-200',
                                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                                        };
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full border {{ $statusClass }}">
                                        {{ $laporan->status }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end gap-3 items-center">
                                        <button onclick="toggleModal('viewModal{{ $laporan->id }}')" class="text-blue-600 hover:text-blue-800 transition transform hover:scale-110" title="Lihat Detail">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        </button>

                                        @if($laporan->status !== 'Selesai')
                                            <button onclick="toggleModal('editModal{{ $laporan->id }}')" class="text-amber-500 hover:text-amber-600 transition transform hover:scale-110" title="Edit Laporan">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                            </button>

                                            <form id="delete-form-{{ $laporan->id }}" action="{{ route('pelaporan.destroy', $laporan->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete('{{ $laporan->id }}')" class="text-red-500 hover:text-red-600 transition transform hover:scale-110" title="Hapus Laporan">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <svg class="h-12 w-12 mb-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        <p class="text-sm font-medium text-slate-500">Belum ada laporan yang dibuat.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="laporanModal" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity opacity-0 animate-[fadeIn_0.3s_ease-out_forwards]" onclick="toggleModal('laporanModal')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full animate-zoom-in">
                
                <form action="{{ route('pelaporan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="bg-white px-6 pt-6 pb-4">
                        <div class="flex justify-between items-center mb-5 border-b pb-3">
                            <h3 class="text-lg leading-6 font-bold text-slate-900">Formulir Pelaporan Barang</h3>
                            <button type="button" onclick="toggleModal('laporanModal')" class="text-slate-400 hover:text-slate-500 transition hover:rotate-90">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="judul_laporan" class="block text-sm font-medium text-slate-700 mb-1">
                                    Judul Laporan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="judul_laporan" name="judul_laporan" required 
                                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="jenis_laporan" class="block text-sm font-medium text-slate-700 mb-1">
                                        Jenis Laporan <span class="text-red-500">*</span>
                                    </label>
                                    <select id="jenis_laporan" name="jenis_laporan" required 
                                        class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white transition">
                                        <option value="" disabled selected>Pilih Jenis Laporan</option>
                                        <option value="Laporan Semester I">Laporan Semester I</option>
                                        <option value="Laporan Tahunan (Unaudited)">Laporan Tahunan (Unaudited)</option>
                                        <option value="Laporan Tahunan (Audited)">Laporan Tahunan (Audited)</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="tahun" class="block text-sm font-medium text-slate-700 mb-1">
                                        Tahun <span class="text-red-500">*</span>
                                    </label>
                                    <select id="tahun" name="tahun" required 
                                        class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white transition">
                                        <option value="" disabled selected>Pilih Tahun</option>
                                        @for($i = 2025; $i <= 2035; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="tanggal_laporan" class="block text-sm font-medium text-slate-700 mb-1">
                                    Tanggal
                                </label>
                                <input type="date" id="tanggal_laporan" name="tanggal_laporan" 
                                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition text-slate-500">
                            </div>

                            <div>
                                <label for="keterangan" class="block text-sm font-medium text-slate-700 mb-1">
                                    Keterangan Detail (Opsional)
                                </label>
                                <textarea id="keterangan" name="keterangan" rows="3"
                                    class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition" 
                                    placeholder="Jelaskan detail laporan BMN Anda..."></textarea>
                            </div>

                            <div>
                                <label for="foto" class="block text-sm font-medium text-slate-700 mb-1">
                                    Bukti Foto (Opsional)
                                </label>
                                <div class="flex items-center w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                                     <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png" class="w-full text-sm text-slate-500 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                                </div>
                                <p class="text-[10px] text-slate-400 mt-1 ml-1">Format: JPG, PNG, JPEG. Maks: 2MB.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse gap-2 rounded-b-xl border-t border-slate-100">
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center rounded-lg border border-transparent shadow-sm px-5 py-2 bg-blue-600 text-sm font-bold text-white hover:bg-blue-700 focus:outline-none transition transform active:scale-95">
                            Submit Laporan
                        </button>
                        <button type="button" onclick="toggleModal('laporanModal')" class="w-full sm:w-auto inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-5 py-2 bg-white text-sm font-bold text-slate-700 hover:bg-slate-50 focus:outline-none transition hover:bg-gray-100">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach($laporans ?? [] as $laporan)
        <div id="viewModal{{ $laporan->id }}" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity opacity-0 animate-[fadeIn_0.3s_ease-out_forwards]" onclick="toggleModal('viewModal{{ $laporan->id }}')"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full animate-zoom-in">
                    <div class="bg-white px-6 py-6">
                        <div class="flex justify-between items-start border-b pb-3 mb-4">
                            <h3 class="text-lg font-bold text-slate-800">Detail Laporan</h3>
                            <button onclick="toggleModal('viewModal{{ $laporan->id }}')" class="text-slate-400 hover:text-slate-600 transition hover:rotate-90">✕</button>
                        </div>
                        <div class="space-y-4">
                            @if($laporan->bukti_foto)
                                <div class="w-full h-56 bg-slate-100 rounded-lg overflow-hidden border border-slate-200 shadow-sm">
                                    <img src="{{ asset('storage/' . $laporan->bukti_foto) }}" alt="Bukti Foto" class="w-full h-full object-contain">
                                </div>
                            @endif
                            <div><span class="text-xs font-bold text-slate-400 uppercase">Judul</span><p class="text-slate-800 font-medium">{{ $laporan->judul_laporan }}</p></div>
                            <div class="grid grid-cols-2 gap-4">
                                <div><span class="text-xs font-bold text-slate-400 uppercase">Jenis</span><p class="text-slate-700">{{ $laporan->jenis_laporan }}</p></div>
                                <div><span class="text-xs font-bold text-slate-400 uppercase">Tahun</span><p class="text-slate-700">{{ $laporan->tahun }}</p></div>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-slate-400 uppercase">Keterangan</span>
                                <p class="text-slate-600 bg-slate-50 p-3 rounded-lg mt-1 text-sm">{{ $laporan->keterangan ?? 'Tidak ada keterangan detail.' }}</p>
                            </div>
                            <div><span class="text-xs font-bold text-slate-400 uppercase">Status</span>
                                <div class="mt-1"><span class="px-2 py-1 text-xs font-bold rounded-full {{ $laporan->status == 'Selesai' ? 'bg-green-100 text-green-700' : ($laporan->status == 'Proses' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-600') }}">{{ $laporan->status }}</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-6 py-3 flex justify-end">
                        <button type="button" onclick="toggleModal('viewModal{{ $laporan->id }}')" class="text-sm text-slate-600 hover:text-slate-900 font-medium transition hover:bg-slate-200 px-3 py-1 rounded">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        @if($laporan->status !== 'Selesai')
        <div id="editModal{{ $laporan->id }}" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity opacity-0 animate-[fadeIn_0.3s_ease-out_forwards]" onclick="toggleModal('editModal{{ $laporan->id }}')"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full animate-zoom-in">
                    <form action="{{ route('pelaporan.update', $laporan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="bg-white px-6 py-6">
                            <div class="flex justify-between items-start border-b pb-3 mb-4">
                                <h3 class="text-lg font-bold text-slate-800">Edit Status Laporan</h3>
                                <button type="button" onclick="toggleModal('editModal{{ $laporan->id }}')" class="text-slate-400 hover:text-slate-600 transition hover:rotate-90">✕</button>
                            </div>
                            <div class="space-y-4">
                                <div><label class="block text-sm font-medium text-slate-700 mb-1">Judul Laporan</label><input type="text" name="judul_laporan" value="{{ $laporan->judul_laporan }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-slate-100 text-slate-500 cursor-not-allowed" readonly></div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Update Status Pengerjaan</label>
                                    <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                                        <option value="Pending" {{ $laporan->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Proses" {{ $laporan->status == 'Proses' ? 'selected' : '' }}>Sedang Diproses</option>
                                        <option value="Selesai" {{ $laporan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                </div>
                                <div><label class="block text-sm font-medium text-slate-700 mb-1">Keterangan (Edit jika perlu)</label><textarea name="keterangan" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none transition">{{ $laporan->keterangan }}</textarea></div>
                            </div>
                        </div>
                        <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse gap-2">
                            <button type="submit" class="w-full sm:w-auto inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-amber-500 text-base font-medium text-white hover:bg-amber-600 focus:outline-none transition transform active:scale-95">Simpan Perubahan</button>
                            <button type="button" onclick="toggleModal('editModal{{ $laporan->id }}')" class="w-full sm:w-auto inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none transition hover:bg-gray-100">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    @endforeach

    <script>
        function toggleModal(modalID){
            const modal = document.getElementById(modalID);
            if(modal.classList.contains('hidden')){
                modal.classList.remove('hidden');
            } else {
                modal.classList.add('hidden');
            }
        }

        // ==============================================
        // SCRIPT FILTER DINAMIS & UPDATE LINK PDF
        // ==============================================
        function filterTable() {
            const statusFilter = document.getElementById('statusFilter').value;
            const jenisFilter = document.getElementById('jenisFilter').value;
            const tahunFilter = document.getElementById('tahunFilter').value;

            const rows = document.querySelectorAll('#laporanTable tbody tr.status-row');

            rows.forEach(row => {
                const status = row.getAttribute('data-status');
                const jenis = row.getAttribute('data-jenis');
                const tahun = row.getAttribute('data-tahun');

                let matchStatus = (statusFilter === 'all' || status === statusFilter);
                let matchJenis = (jenisFilter === 'all' || jenis === jenisFilter);
                let matchTahun = (tahunFilter === 'all' || tahun === tahunFilter);

                if (matchStatus && matchJenis && matchTahun) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            // Update URL Tombol PDF agar menempelkan parameter filter
            const baseUrl = "{{ route('pelaporan.cetak') }}";
            const url = new URL(baseUrl, window.location.origin);
            
            if (statusFilter !== 'all') url.searchParams.append('status', statusFilter);
            if (jenisFilter !== 'all') url.searchParams.append('jenis_laporan', jenisFilter);
            if (tahunFilter !== 'all') url.searchParams.append('tahun', tahunFilter);
            
            document.getElementById('btnCetakPdf').href = url.toString();
        }

        function resetFilters() {
            document.getElementById('statusFilter').value = 'all';
            document.getElementById('jenisFilter').value = 'all';
            document.getElementById('tahunFilter').value = 'all';
            filterTable();
        }
        // ==============================================

        @if(session('success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            Toast.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                background: '#dcfce7',
                color: '#14532d',
                iconColor: '#16a34a'
            })
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan!',
                html: `
                    <ul class="text-left text-sm text-red-500">
                        @foreach($errors->all() as $error)
                            <li>- {{ $error }}</li>
                        @endforeach
                    </ul>
                `,
                confirmButtonColor: '#3b82f6'
            });
        @endif

        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Laporan Ini?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }

        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            if(preloader) {
                preloader.classList.add('hidden-preloader');
                setTimeout(() => { preloader.style.display = 'none'; }, 500);
            }
        });
    </script>
</body>
</html>

