<?php
namespace App\Http\Controllers;

use App\Exports\KaryawanExport;
use App\Models\Electric;
use App\Models\Logistic;
use App\Models\Maintenance;
use App\Models\Produksi;
use App\Models\Qc;
use App\Models\RiwayatPenilaian;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class KaryawanController extends Controller
{
    public function index()
    {
        $data = [
            "title"            => "Data Karyawan",
            "menuDatakaryawan" => "active",
        ];
        return view("datakaryawan", $data);
    }

    public function export()
    {
        // 1. Kumpulkan data dari setiap divisi DAN langsung ubah menjadi array
        $electric = Electric::all()->map(function ($karyawan) {
            // KUNCI PERUBAHAN: Ubah menjadi array agar data 'Divisi' pasti terbawa
            return [
                'model'  => $karyawan,
                'divisi' => 'Electric',
            ];
        });

        $produksi = Produksi::all()->map(function ($karyawan) {
            return [
                'model'  => $karyawan,
                'divisi' => 'Produksi',
            ];
        });

        $logistic = Logistic::all()->map(function ($karyawan) {
            return [
                'model'  => $karyawan,
                'divisi' => 'Logistic',
            ];
        });

        $mtc = Maintenance::all()->map(function ($karyawan) {
            return [
                'model'  => $karyawan,
                'divisi' => 'Maintenance',
            ];
        });

        $qc = Qc::all()->map(function ($karyawan) {
            return [
                'model'  => $karyawan,
                'divisi' => 'QC',
            ];
        });

        // 2. Gabungkan semua data
        $semuaKaryawan = collect([])
            ->merge($electric)
            ->merge($produksi)
            ->merge($logistic)
            ->merge($mtc)
            ->merge($qc);

        // 3. Tentukan nama file
        $fileName = 'Data-Penilaian-Semua-Karyawan-' . date('Y-m-d') . '.xlsx';

        // 4. Panggil export class
        return Excel::download(new KaryawanExport($semuaKaryawan), $fileName);
    }
    public function simpanRiwayatSemuaDivisi(Request $request)
    {
        // 1. Validasi input tahun dari modal
        $request->validate(['periode_tahun' => 'required|numeric']);
        $tahunPeriode = $request->periode_tahun;

        // 2. Definisikan semua model divisi
        $semuaDivisi = [
            'Electric'    => Electric::class,
            'Logistic'    => Logistic::class,
            'Maintenance' => Maintenance::class,
            'Produksi'    => Produksi::class,
            'QC'          => Qc::class,
        ];

        $totalDisimpan = 0;

        // 3. Lakukan perulangan untuk setiap divisi
        foreach ($semuaDivisi as $namaDivisi => $modelClass) {
            // Ambil semua karyawan yang sudah dinilai di divisi tersebut
            $karyawanDiDivisi = $modelClass::whereNotNull('Nilai')->where('Nilai', '>', 0)->get();

            // Lakukan perulangan untuk setiap karyawan di dalam divisi itu
            foreach ($karyawanDiDivisi as $karyawan) {
                RiwayatPenilaian::updateOrCreate(
                    [
                        'nik'           => $karyawan->NIK,
                        'periode_tahun' => $tahunPeriode,
                    ],
                    [
                        'nama'         => $karyawan->Nama,
                        'divisi'       => $namaDivisi,
                        'Absensi'      => $karyawan->Absensi,
                        'Kedisiplinan' => $karyawan->Kedisiplinan,
                        'Keterampilan' => $karyawan->Keterampilan,
                        'Inisiatif'    => $karyawan->Inisiatif,
                        'Sikap'        => $karyawan->Sikap,
                        'Nilai'        => $karyawan->Nilai,
                        'rekomendasi'  => $karyawan->recommendation_status['text'] ?? null, // Simpan juga rekomendasinya
                    ]
                );
                $totalDisimpan++;
            }
        }

        if ($totalDisimpan > 0) {
            return redirect()->back()->with('success', "$totalDisimpan data riwayat untuk tahun $tahunPeriode berhasil disimpan/diperbarui!");
        }

        return redirect()->back()->with('failed', 'Tidak ada data karyawan yang sudah dinilai untuk disimpan sebagai riwayat.');
    }
}