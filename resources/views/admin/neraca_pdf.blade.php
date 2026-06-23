<!DOCTYPE html>
<html>
<head>
    <title>Laporan Neraca BMN</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #333; line-height: 1.4; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; table-layout: fixed; }
        th, td { border: 1px solid #cbd5e1; padding: 10px 8px; }
        th { background-color: #1e293b; color: white; text-align: center; font-weight: bold; text-transform: uppercase; font-size: 10px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-red { color: #dc2626; }
        .header { text-align: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #1e293b; }
        .header h1 { margin: 0; font-size: 16px; text-transform: uppercase; color: #0f172a; }
        .header p { margin: 4px 0; font-size: 12px; color: #475569; }
        .font-bold { font-weight: bold; }
        .bg-light { background-color: #f8fafc; }
        .footer { position: fixed; bottom: -20px; width: 100%; text-align: right; font-size: 9px; font-style: italic; color: #94a3b8; }
        
        .uraian-col { width: 40%; }
        .nilai-col { width: 30%; }
        
        .font-mono { font-family: 'Courier', monospace; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Posisi Neraca BMN (Aset Tetap)</h1>
        <p>Kementerian Dalam Negeri Republik Indonesia</p>
        <p>Per Tanggal: {{ date('d F Y') }}</p>
    </div>

    @if(isset($chartImage) && $chartImage != null)
    <div style="text-align: center; margin-bottom: 30px;">
        <h3 style="font-size: 12px; text-transform: uppercase; margin-bottom: 10px; color: #1e293b;">Visualisasi Grafik Neraca</h3>
        <img src="{{ $chartImage }}" style="width: 100%; max-height: 250px; border: 1px solid #cbd5e1; padding: 15px; border-radius: 8px; background-color: #fff;">
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th class="uraian-col">Uraian Akun Aset</th>
                <th class="nilai-col">Nilai Perolehan (Rp)</th>
                <th class="nilai-col">Akumulasi Penyusutan/Amortisasi (Rp)</th>
            </tr>
        </thead>
        <tbody>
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

                $dataCollection = collect($riwayatNeracas ?? []);
            @endphp

            @foreach($kategoriAset as $label => $field)
                @php 
                    $totalPerolehan = $dataCollection->sum('perolehan_' . $field);
                    $totalPenyusutan = $dataCollection->sum('penyusutan_' . $field);
                @endphp
                <tr class="{{ $loop->even ? 'bg-light' : '' }}">
                    <td class="font-bold">{{ $label }}</td>
                    <td class="text-right font-mono">{{ number_format($totalPerolehan, 0, ',', '.') }}</td>
                    <td class="text-right text-red font-mono">
                        @if($totalPenyusutan > 0)
                            ({{ number_format($totalPenyusutan, 0, ',', '.') }})
                        @else
                            0
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis melalui SIM BMN pada {{ date('d/m/Y H:i:s') }}
    </div>
</body>
</html>