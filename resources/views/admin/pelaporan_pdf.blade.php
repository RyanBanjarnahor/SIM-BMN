<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pelaporan Barang BMN</title>
    <style>
        @page {
            size: A4 landscape; 
            margin: 1cm; 
        }
        body { 
            font-family: sans-serif; 
            font-size: 10pt; 
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
        }
        .header h2, .header h3 { margin: 0; padding: 0; }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }
        table, th, td { border: 1px solid black; }
        th { 
            background-color: #f2f2f2; 
            padding: 8px; 
            text-align: center; 
            font-weight: bold; 
            font-size: 9pt;
        }
        td { padding: 6px; vertical-align: middle; font-size: 9pt; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        
        /* WARNA STATUS SESUAI HALAMAN WEB */
        .status-pending { 
            color: #dc2626; /* Merah */
            font-weight: bold; 
        } 
        .status-proses { 
            color: #d97706; /* Kuning/Oranye */
            font-weight: bold; 
        } 
        .status-selesai { 
            color: #16a34a; /* Hijau */
            font-weight: bold; 
        } 
    </style>
</head>
<body>

    <div class="header">
        <h2>DAFTAR PELAPORAN BARANG MILIK NEGARA</h2>
        <h3>SIM BMN - BIRO KEUANGAN & ASET</h3>
        <p style="font-size: 9pt; margin-top: 5px;">Tanggal Cetak: {{ date('d/m/Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Judul Laporan</th>
                <th width="20%">Jenis Laporan</th>
                <th width="15%">Tanggal Laporan</th>
                <th width="10%">Tahun</th>
                <th width="15%">Keterangan</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $laporan)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="font-bold">{{ $laporan->judul_laporan }}</td>
                <td>{{ $laporan->jenis_laporan }}</td>
                <td class="text-center">
                    {{ $laporan->tanggal_laporan ? \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('d/m/Y') : '-' }}
                </td>
                <td class="text-center font-bold">{{ $laporan->tahun }}</td>
                <td>{{ $laporan->keterangan ?? '-' }}</td>
                <td class="text-center">
                    @php
                        // Logika penentuan class CSS berdasarkan string status
                        $statusText = strtoupper($laporan->status);
                        $class = '';
                        if($laporan->status == 'Pending') $class = 'status-pending';
                        elseif($laporan->status == 'Proses') $class = 'status-proses';
                        elseif($laporan->status == 'Selesai') $class = 'status-selesai';
                    @endphp
                    <span class="{{ $class }}">{{ $statusText }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 20px;">
                    Data pelaporan belum tersedia.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>



