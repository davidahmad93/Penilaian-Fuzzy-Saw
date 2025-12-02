<?php
namespace App\Http\Controllers;

use App\Models\Electric;
use App\Models\Logistic;

// Impor semua model yang Anda butuhkan
use App\Models\Maintenance;
use App\Models\Produksi;
use App\Models\Qc;
use App\Models\User;
// use App\Models\Hrd; // Anda bilang HRD tidak dipakai lagi
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // --- ✅ KUNCI PERBAIKAN: Buat variabelnya di sini ---
        $dataProgress = [];
        // ----------------------------------------------------

        $data = [
            "title"         => "Dashboard",
            "menuDashboard" => "active",
            "totalUser"     => User::count(),
        ];

        // JIKA YANG LOGIN ADALAH ADMIN
        if ($user->isAdmin()) {
            $totalElectric = Electric::count();
            $totalLogistic = Logistic::count();
            $totalMtc      = Maintenance::count();
            $totalProduksi = Produksi::count();
            $totalQc       = Qc::count();

            $totalSemuaKaryawan = $totalElectric + $totalLogistic + $totalMtc + $totalProduksi + $totalQc;

            $semuaDivisi = [
                'Electric'    => ['model' => Electric::class, 'nama' => 'Divisi Electric'],
                'Logistic'    => ['model' => Logistic::class, 'nama' => 'Divisi Logistik'],
                'Maintenance' => ['model' => Maintenance::class, 'nama' => 'Divisi Maintenance'],
                'Produksi'    => ['model' => Produksi::class, 'nama' => 'Divisi Produksi'],
                'QC'          => ['model' => Qc::class, 'nama' => 'Divisi QC'],
            ];

            foreach ($semuaDivisi as $divisi) {
                $model          = $divisi['model'];
                $totalKaryawan  = $model::count();
                $sudahDinilai   = $model::whereNotNull('Nilai')->where('Nilai', '>', 0)->count();
                $persentase     = ($totalKaryawan > 0) ? ($sudahDinilai / $totalKaryawan) * 100 : 0;
                $dataProgress[] = ['nama' => $divisi['nama'], 'persentase' => $persentase];
            }

            $data = array_merge($data, [
                "totalMtc"           => $totalMtc, "totalProduksi" => $totalProduksi, "totalElectric" => $totalElectric,
                "totalLogistic"      => $totalLogistic, "totalQc"  => $totalQc,
                "totalSemuaKaryawan" => $totalSemuaKaryawan,
            ]);
        }

        // JIKA YANG LOGIN ADALAH KABAG
        elseif ($user->isKabag()) {
            $mapDivisi = [
                'Electric'    => Electric::class, 'Logistik'    => Logistic::class,
                'Maintenance' => Maintenance::class, 'Produksi' => Produksi::class,
                'QC'          => Qc::class,
            ];

            $modelDivisiKabag    = $mapDivisi[$user->divisi] ?? null;
            $totalKaryawanDivisi = 0;

            if ($modelDivisiKabag) {
                $totalKaryawanDivisi = $modelDivisiKabag::count();
                $sudahDinilai        = $modelDivisiKabag::whereNotNull('Nilai')->where('Nilai', '>', 0)->count();
                $persentase          = ($totalKaryawanDivisi > 0) ? ($sudahDinilai / $totalKaryawanDivisi) * 100 : 0;
                $dataProgress[]      = ['nama' => 'Progress Divisi ' . $user->divisi, 'persentase' => $persentase];
            }

            $data = array_merge($data, [
                "totalKaryawanDivisi" => $totalKaryawanDivisi,
            ]);
        }

        // --- ✅ KUNCI PERBAIKAN: Kirim $progressData di sini ---
        $data['progressData'] = $dataProgress;
        // --------------------------------------------------------

        return view("dashboard", $data);
    }
    public function input()
    {
        $data = [
            "title"            => "Input Data Perhitungan",
            "inputperhitungan" => "active",
        ];
        return view("inputperhitungan", $data);
    }
}
