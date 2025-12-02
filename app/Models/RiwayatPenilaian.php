<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPenilaian extends Model
{
    use HasFactory;

    protected $table = 'riwayat_penilaian';

    protected $fillable = [
        'nama',
        'nik',
        'divisi',
        'periode_tahun',
        'Absensi',
        'Kedisiplinan',
        'Keterampilan',
        'Inisiatif',
        'Sikap',
        'Nilai',
    ];
    public function getRecommendationStatusAttribute(): array
    {

        $nilai = $this->attributes['Nilai'] ?? 0;

        if ($nilai == 0) {
            return ['text' => 'Belum Dinilai', 'class' => 'secondary'];
        }
        if ($nilai >= 1.77) {
            return ['text' => 'Diperpanjang', 'class' => 'success'];
        }
        if ($nilai >= 1.37 && $nilai <= 1.78) {
            return ['text' => 'Dipertimbangkan', 'class' => 'warning'];
        }

        return ['text' => 'Tidak Diperpanjang', 'class' => 'danger'];
    }
}