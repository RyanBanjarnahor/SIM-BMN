<?php

namespace App\Exports;
use App\Models\NeracaBmn; 
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class NeracaExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    public function array(): array
    {
        // 1. Ambil data menggunakan model yang SAMA PERSIS dengan View (NeracaBmn)
        $neracas = NeracaBmn::all();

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

        $data = [];
        $totalPerolehan = 0;
        $totalPenyusutan = 0;

        foreach ($kategoriAset as $label => $field) {
            $sumPerolehan = $neracas->sum('perolehan_' . $field);
            $sumPenyusutan = $neracas->sum('penyusutan_' . $field);
            
            $totalPerolehan += $sumPerolehan;
            $totalPenyusutan += $sumPenyusutan;

            $data[] = [
                $label,
                (float) $sumPerolehan,   
                (float) $sumPenyusutan   
            ];
        }

        // Baris kosong
        $data[] = ['', null, null];

        // Baris Total Keseluruhan
        $data[] = [
            'TOTAL KESELURUHAN',
            (float) $totalPerolehan,
            (float) $totalPenyusutan
        ];

        return $data;
    }

    public function headings(): array
    {
        return [
            'URAIAN AKUN ASET',
            'NILAI PEROLEHAN (RP)',
            'AKUMULASI PENYUSUTAN/AMORTISASI (RP)'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Styling header gelap, tulisan putih
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E293B']]
            ],
            // Styling baris total
            11 => [
                'font' => ['bold' => true]
            ],
        ];
    }

    // ==============================================================
    // KUNCI UTAMA: Kita suruh EXCEL yang memberi titik dan kurung!
    // ==============================================================
    public function columnFormats(): array
    {
        return [
            'B' => '#,##0',
            'C' => '#,##0;(#,##0)' 
        ];
    }
}




