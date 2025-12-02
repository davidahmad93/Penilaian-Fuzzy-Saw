<?php
namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\RiwayatPenilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProduksiController extends Controller
{
    public function produksi()
    {
        $data = [
            "title"            => "Data Karyawan Produksi",
            "menuDatakaryawan" => "active",
            "Produksi"         => Produksi::get(),
        ];
        return view("karyawan.produksi.dataproduksi", $data);
    }
    public function create()
    {
        $data = [
            "title"            => "Tambah Data Karyawan Produksi",
            "menuDatakaryawan" => "active",

        ];
        return view("karyawan.produksi.produksiplus", $data);
    }
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'Nama' => 'required|string',
            'NIK'  => 'required|numeric|min_digits:5|unique:produksis,NIK,',

        ], [
            'Nama.required'  => 'Nama wajib diisi.',
            'Nama.string'    => 'Nama harus berupa teks.',
            'NIK.required'   => 'NIK wajib diisi.',
            'NIK.numeric'    => 'NIK hanya boleh berisi angka.',
            'NIK.min_digits' => 'NIK harus memiliki minimal 5 digit.',
            'NIK.unique'     => 'NIK ini sudah terdaftar. Silakan gunakan NIK lain.',

        ]);
        $Produksi       = new Produksi;
        $Produksi->Nama = $request->Nama;
        $Produksi->NIK  = $request->NIK;

        $Produksi->save();

        // Simpan data ke database
        return redirect()->route("Produksi")->with("success", "Data Berhasil Ditambahkan");
    }
    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'Nama' => 'required|string',
            'NIK'  => 'required|numeric|min_digits:5|unique:produksis,NIK,' . $id,

        ], [
            'Nama.required'  => 'Nama wajib diisi.',
            'Nama.string'    => 'Nama harus berupa teks.',
            'NIK.required'   => 'NIK wajib diisi.',
            'NIK.numeric'    => 'NIK hanya boleh berisi angka.',
            'NIK.min_digits' => 'NIK harus memiliki minimal 5 digit.',
            'NIK.unique'     => 'NIK ini sudah terdaftar. Silakan gunakan NIK lain.',

        ]);
        $Produksi       = Produksi::findOrFail($id);
        $Produksi->Nama = $request->Nama;
        $Produksi->NIK  = $request->NIK;
        $Produksi->save();

        // Simpan data ke database
        return redirect()->route("Produksi")->with("success", "Data Berhasil Diedit");
    }
    public function edit($id)
    {
        $data = [
            "title"            => "Edit Data Karyawan",
            "menuDatakaryawan" => "active",
            "Produksi"         => Produksi::findOrFail($id),

        ];
        return view("karyawan/produksi/edit", $data);
    }
    public function reset($id)
    {
        // 1. Cari karyawan berdasarkan ID
        $karyawan = Produksi::findOrFail($id);

        // 2. Kosongkan semua kolom penilaiannya
        $karyawan->update([
            'Absensi'      => null,
            'Kedisiplinan' => null,
            'Keterampilan' => null,
            'Inisiatif'    => null,
            'Sikap'        => null,
            'Nilai'        => null,
        ]);

        // 3. Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Data penilaian untuk ' . $karyawan->Nama . ' berhasil direset.');
    }
    public function simpanRiwayatAll(Request $request)
    {
        // 1. Validasi input tahun dari modal
        $request->validate(['periode_tahun' => 'required|numeric']);

        // 2. Ambil semua karyawan yang sudah dinilai di divisi ini
        $semuaKaryawan = Produksi::whereNotNull('Nilai')->where('Nilai', '>', 0)->get();

        if ($semuaKaryawan->isEmpty()) {
            return redirect()->back()->with('failed', 'Tidak ada data karyawan yang sudah dinilai untuk disimpan.');
        }

        // 3. Lakukan perulangan untuk setiap karyawan
        foreach ($semuaKaryawan as $karyawan) {
            // --- INI ADALAH PERUBAHAN UTAMANYA ---
            RiwayatPenilaian::updateOrCreate(
                [
                    // a. Kunci Pencarian: Cari riwayat dengan NIK dan Tahun yang sama
                    'nik'           => $karyawan->NIK,
                    'periode_tahun' => $request->periode_tahun,
                ],
                [
                    // b. Data yang Diisi: Jika ditemukan, update dengan data ini.
                    //    Jika tidak, buat data baru dengan data ini.
                    'nama'         => $karyawan->Nama,
                    'divisi'       => 'Produksi', // Sesuaikan dengan divisi
                    'Absensi'      => $karyawan->Absensi,
                    'Kedisiplinan' => $karyawan->Kedisiplinan,
                    'Keterampilan' => $karyawan->Keterampilan,
                    'Inisiatif'    => $karyawan->Inisiatif,
                    'Sikap'        => $karyawan->Sikap,
                    'Nilai'        => $karyawan->Nilai,
                ]
            );
            // --- AKHIR DARI PERUBAHAN ---
        }

        return redirect()->back()->with('success', 'Semua riwayat penilaian untuk tahun ' . $request->periode_tahun . ' berhasil disimpan/diperbarui!');
    }

    public function input()
    {
        $karyawanBelumDinilai = Produksi::whereNull('Nilai')->orWhere('Nilai', 0)->get();

        $data = [
            "title"            => "Input Penilaian Karyawan Produksi",
            "inputperhitungan" => "active",
            "Produksi"         => $karyawanBelumDinilai,
        ];
        return view("karyawan.produksi.input", $data);
    }
    private $fuzzyWeightsSet = [
        'Rendah' => [0.1, 0.3, 0.5],
        'Sedang' => [0.3, 0.5, 0.7],
        'Tinggi' => [0.5, 0.7, 0.9],
    ];

    private $fuzzyBenefitSet = [
        'Sangat Baik'   => [90, 95, 100],
        'Baik'          => [70, 75, 80],
        'Cukup'         => [55, 60, 65],
        'Kurang'        => [30, 40, 50],
        'Sangat Kurang' => [10, 20, 30],
    ];

    private $fuzzyCostSet = [
        'Sangat Kurang' => [20, 22, 24],
        'Kurang'        => [15, 17, 19],
        'Cukup'         => [10, 12, 14],
        'Baik'          => [5, 7, 9],
        'Sangat Baik'   => [0, 2, 4],
    ];
    public function updateAll(Request $request)
    {
        $request->validate([
            'evaluations'                => 'required|array',
            'evaluations.*.Absensi'      => 'required|string',
            'evaluations.*.Kedisiplinan' => 'required|string',
            'evaluations.*.Keterampilan' => 'required|string',
            'evaluations.*.Inisiatif'    => 'required|string',
            'evaluations.*.Sikap'        => 'required|string',
        ]);

        foreach ($request->evaluations as $id => $scores) {
            $Produksi = Produksi::find($id);
            if ($Produksi) {
                $Produksi->update($scores);
            }
        }

        $this->recalculateAllScores();

        return redirect()->back()->with('success', 'Semua data penilaian berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $Produksi = Produksi::findOrFail($id);
        $Produksi->delete();
        $this->recalculateAllScores();

        return redirect()->route('Produksi')->with('success', 'Data berhasil dihapus');
    }

    private function recalculateAllScores()
    {
        DB::transaction(function () {
            $criteriaConfiguration = [
                'Absensi'      => ['weight' => 'Tinggi', 'type' => 'cost'],
                'Kedisiplinan' => ['weight' => 'Tinggi', 'type' => 'benefit'],
                'Keterampilan' => ['weight' => 'Sedang', 'type' => 'benefit'],
                'Inisiatif'    => ['weight' => 'Rendah', 'type' => 'benefit'],
                'Sikap'        => ['weight' => 'Sedang', 'type' => 'benefit'],
            ];
            $criteriaNames = array_keys($criteriaConfiguration);

            $crispWeights = [];
            foreach ($criteriaConfiguration as $criterion => $config) {
                $fuzzyTFN                 = $this->fuzzyWeightsSet[$config['weight']];
                $crispWeights[$criterion] = $this->defuzzifySimpleAverage($fuzzyTFN);
            }

            $allProduksi = Produksi::all();
            if ($allProduksi->isEmpty()) {
                return;
            }

            $allCrispScores = [];
            foreach ($allProduksi as $Produksi) {
                foreach ($criteriaNames as $criterion) {

                    //Tentukan tipe kriteria (benefit atau cost)
                    $type = $criteriaConfiguration[$criterion]['type'];

                    // Pilih himpunan fuzzy yang sesuai
                    $fuzzySetToUse = ($type == 'benefit') ? $this->fuzzyBenefitSet : $this->fuzzyCostSet;

                    //Lakukan lookup dan defuzzifikasi
                    $linguisticValue = $Produksi->{$criterion};
                    if ($linguisticValue && isset($fuzzySetToUse[$linguisticValue])) {
                        $fuzzyTFN                                  = $fuzzySetToUse[$linguisticValue];
                        $allCrispScores[$Produksi->id][$criterion] = $this->defuzzifySimpleAverage($fuzzyTFN);
                    } else {
                        $allCrispScores[$Produksi->id][$criterion] = 0; // Default jika tidak ada nilai
                    }

                }
            }

            $maxValues = [];
            $minValues = [];
            foreach ($criteriaNames as $criterion) {
                $columnValues          = array_column($allCrispScores, $criterion);
                $maxValues[$criterion] = ! empty($columnValues) ? max($columnValues) : 0;
                $minValues[$criterion] = ! empty($columnValues) ? min($columnValues) : 0;
            }

            foreach ($allProduksi as $Produksi) {
                $normalizedScores = [];
                foreach ($criteriaNames as $criterion) {
                    $crispScore = $allCrispScores[$Produksi->id][$criterion];
                    $type       = $criteriaConfiguration[$criterion]['type'];
                    if ($type == 'benefit') {
                        $max                          = $maxValues[$criterion];
                        $normalizedScores[$criterion] = $max > 0 ? $crispScore / $max : 0;
                    } else {
                        $min                          = $minValues[$criterion];
                        $normalizedScores[$criterion] = $crispScore > 0 ? $min / $crispScore : 0;
                    }
                }

                $finalScore = 0;
                foreach ($criteriaNames as $criterion) {
                    $finalScore += $crispWeights[$criterion] * $normalizedScores[$criterion];
                }

                DB::table('produksis')->where('id', $Produksi->id)->update(['Nilai' => $finalScore]);
            }
        });
    }

    private function defuzzifySimpleAverage(array $fuzzyNumber): float
    {
        return array_sum($fuzzyNumber) / 3;
    }
    public function resetAllPenilaian()
    {

        Produksi::query()->update([
            'Absensi'      => null,
            'Kedisiplinan' => null,
            'Keterampilan' => null,
            'Inisiatif'    => null,
            'Sikap'        => null,
            'Nilai'        => null,
        ]);

        return redirect()->route('Produksi')->with('success', 'SEMUA data penilaian berhasil direset.');
    }
}
