<?php
namespace Database\Seeders;

use App\Models\Produksi;
use Illuminate\Database\Seeder;

class Produksiseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Produksi::create([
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