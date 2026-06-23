<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Satker; 

class SatkerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar 28 Singkatan Satker
        $daftarSatker = [
            'SETJEN', 'ITJEN', 'POLPUM', 'BINA ADWIL', 'OTDA', 
            'BINA PEMDES', 'DUKCAPIL', 'DKPP', 'BPSDM', 'BSKDN', 
            'BANGDA', 'KEUDA', 'IPDN PUSAT', 'IPDN JKT', 'IPDN SULUT', 
            'IPDN SULSEL', 'IPDN SUMBAR', 'IPDN KALBAR', 'IPDN NTB', 
            'IPDN PAPUA', 'BALAI DIY', 'BALAI MALANG', 'BALAI LAMPUNG', 
            'PPSDM DIY', 'PPSDM MKS', 'PPSDM BDG', 'PPSDM BKT', 'DAMKAR'
        ];

        $urut = 1;
        
        foreach ($daftarSatker as $singkatan) {
            $kodeUnit = '02.01.' . str_pad($urut, 2, '0', STR_PAD_LEFT);

            Satker::create([
                'nama'         => 'Bagian ' . $singkatan,
                'kode_unit'    => $kodeUnit,
                'singkatan'    => $singkatan,
                'lokasi'       => 'DKI Jakarta',
                'tugas_fungsi' => 'Tugas dan fungsi ' . $singkatan . ' telah diinput melalui sistem Seeder otomatis.',
            ]);

            $urut++;
        }
    }
}


