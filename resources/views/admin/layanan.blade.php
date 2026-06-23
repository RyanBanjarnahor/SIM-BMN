<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Layanan - SIM BMN</title>
    
    <link rel="icon" type="image/png" href="{{ asset('img/biro.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hover-card { transition: all 0.3s ease; }
        .hover-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
        
        .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; opacity: 0; }
        @keyframes fadeInUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        #preloader { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: #ffffff; z-index: 9999; display: flex; justify-content: center; align-items: center; transition: opacity 0.5s ease-out, visibility 0.5s ease-out; }
        .spinner { width: 50px; height: 50px; border: 5px solid #e2e8f0; border-top: 5px solid #2563eb; border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .hidden-preloader { opacity: 0; visibility: hidden; }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }

        /* Kustomisasi Text File Upload agar estetik */
        input[type="file"]::file-selector-button {
            border: none; background: #eff6ff; color: #2563eb; padding: 8px 16px; border-radius: 9999px;
            font-weight: 600; font-size: 12px; cursor: pointer; transition: background 0.2s ease-in-out;
        }
        input[type="file"]::file-selector-button:hover { background: #dbeafe; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <div id="preloader">
        <div class="flex flex-col items-center gap-4">
            <div class="spinner"></div>
            <p class="text-slate-500 text-sm font-medium animate-pulse">Memuat Info Layanan...</p>
        </div>
    </div>

    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col transition-all duration-300 z-20">
            <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800 gap-3">
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-8 w-auto object-contain">
                <span class="font-bold text-lg tracking-tight">SIM BMN</span>
            </div>
            
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto custom-scrollbar">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                    <svg class="h-5 w-5 group-hover:text-blue-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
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
                
                <a href="{{ route('layanan.index') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-lg shadow-md transition-transform active:scale-95">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="font-medium">Info Layanan</span>
                </a>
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

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-100 p-6 md:p-8 custom-scrollbar">
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 animate-fade-in-up gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Pusat Informasi & Layanan</h1>
                    <p class="text-slate-500 mt-1">Panduan, dokumentasi kegiatan, dan kontak bantuan pengelola aset.</p>
                </div>

                <div class="flex items-center gap-4">
                    @if(auth()->check() && auth()->user()->role === 'superadmin')
                    <button onclick="openAddDokumentasiModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl shadow border border-blue-700 transition transform active:scale-95 flex items-center gap-2 text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Data
                    </button>
                    @endif

                    </div>
            </div>

            <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-slate-200 mb-8 animate-fade-in-up delay-100">
                <div class="mb-8 border-b border-slate-100 pb-5">
                    <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2.5">
                        <div class="p-2 bg-purple-100 text-purple-600 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        Dokumentasi Rapat & Kegiatan
                    </h3>
                    <p class="text-sm text-slate-500 mt-2 ml-[3.25rem]">Arsip dokumentasi pengelolaan Barang Milik Negara berdasarkan kategori.</p>
                </div>

                <div class="space-y-12">
                    @forelse(isset($dokumentasis) ? $dokumentasis->groupBy('kategori') : [] as $kategori => $items)
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-1.5 h-6 bg-blue-500 rounded-full"></span>
                            <h4 class="text-lg font-bold text-slate-800">{{ $kategori }}</h4>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                            @foreach($items as $item)
                            <div class="group rounded-2xl overflow-hidden border border-slate-200 hover-card bg-white relative flex flex-col h-full shadow-sm">
                                
                                <div class="aspect-video w-full overflow-hidden bg-slate-100 flex-shrink-0">
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto Kegiatan" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                                
                                <div class="p-5 flex-1 flex flex-col justify-between">
                                    <p class="text-sm font-bold text-slate-800 leading-snug line-clamp-2">{{ $item->judul }}</p>
                                    <p class="text-xs font-medium text-slate-500 mt-3">{{ $item->keterangan }}</p>
                                </div>

                                @if(auth()->check() && auth()->user()->role === 'superadmin')
                                <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <form action="{{ route('dokumentasi.destroy', $item->id) }}" method="POST" id="del-form-{{ $item->id }}">
                                        @csrf @method('DELETE')
                                        <button type="button" onclick="confirmDelete('{{ $item->id }}')" class="bg-white/90 backdrop-blur text-red-500 hover:bg-red-500 hover:text-white p-2 rounded-xl shadow-lg transition-colors border border-red-100" title="Hapus Foto">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                                @endif

                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    @empty
                    <div class="text-center py-16 px-4 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50">
                        <div class="w-16 h-16 bg-slate-200 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <h4 class="text-lg font-bold text-slate-700 mb-1">Belum Ada Dokumentasi</h4>
                        <p class="text-sm text-slate-500">Foto kegiatan dan laporan belum diunggah ke sistem.</p>
                        </div>
                    @endforelse

                </div>
            </div>

        </main>
    </div>

    <form id="mainUploadForm" action="{{ route('dokumentasi.store') ?? '#' }}" method="POST" enctype="multipart/form-data" style="display: none;">
        @csrf
        <input type="hidden" name="kategori" id="h_kategori">
        <input type="hidden" name="judul" id="h_judul">
        <input type="hidden" name="keterangan" id="h_keterangan">
        <input type="file" name="foto" id="h_foto">
    </form>

    <script>
        // Mematikan Preloader saat halaman selesai dimuat
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            preloader.classList.add('hidden-preloader');
            setTimeout(() => { preloader.style.display = 'none'; }, 500);
        });

        // --------------------------------------------------------
        // SWEETALERT: MODAL UPLOAD DOKUMENTASI
        // --------------------------------------------------------
        function openAddDokumentasiModal() {
            Swal.fire({
                title: '📸 Upload Dokumentasi',
                width: '500px',
                html: `
                    <div class="text-left space-y-4 mt-2">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Kategori Grup *</label>
                            <input type="text" id="swal_kategori" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white transition" placeholder="Contoh: Rapat Koordinasi Tahunan">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Judul / Nama Acara *</label>
                            <input type="text" id="swal_judul" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white transition" placeholder="Contoh: Pembahasan RKBMN 2026">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Keterangan Tambahan *</label>
                            <input type="text" id="swal_keterangan" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-sm outline-none focus:border-blue-500 focus:bg-white transition" placeholder="Contoh: 19 Jan 2026 • Kementerian Dalam Negeri">
                        </div>
                        <div class="pt-2 border-t border-slate-100">
                            <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Pilih Foto (JPG/PNG) *</label>
                            <input type="file" id="swal_foto" accept="image/png, image/jpeg, image/jpg" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'Simpan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#94a3b8',
                customClass: {
                    popup: 'rounded-2xl',
                    title: 'text-slate-800 font-bold',
                    actions: 'w-full px-4 gap-3',
                    confirmButton: 'w-full rounded-xl py-3 shadow-md',
                    cancelButton: 'w-full rounded-xl py-3'
                },
                preConfirm: () => {
                    const kategori = document.getElementById('swal_kategori').value;
                    const judul = document.getElementById('swal_judul').value;
                    const keterangan = document.getElementById('swal_keterangan').value;
                    const fotoInput = document.getElementById('swal_foto');

                    if (!kategori || !judul || !keterangan || fotoInput.files.length === 0) {
                        Swal.showValidationMessage('⚠️ Semua kolom form wajib diisi!');
                        return false;
                    }
                    return { kategori, judul, keterangan, fotoFile: fotoInput.files[0] };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const data = result.value;
                    
                    // Memindahkan value dari SweetAlert ke Hidden Form
                    document.getElementById('h_kategori').value = data.kategori;
                    document.getElementById('h_judul').value = data.judul;
                    document.getElementById('h_keterangan').value = data.keterangan;
                    
                    // Trick Javascript untuk memindahkan File
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(data.fotoFile);
                    document.getElementById('h_foto').files = dataTransfer.files;
                    
                    // Minta pengguna menunggu saat proses upload
                    Swal.fire({
                        title: 'Mengupload...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    // Submit form
                    document.getElementById('mainUploadForm').submit();
                }
            });
        }

        // --------------------------------------------------------
        // SWEETALERT: KONFIRMASI HAPUS
        // --------------------------------------------------------
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Dokumentasi?',
                text: "Foto dan data acara ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#cbd5e1',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-2xl', title: 'text-slate-800 font-bold' }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('del-form-' + id).submit();
                }
            });
        }

        // --------------------------------------------------------
        // SWEETALERT: NOTIFIKASI SUCCESS / ERROR (POP-UP TENGAH)
        // --------------------------------------------------------
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false, // Sembunyikan tombol OK
                timer: 2500, // Hilang otomatis dalam 2.5 detik
                backdrop: `rgba(15, 23, 42, 0.4)`, // Efek gelap di background
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-100',
                    title: 'text-slate-800 font-bold',
                }
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan!',
                html: '<ul class="text-left text-sm text-red-500 font-medium">@foreach($errors->all() as $error)<li class="mb-1">❌ {{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Tutup',
                backdrop: `rgba(15, 23, 42, 0.5)`,
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-red-100',
                    title: 'text-slate-800 font-bold',
                }
            });
        @endif
    </script>

</body>
</html>

