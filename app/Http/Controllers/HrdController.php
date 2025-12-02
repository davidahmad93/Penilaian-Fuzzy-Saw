<?php
namespace App\Http\Controllers;

use App\Models\Hrd;
use Illuminate\Http\Request;

class HrdController extends Controller
{
    public function Hrd()
    {
        $data = [
            "title"            => "Data Karyawan Hrd",
            "menuDatakaryawan" => "active",
            "Hrd"              => Hrd::get(),
        ];
        return view("karyawan.hrd.datahrd", $data);
    }
    public function create()
    {
        $data = [
            "title"            => "Tambah Data Karyawan Hrd",
            "menuDatakaryawan" => "active",

        ];
        return view("karyawan.hrd.hrdplus", $data);
    }
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'Nama'         => 'required|string',
            'NIK'          => 'required|numeric',
            'Absensi'      => 'nullable',
            'Kedisiplinan' => 'nullable',
            'Keterampilan' => 'nullable',
            'Inisiatif'    => 'nullable',
            'Sikap'        => 'nullable',
            'Nilai'        => 'nullable',
        ], [
            'Nama.required' => 'Nama wajib diisi.',
            'Nama.string'   => 'Nama harus berupa teks.',
            'NIK.numeric'   => 'NIK wajib diisi.',
            'NIK.string'    => 'NIK harus berupa teks.',
            'NIK.integer'   => 'NIK hanya boleh berisi angka.',

        ]);
        $Hrd               = new Hrd;
        $Hrd->Nama         = $request->Nama;
        $Hrd->NIK          = $request->NIK;
        $Hrd->Absensi      = $request->Absensi;
        $Hrd->Kedisiplinan = $request->Kedisiplinan;
        $Hrd->Keterampilan = $request->Keterampilan;
        $Hrd->Inisiatif    = $request->Inisiatif;
        $Hrd->Sikap        = $request->Sikap;
        $Hrd->Nilai        = $request->Nilai;
        $Hrd->save();

        // Simpan data ke database
        return redirect()->route("Hrd")->with("success", "Data Berhasil Ditambahkan");
    }
    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'Nama'         => 'required|string',
            'NIK'          => 'required|numeric',
            'Absensi'      => 'nullable',
            'Kedisiplinan' => 'nullable',
            'Keterampilan' => 'nullable',
            'Inisiatif'    => 'nullable',
            'Sikap'        => 'nullable',
            'Nilai'        => 'nullable',
        ], [
            'Nama.required' => 'Nama wajib diisi.',
            'Nama.string'   => 'Nama harus berupa teks.',
            'NIK.numeric'   => 'NIK wajib diisi.',
            'NIK.string'    => 'NIK harus berupa teks.',
            'NIK.integer'   => 'NIK hanya boleh berisi angka.',

        ]);
        $Hrd               = Hrd::findOrFail($id);
        $Hrd->Nama         = $request->Nama;
        $Hrd->NIK          = $request->NIK;
        $Hrd->Absensi      = $request->Absensi;
        $Hrd->Kedisiplinan = $request->Kedisiplinan;
        $Hrd->Keterampilan = $request->Keterampilan;
        $Hrd->Inisiatif    = $request->Inisiatif;
        $Hrd->Sikap        = $request->Sikap;
        $Hrd->Nilai        = $request->Nilai;
        $Hrd->save();

        // Simpan data ke database
        return redirect()->route("Hrd")->with("success", "Data Berhasil Diedit");
    }
    public function edit($id)
    {
        $data = [
            "title"            => "Edit Data Karyawan",
            "menuDatakaryawan" => "active",
            "Hrd"              => Hrd::findOrFail($id),

        ];
        return view("karyawan/hrd/edit", $data);
    }
    public function destroy($id)
    {
        $Hrd = Hrd::findOrFail($id);
        $Hrd->delete();
        return redirect()->route('Hrd')->with('success', 'Data berhasil dihapus');
    }
}
