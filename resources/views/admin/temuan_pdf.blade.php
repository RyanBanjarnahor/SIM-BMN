<!DOCTYPE html>
<html>
<head>
    <title>Laporan Temuan BMN</title>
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
        
        td { padding: 6px; vertical-align: top; font-size: 9pt; }
        
        /* Helper Classes */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .text-sm { font-size: 8pt; color: #555; }
        
        /* Warna Khusus */
        .text-red { color: #dc2626; font-weight: bold; } 
        
        /* Status Badges */
        .status-belum { color: #dc2626; font-weight: bold; text-transform: uppercase; } 
        .status-proses { color: #d97706; font-weight: bold; text-transform: uppercase; } 
        .status-selesai { color: #16a34a; font-weight: bold; text-transform: uppercase; } 
    </style>
</head>
<body>

    <div class="header">
        <h2>DAFTAR TEMUAN BARANG MILIK NEGARA</h2>
        <h3>SIM BMN - BIRO KEUANGAN & ASET</h3>
        <p style="font-size: 9pt; margin-top: 5px;">Tanggal Cetak: {{ date('d/m/Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="16%">No. LHP & Sumber</th>
                <th width="8%">Tanggal</th> <th width="22%">Uraian Temuan</th>
                <th width="15%">Komponen (Satker)</th>
                <th width="12%">Nilai Indikasi</th>
                <th width="13%">Penanggung Jawab</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($temuans as $temuan)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                
                <td>
                    <div class="font-bold">{{ $temuan->no_lhp }}</div>
                    <div class="text-sm">{{ $temuan->sumber }}</div>
                </td>

                <td class="text-center">
                    {{ \Carbon\Carbon::parse($temuan->tgl_temuan)->format('d/m/Y') }}
                </td>

                <td>
                    <div class="font-bold">{{ $temuan->judul }}</div>
                    <div style="margin-top: 4px;">{{ $temuan->uraian ?? '-' }}</div>
                </td>
                
                <td>
                    {{ $temuan->komponen ?? '-' }}
                </td>

                <td class="text-right text-red">
                    Rp {{ number_format($temuan->nilai_indikasi, 0, ',', '.') }}
                </td>

                <td>
                    {{ $temuan->penanggung_jawab ?? '-' }}
                </td>
                
                <td class="text-center">
                    @if($temuan->status == 'Belum TL')
                        <span class="status-belum">BELUM TL</span>
                    @elseif($temuan->status == 'Proses')
                        <span class="status-proses">PROSES</span>
                    @else
                        <span class="status-selesai">SELESAI</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding: 20px;">
                    Data temuan belum tersedia.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

