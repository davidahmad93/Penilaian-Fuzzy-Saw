<?php
namespace Database\Seeders;

use App\Models\Electric;
use Illuminate\Database\Seeder;

class Electricseeder extends Seeder
{public function run()
    {
    Electric::create([
        'Nama'         => 'maintenance',
        'NIK'          => '062101002',
        'Absensi'      => 'Baik',
        'Kedisiplinan' => 'Baik',
        'Keterampilan' => 'Baik',
        'Inisiatif'    => 'Baik',
        'Sikap'        => 'Baik',

    ]);
    Electric::create([
        'Nama'         => 'Samuel',
        'NIK'          => '062101003',
        'Absensi'      => 'Baik',
        'Kedisiplinan' => 'Baik',
        'Keterampilan' => 'Baik',
        'Inisiatif'    => 'Baik',
        'Sikap'        => 'Baik',

    ]);

}}