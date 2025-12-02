<?php
namespace Database\Seeders;

use App\Models\Hrd;
use Illuminate\Database\Seeder;

class Hrdseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Hrd::create([
            'Nama'         => 'Samuel',
            'NIK'          => '062101002',
            'Absensi'      => '75',
            'Kedisiplinan' => '75',
            'Keterampilan' => '75',
            'Inisiatif'    => '75',
            'Sikap'        => '75',

        ]);
        Hrd::create([
            'Nama'         => 'Samuel2',
            'NIK'          => '062101003',
            'Absensi'      => '50',
            'Kedisiplinan' => '75',
            'Keterampilan' => '50',
            'Inisiatif'    => '75',
            'Sikap'        => '75',

        ]);
    }
}