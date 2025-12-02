<?php
namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KaryawanExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $karyawan;

    public function __construct(Collection $karyawan)
    {
        $this->karyawan = $karyawan;
    }

    public function collection()
    {
        return $this->karyawan->map(function ($item) {
            // 1. Ambil objek 'model' dari dalam array '$item'
            $model = $item['model'];

            // 2. Ambil 'divisi' dari dalam array '$item'
            $divisi = $item['divisi'];

            // 3. Sekarang gunakan variabel '$model' untuk mengakses data
            $rekomendasi = $model->recommendation_status['text'] ?? 'Belum Dinilai';

            return [
                'Nama'         => $model->Nama, //
                'NIK'          => $model->NIK,  //
                'Divisi'       => $divisi,
                'Absensi'      => $model->Absensi,
                'Kedisiplinan' => $model->Kedisiplinan,
                'Keterampilan' => $model->Keterampilan,
                'Inisiatif'    => $model->Inisiatif,
                'Sikap'        => $model->Sikap,
                'Nilai'        => number_format($model->Nilai ?? 0, 3),
                'Rekomendasi'  => $rekomendasi,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nama Karyawan',
            'NIK',
            'Divisi',
            'Absensi',
            'Kedisiplinan',
            'Keterampilan',
            'Inisiatif',
            'Sikap',
            'Nilai Akhir',
            'Rekomendasi',
        ];
    }
}
