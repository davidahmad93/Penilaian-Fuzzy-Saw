<?php
namespace App\Http\Controllers;

use App\Models\Electric;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Mtccontroller extends Controller
{

    private $tfnbobot = [
        'Rendah' => [0.1, 0.3, 0.5],
        'Sedang' => [0.3, 0.5, 0.7],
        'Tinggi' => [0.5, 0.7, 0.9],
    ];

    // Aturan untuk Nilai BENEFIT (Makin tinggi makin bagus, contoh: Kerajinan)
    private $tipebenefit = [
        'Sangat Baik'   => [85, 95, 100],
        'Baik'          => [70, 75, 80],
        'Cukup'         => [55, 60, 65],
        'Buruk'         => [30, 40, 50],
        'Sangat Kurang' => [10, 20, 30],
    ];

    // Aturan untuk Nilai COST (Makin kecil makin bagus, contoh: Absensi/Bolos)
    // Di sini, 'Sangat Kurang' (jarang bolos) justru nilainya tinggi/bagus
    private $tipecost = [
        'Sangat Kurang' => [20, 22, 24],
        'Kurang'        => [15, 17, 19],
        'Cukup'         => [10, 12, 14],
        'Baik'          => [5, 7, 9],
        'Sangat Baik'   => [0, 2, 4],
    ];

    // ========================================================================
    // 2. FUNGSI UTAMA PENGHITUNG (MESINNYA)
    // ========================================================================

    public function updateAll(Request $request)
    {
        // Validasi input (memastikan data yang masuk benar)
        $request->validate([
            'evaluations' => 'required|array',
        ]);

        // 1. Simpan dulu data mentahnya (Kata-katanya: "Baik", "Cukup", dll)
        foreach ($request->evaluations as $id => $nilaiInput) {
            $karyawan = Electric::find($id);
            if ($karyawan) {
                $karyawan->update($nilaiInput);
            }
        }

        // 2. Setelah disimpan, nyalakan mesin hitung otomatis
        $this->hitungOtomatisFuzzySAW();

        return redirect()->back()->with('success', 'Data berhasil disimpan dan nilai akhir dihitung ulang!');
    }

    private function hitungOtomatisFuzzySAW()
    {
        DB::transaction(function () {

            $daftarKriteria = [
                'Absensi'      => ['bobot' => 'Tinggi', 'jenis' => 'cost'],    // Cost = makin kecil makin baik
                'Kedisiplinan' => ['bobot' => 'Tinggi', 'jenis' => 'benefit'], // Benefit = makin besar makin baik
                'Keterampilan' => ['bobot' => 'Sedang', 'jenis' => 'benefit'],
                'Inisiatif'    => ['bobot' => 'Rendah', 'jenis' => 'benefit'],
                'Sikap'        => ['bobot' => 'Sedang', 'jenis' => 'benefit'],
            ];
            $namaKriteria = array_keys($daftarKriteria);

            // B. HITUNG BOBOT TFN (CRISP)

            $bobotAngka = [];
            foreach ($daftarKriteria as $kriteria => $info) {
                $tigaAngkaFuzzy        = $this->tfnbobot[$info['bobot']];         // Ambil 3 angka (L, M, U)
                $bobotAngka[$kriteria] = $this->ubahKeSatuAngka($tigaAngkaFuzzy); // Jadikan 1 angka rata-rata
            }

            // Ambil semua data karyawan
            $semuaKaryawan = Electric::all();
            if ($semuaKaryawan->isEmpty()) {
                return;
            }

            // C. UBAH KATA-KATA PENILAIAN MENJADI ANGKA (FUZZIFIKASI & DEFUZZIFIKASI)
            // Mengubah "Baik" menjadi angka rata-rata (misal: 75)
            $matriksNilai = [];

            foreach ($semuaKaryawan as $karyawan) {
                foreach ($namaKriteria as $kriteria) {

                    // 1. Cek jenis kriterianya (Benefit atau Cost?)
                    $jenis = $daftarKriteria[$kriteria]['jenis'];

                    // 2. Pilih tipeyang sesuai
                    $tipeyangdipakai = ($jenis == 'benefit') ? $this->tipebenefit : $this->tipecost;

                    // 3. Ambil nilai kata-kata dari database (misal: "Baik")
                    $nilaiKata = $karyawan->{$kriteria};

                    // 4. Ubah kata menjadi angka
                    if ($nilaiKata && isset($tipeyangdipakai[$nilaiKata])) {
                        $tigaAngkaFuzzy                         = $tipeyangdipakai[$nilaiKata];
                        $matriksNilai[$karyawan->id][$kriteria] = $this->ubahKeSatuAngka($tigaAngkaFuzzy);
                    } else {
                        $matriksNilai[$karyawan->id][$kriteria] = 0; // Kalau kosong anggap 0
                    }
                }
            }

            // D. CARI NILAI MAKSIMAL DAN MINIMAL (UNTUK RUMUS NORMALISASI)
            $nilaiMax = [];
            $nilaiMin = [];

            foreach ($namaKriteria as $kriteria) {
                // Ambil semua nilai dari satu kolom kriteria
                $kumpulanNilai = array_column($matriksNilai, $kriteria);

                // Cari yang paling tinggi dan paling rendah
                $nilaiMax[$kriteria] = ! empty($kumpulanNilai) ? max($kumpulanNilai) : 0;
                $nilaiMin[$kriteria] = ! empty($kumpulanNilai) ? min($kumpulanNilai) : 0;
            }

            // E. HITUNG SKOR AKHIR (NORMALISASI x BOBOT)
            foreach ($semuaKaryawan as $karyawan) {
                $totalSkor = 0;

                foreach ($namaKriteria as $kriteria) {
                    $nilaiAsli        = $matriksNilai[$karyawan->id][$kriteria];
                    $jenis            = $daftarKriteria[$kriteria]['jenis'];
                    $nilaiNormalisasi = 0;

                    // Rumus SAW:
                    if ($jenis == 'benefit') {
                        // Rumus Benefit: Nilai Sendiri / Nilai Paling Tinggi
                        $pembagi          = $nilaiMax[$kriteria];
                        $nilaiNormalisasi = ($pembagi > 0) ? ($nilaiAsli / $pembagi) : 0;
                    } else {
                        // Rumus Cost: Nilai Paling Rendah / Nilai Sendiri
                        $nilaiNormalisasi = ($nilaiAsli > 0) ? ($nilaiMin[$kriteria] / $nilaiAsli) : 0;
                    }

                    // Kalikan dengan bobot kriteria
                    $totalSkor += $bobotAngka[$kriteria] * $nilaiNormalisasi;
                }

                // F. SIMPAN HASIL AKHIR KE DATABASE
                DB::table('mtcs')
                    ->where('id', $karyawan->id)
                    ->update(['Nilai' => $totalSkor]);
            }
        });
    }

    /**
     * Fungsi Pembantu: Mengubah 3 angka fuzzy menjadi 1 angka rata-rata.
     * Rumus: (Bawah + Tengah + Atas) / 3
     */
    private function ubahKeSatuAngka(array $tigaAngka): float
    {
        if (count($tigaAngka) < 3) {
            return 0;
        }

        return array_sum($tigaAngka) / 3;
    }
}
