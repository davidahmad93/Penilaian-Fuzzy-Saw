<?php
namespace Database\Seeders;

use App\Models\Maintenance;
use Illuminate\Database\Seeder;

class Mtcseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Maintenance::create([
            'Nama'         => 'Samuel',
            'NIK'          => '062101003',
            'Absensi'      => 'Baik',
            'Kedisiplinan' => 'Baik',
            'Keterampilan' => 'Baik',
            'Inisiatif'    => 'Baik',
            'Sikap'        => 'Baik',
        ]);
        Maintenance::create([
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