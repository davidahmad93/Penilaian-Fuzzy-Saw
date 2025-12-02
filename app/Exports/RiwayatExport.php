<?php
namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RiwayatExport implements FromCollection, WithHeadings, ShouldAutoSize, WithMapping
{
    protected $data;

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Nama Karyawan', 'NIK', 'Divisi', 'Periode Tahun',
            'Absensi', 'Kedisiplinan', 'Keterampilan', 'Inisiatif', 'Sikap',
            'Nilai Akhir', 'Rekomendasi', 'Tanggal Disimpan',
        ];
    }

    /**
     * Memformat setiap baris data.
     */
    public function map($row): array
    {
        return [
            $row->nama,
            $row->nik,
            $row->divisi,
            $row->periode_tahun,
            $row->Absensi,
            $row->Kedisiplinan,
            $row->Keterampilan,
            $row->Inisiatif,
            $row->Sikap,
            number_format($row->Nilai, 3),
            $row->rekomendasi,
            $row->created_at->format('d-m-Y H:i:s'),
        ];
    }
}