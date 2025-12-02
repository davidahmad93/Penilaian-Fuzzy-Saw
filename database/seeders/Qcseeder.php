<?php
namespace Database\Seeders;

use App\Models\Qc;
use Illuminate\Database\Seeder;

class Qcseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Qc::create([
            'Nama'         => 'Samuel',
            'NIK'          => '062101004',
            'Absensi'      => 'Baik',
            'Kedisiplinan' => 'Baik',
            'Keterampilan' => 'Baik',
            'Inisiatif'    => 'Baik',
            'Sikap'        => 'Baik',

        ]);
        Qc::create([
            'Nama'         => 'Samuel',
            'NIK'          => '062101003',
            'Absensi'      => 'Baik',
            'Kedisiplinan' => 'Baik',
            'Keterampilan' => 'Baik',
            'Inisiatif'    => 'Baik',
            'Sikap'        => 'Baik',

        ]);

    }
}