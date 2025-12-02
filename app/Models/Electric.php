<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Electric extends Model
{
    use HasFactory;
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

    public function getRecommendationStatusAttribute(): array
    {
        // Ambil nilai dari kolom 'Nilai'.
        // Jika 'Nilai' adalah null (kosong), maka akan dianggap 0.
        // Ini adalah kunci untuk memperbaiki error "Trying to access array offset on null".
        $nilai = $this->attributes['Nilai'] ?? 0;

        // Logika untuk menentukan teks dan warna badge
        if ($nilai == 0) {
            return ['text' => 'Belum Dinilai', 'class' => 'secondary'];
        }
        if ($nilai >= 1.77) {
            return ['text' => 'Diperpanjang', 'class' => 'success'];
        }
        if ($nilai >= 1.37 && $nilai <= 1.78) {
            return ['text' => 'Dipertimbangkan', 'class' => 'warning'];
        }

        // Kondisi terakhir jika nilai < 2
        return ['text' => 'Tidak Diperpanjang', 'class' => 'danger'];
    }

}