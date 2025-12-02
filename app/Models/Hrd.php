<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hrd extends Model
{
    protected $fillable = [
        'Nama',
        'NIK',
        'Absensi',
        'Kedisiplinan',
        'Keterampilan',
        'Inisiatif',
        'Sikap',
        'Nilai',

    ];
}