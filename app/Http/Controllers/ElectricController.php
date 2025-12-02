<?php
namespace App\Http\Controllers;

use App\Models\Electric;
use App\Models\RiwayatPenilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ElectricController extends Controller
{
    public function input()
    {
        $karyawanBelumDinilai = Electric::whereNull('Nilai')->orWhere('Nilai', 0)->get();

        $data = [
            "title"            => "Input Penilaian Karyawan Electric",
            "inputperhitungan" => "active",
            "Electric"         => $karyawanBelumDinilai,
        ];
        return view("karyawan.electric.input", $data);
    }
    public function electric()
    {
        $data = [
            "title"            => "Data Karyawan Electric",
            "menuDatakaryawan" => "active",
            "Electric"         => Electric::get(),
        ];
        return view("karyawan.electric.dataelectric", $data);
    }
    public function create()
    {
        $data = [
            "title"            => "Tambah Data Karyawan Electric",
            "menuDatakaryawan" => "active",

        ];
        return view("karyawan.electric.electricplus", $data);
    }
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'Nama' => 'required|string',
            'NIK'  => 'required|numeric|min_digits:5|unique:electrics,NIK,',

        ], [
            'Nama.required'  => 'Nama wajib diisi.',
            'Nama.string'    => 'Nama harus berupa teks.',
            'NIK.required'   => 'NIK wajib diisi.',
            'NIK.numeric'    => 'NIK hanya boleh berisi angka.',
            'NIK.min_digits' => 'NIK harus memiliki minimal 5 digit.',
            'NIK.unique'     => 'NIK ini sudah terdaftar. Silakan gunakan NIK lain.',

        ]);
        $Electric       = new Electric;
        $Electric->Nama = $request->Nama;
        $Electric->NIK  = $request->NIK;

        $Electric->save();

        // Simpan data ke database
        return redirect()->route("Electric")->with("success", "Data Berhasil Ditambahkan");
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'Nama' => 'required|string',
            'NIK'  => 'required|numeric|min_digits:5|unique:electrics,NIK,' . $id,

        ], [
            'Nama.required'  => 'Nama wajib diisi.',
            'Nama.string'    => 'Nama harus berupa teks.',
            'NIK.required'   => 'NIK wajib diisi.',
            'NIK.numeric'    => 'NIK hanya boleh berisi angka.',
            'NIK.min_digits' => 'NIK harus memiliki minimal 5 digit.',
            'NIK.unique'     => 'NIK ini sudah terdaftar. Silakan gunakan NIK lain.',

        ]);
        $Electric       = Electric::findOrFail($id);
        $Electric->Nama = $request->Nama;
        $Electric->NIK  = $request->NIK;

        $Electric->save();
        return redirect()->route("Electric")->with("success", "Data Berhasil Diedit");
    }

    public function edit($id)
    {
        $data = [
            "title"            => "Edit Data Karyawan",
            "menuDatakaryawan" => "active",
            "Electric"         => Electric::findOrFail($id),

        ];
        return view("karyawan/electric/edit", $data);
    }
    public function reset($id)
    {
        // 1. Cari karyawan berdasarkan ID
        $karyawan = Electric::findOrFail($id);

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

        $request->validate(['periode_tahun' => 'required|numeric']);

        $semuaKaryawan = Electric::whereNotNull('Nilai')->where('Nilai', '>', 0)->get();

        if ($semuaKaryawan->isEmpty()) {
            return redirect()->back()->with('failed', 'Tidak ada data karyawan yang sudah dinilai untuk disimpan.');
        }

        foreach ($semuaKaryawan as $karyawan) {

            RiwayatPenilaian::updateOrCreate(
                [

                    'nik'           => $karyawan->NIK,
                    'periode_tahun' => $request->periode_tahun,
                ],
                [

                    'nama'         => $karyawan->Nama,
                    'divisi'       => 'Electric',
                    'Absensi'      => $karyawan->Absensi,
                    'Kedisiplinan' => $karyawan->Kedisiplinan,
                    'Keterampilan' => $karyawan->Keterampilan,
                    'Inisiatif'    => $karyawan->Inisiatif,
                    'Sikap'        => $karyawan->Sikap,
                    'Nilai'        => $karyawan->Nilai,
                ]
            );

        }

        return redirect()->back()->with('success', 'Semua riwayat penilaian untuk tahun ' . $request->periode_tahun . ' berhasil disimpan/diperbarui!');
    }
    public function destroy($id)
    {
        $Electric = Electric::findOrFail($id);
        $Electric->delete();
        $this->recalculateAllScores();

        return redirect()->route('Electric')->with('success', 'Data berhasil dihapus');
    }
    private $fuzzyWeightsSet = [
        'Rendah' => [0.1, 0.3, 0.5],
        'Sedang' => [0.3, 0.5, 0.7],
        'Tinggi' => [0.5, 0.7, 0.9],
    ];

    private $fuzzyBenefitSet = [
        'Sangat Baik'   => [85, 95, 100],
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
            $Electric = Electric::find($id);
            if ($Electric) {
                $Electric->update($scores);
            }
        }

        $this->recalculateAllScores();

        return redirect()->back()->with('success', 'Semua data penilaian berhasil diperbarui!');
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

            $allElectrics = Electric::all();
            if ($allElectrics->isEmpty()) {
                return;
            }

            $allCrispScores = [];
            foreach ($allElectrics as $Electric) {
                foreach ($criteriaNames as $criterion) {

                    //Tentukan tipe kriteria (benefit atau cost)
                    $type = $criteriaConfiguration[$criterion]['type'];

                    // Pilih himpunan fuzzy yang sesuai
                    $fuzzySetToUse = ($type == 'benefit') ? $this->fuzzyBenefitSet : $this->fuzzyCostSet;

                    //Lakukan lookup dan defuzzifikasi
                    $linguisticValue = $Electric->{$criterion};
                    if ($linguisticValue && isset($fuzzySetToUse[$linguisticValue])) {
                        $fuzzyTFN                                  = $fuzzySetToUse[$linguisticValue];
                        $allCrispScores[$Electric->id][$criterion] = $this->defuzzifySimpleAverage($fuzzyTFN);
                    } else {
                        $allCrispScores[$Electric->id][$criterion] = 0; // Default jika tidak ada nilai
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

            foreach ($allElectrics as $Electric) {
                $normalizedScores = [];
                foreach ($criteriaNames as $criterion) {
                    $crispScore = $allCrispScores[$Electric->id][$criterion];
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

                DB::table('electrics')->where('id', $Electric->id)->update(['Nilai' => $finalScore]);
            }
        });
    }

    private function defuzzifySimpleAverage(array $fuzzyNumber): float
    {
        return array_sum($fuzzyNumber) / 3;
    }
    public function resetAllPenilaian()
    {

        Electric::query()->update([
            'Absensi'      => null,
            'Kedisiplinan' => null,
            'Keterampilan' => null,
            'Inisiatif'    => null,
            'Sikap'        => null,
            'Nilai'        => null,
        ]);

        return redirect()->route('Electric')->with('success', 'SEMUA data penilaian berhasil direset.');
    }
}
