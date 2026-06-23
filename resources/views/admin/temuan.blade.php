<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Temuan BMN - SIM BMN</title>
    
    <link rel="icon" type="image/png" href="{{ asset('img/biro.png') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }

        /* PRELOADER STYLES */
        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #ffffff;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #e2e8f0;
            border-top: 5px solid #2563eb;
            border-radius: 50%;
            animation: spin 1s linear infinite;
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

        .hover-card { transition: all 0.3s ease; }
        .hover-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    {{-- DEFINISI OPSI DROPDOWN COMPONENT (SATKER) AGAR KONSISTEN --}}
    @php
        $satkerOptions = [
            'Sekretariat Jenderal',
            'Inspektorat Jenderal',
            'Ditjen Politik & PUM',
            'Ditjen Bina Administrasi Kewilayahan',
            'Ditjen Otonomi Daerah',
            'Ditjen Bina Pembangunan Daerah',
            'Ditjen Bina Keuangan Daerah',
            'Ditjen Pemerintahan Desa',
            'Ditjen Kependudukan Dan Pencatatan Sipil',
            'Institut Pemerintahan Dalam Negeri',
            'Badan Pengembangan Sumber Daya Manusia'
        ];
    @endphp

    <div id="preloader">
        <div class="flex flex-col items-center gap-4">
            <div class="spinner"></div>
            <p class="text-slate-500 text-sm font-medium animate-pulse">Memuat Data Temuan...</p>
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

                <a href="{{ route('pelaporan.index') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                    <svg class="h-5 w-5 group-hover:text-blue-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <span class="font-medium">Pelaporan Barang</span>
                </a>
                
                 <a href="{{ route('temuan.index') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-lg shadow-md transition-transform active:scale-95">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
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
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Temuan Hasil Pemeriksaan</h1>
                    <p class="text-slate-500 mt-1">Daftar temuan audit (BPK/Inspektorat) terkait BMN.</p>
                </div>
                
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('temuan.cetak') }}" target="_blank" class="bg-slate-800 hover:bg-slate-900 text-white font-bold py-2.5 px-5 rounded-lg shadow-md flex items-center gap-2 transition transform active:scale-95 hover:shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 00-2-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak PDF
                    </a>

                    <button onclick="toggleModal('temuanModal')" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-5 rounded-lg shadow-md flex items-center gap-2 transition transform active:scale-95 hover:shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Catat Temuan
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4 hover-card animate-fade-in-up delay-100">
                    <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 font-bold text-xl animate-pulse">{{ $stats['total'] }}</div>
                    <div><p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Total Temuan</p><p class="text-sm text-slate-400">Tahun Anggaran 2026</p></div>
                </div>
                <div class="bg-white p-5 rounded-xl border-l-4 border-red-500 shadow-sm flex items-center gap-4 hover-card animate-fade-in-up delay-200">
                    <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center text-red-600 font-bold text-xl">{{ $stats['belum_tl'] }}</div>
                    <div><p class="text-xs text-red-600 uppercase font-bold tracking-wider">Belum Ditindaklanjuti</p><p class="text-sm text-slate-400">Butuh Perhatian Segera</p></div>
                </div>
                <div class="bg-white p-5 rounded-xl border-l-4 border-yellow-500 shadow-sm flex items-center gap-4 hover-card animate-fade-in-up delay-300">
                    <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600 font-bold text-xl">{{ $stats['proses'] }}</div>
                    <div><p class="text-xs text-yellow-600 uppercase font-bold tracking-wider">Dalam Proses</p><p class="text-sm text-slate-400">Verifikasi Dokumen</p></div>
                </div>
                <div class="bg-white p-5 rounded-xl border-l-4 border-green-500 shadow-sm flex items-center gap-4 hover-card animate-fade-in-up delay-300">
                    <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold text-xl">{{ $stats['selesai'] }}</div>
                    <div><p class="text-xs text-green-600 uppercase font-bold tracking-wider">Selesai (Closed)</p><p class="text-sm text-slate-400">Tuntas</p></div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden animate-fade-in-up delay-100 hover-card mb-6 p-4">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-slate-600">Filter Status:</span>
                    <select id="statusFilter" onchange="filterTable()" class="px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 bg-slate-50 cursor-pointer">
                        <option value="all">Semua Status</option>
                        <option value="Belum TL">Belum TL</option>
                        <option value="Proses">Proses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden animate-fade-in-up delay-300 hover-card">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200" id="temuanTable">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">No. LHP & Sumber</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Uraian Temuan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Komponen (Satker)</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nilai Indikasi</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Penanggung Jawab</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Status TL</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @foreach($temuans as $temuan)
                            <tr class="hover:bg-slate-50 transition duration-200 status-row" data-status="{{ $temuan->status }}">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-slate-900">{{ $temuan->no_lhp }}</div>
                                    <div class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                        {{ $temuan->sumber }}
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2 text-sm text-slate-600 bg-slate-50 px-2.5 py-1.5 rounded-md border border-slate-200 w-fit">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span class="font-medium">{{ $temuan->tgl_temuan }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-700 max-w-xs truncate">{{ $temuan->judul }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">
                                    <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs font-bold border border-blue-100">
                                        {{ $temuan->komponen ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-mono text-red-600 font-bold">Rp {{ number_format($temuan->nilai_indikasi, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $temuan->penanggung_jawab }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $badgeClass = match($temuan->status) {
                                            'Selesai' => 'bg-green-100 text-green-700 border-green-200',
                                            'Proses' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                            default => 'bg-red-100 text-red-700 border-red-200',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full border {{ $badgeClass }}">{{ $temuan->status }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end gap-2">
                                        <button onclick="toggleModal('viewModal{{ $temuan->id }}')" class="p-1.5 rounded-md text-blue-600 hover:bg-blue-50 transition transform hover:scale-110" title="Lihat Detail">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                        <button onclick="toggleModal('editModal{{ $temuan->id }}')" class="p-1.5 rounded-md text-amber-600 hover:bg-amber-50 transition transform hover:scale-110" title="Edit Temuan">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <form id="delete-form-{{ $temuan->id }}" action="{{ route('temuan.destroy', $temuan->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete('{{ $temuan->id }}')" class="p-1.5 rounded-md text-red-600 hover:bg-red-50 transition transform hover:scale-110" title="Hapus Temuan">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="temuanModal" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity opacity-0 animate-[fadeIn_0.3s_ease-out_forwards]" onclick="toggleModal('temuanModal')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full animate-zoom-in">
                <form action="{{ route('temuan.store') }}" method="POST"> 
                    @csrf
                    <div class="bg-white px-6 pt-6 pb-4">
                        <div class="flex justify-between items-center mb-5 border-b pb-3">
                            <h3 class="text-lg leading-6 font-bold text-slate-900">Input Temuan Pemeriksaan</h3>
                            <button type="button" onclick="toggleModal('temuanModal')" class="text-slate-400 hover:text-slate-500 transition hover:rotate-90">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">No LHP / Surat Tugas</label>
                                    <input type="text" name="no_lhp" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Temuan</label>
                                    <input type="date" name="tgl_temuan" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition" required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Judul Temuan</label>
                                <input type="text" name="judul" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition" required>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-slate-600 mb-1">Komponen (Satker) <span class="text-red-500">*</span></label>
                                <select name="komponen" id="komponen" required class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-red-500 focus:outline-none transition">
                                    <option value="" disabled selected>-- Pilih Satuan Kerja --</option>
                                    @foreach($satkerOptions as $satker)
                                        <option value="{{ $satker }}">{{ $satker }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Uraian Temuan</label>
                                <textarea name="uraian" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition"></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Sumber Audit</label>
                                    <select name="sumber" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white focus:ring-2 focus:ring-red-500 focus:outline-none transition">
                                        <option value="BPK RI">BPK RI</option>
                                        <option value="Inspektorat">Inspektorat</option>
                                        <option value="Audit Internal">Audit Internal</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Nilai Indikasi (Rp)</label>
                                    <input type="number" name="nilai_indikasi" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Penanggung Jawab</label>
                                <input type="text" name="penanggung_jawab" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition">
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse gap-2">
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none transition transform active:scale-95">Simpan Temuan</button>
                        <button type="button" onclick="toggleModal('temuanModal')" class="w-full sm:w-auto inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none transition hover:bg-gray-100">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach($temuans as $temuan)
        <div id="viewModal{{ $temuan->id }}" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
             <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity opacity-0 animate-[fadeIn_0.3s_ease-out_forwards]" onclick="toggleModal('viewModal{{ $temuan->id }}')"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full animate-zoom-in">
                    <div class="bg-white px-6 py-6">
                        <div class="flex justify-between items-start border-b pb-3 mb-4">
                            <h3 class="text-lg font-bold text-slate-800">Detail Temuan</h3>
                            <button onclick="toggleModal('viewModal{{ $temuan->id }}')" class="text-slate-400 hover:text-slate-600 transition hover:rotate-90">✕</button>
                        </div>
                        <div class="space-y-3">
                            <div><span class="text-xs font-bold text-slate-400 uppercase">Judul</span><p class="text-slate-800 font-medium">{{ $temuan->judul }}</p></div>
                            <div><span class="text-xs font-bold text-slate-400 uppercase">No LHP</span><p class="text-slate-700">{{ $temuan->no_lhp }} ({{ $temuan->sumber }})</p></div>
                            <div><span class="text-xs font-bold text-slate-400 uppercase">Tanggal Temuan</span><p class="text-slate-700">{{ $temuan->tgl_temuan }}</p></div>
                            <div><span class="text-xs font-bold text-slate-400 uppercase">Komponen (Satker)</span><p class="text-slate-700 bg-slate-50 px-2 py-1 rounded inline-block border border-slate-200">{{ $temuan->komponen ?? '-' }}</p></div>
                            <div><span class="text-xs font-bold text-slate-400 uppercase">Nilai Indikasi</span><p class="text-red-600 font-mono font-bold">Rp {{ number_format($temuan->nilai_indikasi, 0, ',', '.') }}</p></div>
                            <div><span class="text-xs font-bold text-slate-400 uppercase">Penanggung Jawab</span><p class="text-slate-700">{{ $temuan->penanggung_jawab }}</p></div>
                            <div><span class="text-xs font-bold text-slate-400 uppercase">Status</span><p class="text-slate-800 font-medium">{{ $temuan->status }}</p></div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-6 py-3 flex justify-end">
                        <button type="button" onclick="toggleModal('viewModal{{ $temuan->id }}')" class="text-sm text-slate-600 hover:text-slate-900 font-medium px-3 py-1 rounded hover:bg-slate-200">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="editModal{{ $temuan->id }}" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity opacity-0 animate-[fadeIn_0.3s_ease-out_forwards]" onclick="toggleModal('editModal{{ $temuan->id }}')"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full animate-zoom-in">
                    <form action="{{ route('temuan.update', $temuan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="bg-white px-6 py-6">
                            <div class="flex justify-between items-start border-b pb-3 mb-4">
                                <h3 class="text-lg font-bold text-slate-800">Edit Data Temuan</h3>
                                <button type="button" onclick="toggleModal('editModal{{ $temuan->id }}')" class="text-slate-400 hover:text-slate-600 transition hover:rotate-90">✕</button>
                            </div>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">No LHP / Surat Tugas</label>
                                        <input type="text" name="no_lhp" value="{{ $temuan->no_lhp }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Temuan</label>
                                        <input type="date" name="tgl_temuan" value="{{ $temuan->tgl_temuan }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition" required>
                                    </div>
                                </div>

                                <div><label class="block text-sm font-medium text-slate-700 mb-1">Judul Temuan</label><input type="text" name="judul" value="{{ $temuan->judul }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg"></div>
                                
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">Komponen (Satker) <span class="text-red-500">*</span></label>
                                    <select name="komponen" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm outline-none focus:border-blue-500 bg-white">
                                        @foreach($satkerOptions as $satker)
                                            <option value="{{ $satker }}" {{ $temuan->komponen == $satker ? 'selected' : '' }}>{{ $satker }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Uraian Temuan</label>
                                    <textarea name="uraian" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:outline-none transition">{{ $temuan->uraian }}</textarea>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1">Sumber Audit</label>
                                        <select name="sumber" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                                            <option value="BPK RI" {{ $temuan->sumber == 'BPK RI' ? 'selected' : '' }}>BPK RI</option>
                                            <option value="Inspektorat" {{ $temuan->sumber == 'Inspektorat' ? 'selected' : '' }}>Inspektorat</option>
                                            <option value="Audit Internal" {{ $temuan->sumber == 'Audit Internal' ? 'selected' : '' }}>Audit Internal</option>
                                        </select>
                                    </div>
                                    <div><label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                                        <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg bg-white">
                                            <option value="Belum TL" {{ $temuan->status == 'Belum TL' ? 'selected' : '' }}>Belum TL</option>
                                            <option value="Proses" {{ $temuan->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                                            <option value="Selesai" {{ $temuan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div><label class="block text-sm font-medium text-slate-700 mb-1">Nilai Indikasi</label><input type="number" name="nilai_indikasi" value="{{ $temuan->nilai_indikasi }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg"></div>
                                    <div><label class="block text-sm font-medium text-slate-700 mb-1">Penanggung Jawab</label><input type="text" name="penanggung_jawab" value="{{ $temuan->penanggung_jawab }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg"></div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse gap-2">
                            <button type="submit" class="w-full sm:w-auto inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-amber-500 text-base font-medium text-white hover:bg-amber-600 focus:outline-none transition transform active:scale-95">Simpan Perubahan</button>
                            <button type="button" onclick="toggleModal('editModal{{ $temuan->id }}')" class="w-full sm:w-auto inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none transition hover:bg-gray-100">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        // Preloader
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            preloader.classList.add('hidden-preloader');
            setTimeout(() => { preloader.style.display = 'none'; }, 500);
        });

        // Modal Toggle
        function toggleModal(modalID){
            const modal = document.getElementById(modalID);
            if(modal.classList.contains('hidden')){ modal.classList.remove('hidden'); } else { modal.classList.add('hidden'); }
        }

        // Logic Filter Tabel Client-Side
        function filterTable() {
            const statusFilter = document.getElementById('statusFilter').value;
            const rows = document.querySelectorAll('#temuanTable tbody tr');

            rows.forEach(row => {
                const status = row.getAttribute('data-status');
                
                if (statusFilter === 'all' || status === statusFilter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // SweetAlert2 for Delete Confirmation
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Temuan Ini?',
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

        // SweetAlert2 for Success Notification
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
    </script>
</body>
</html>
