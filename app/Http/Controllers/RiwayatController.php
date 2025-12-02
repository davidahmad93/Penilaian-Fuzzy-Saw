<?php
namespace App\Http\Controllers;

use App\Exports\RiwayatExport;
use App\Models\RiwayatPenilaian;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RiwayatController extends Controller
{
    /**
     * Menampilkan halaman riwayat dengan filter tahun dan divisi.
     */
    public function index(Request $request)
    {
        // 1. Ambil data untuk filter dropdown (tidak berubah)
        $availableYears     = RiwayatPenilaian::select('periode_tahun')->distinct()->orderBy('periode_tahun', 'desc')->pluck('periode_tahun');
        $availableDivisions = RiwayatPenilaian::select('divisi')->distinct()->orderBy('divisi', 'asc')->pluck('divisi');

        // 2. Siapkan query dasar
        $query = RiwayatPenilaian::query();

        // Terapkan filter tahun jika ada
        if ($request->filled('tahun')) {
            $query->where('periode_tahun', $request->tahun);
        }

        // Terapkan filter divisi jika ada
        if ($request->filled('divisi')) {
            $query->where('divisi', $request->divisi);
        }

        // ✅ BARU: Terapkan filter pencarian jika ada
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            // Gunakan closure 'where' agar tidak bentrok dengan filter lain
            $query->where(function ($q) use ($searchTerm) {
                $q->where('nik', 'like', '%' . $searchTerm . '%')
                    ->orWhere('nama', 'like', '%' . $searchTerm . '%');
            });
        }

        // 3. Ambil data akhir setelah semua filter diterapkan
        $riwayatData = $query->orderBy('periode_tahun', 'desc')->orderBy('nama')->paginate(25);

        return view('riwayat', [
            'title'              => 'Riwayat Penilaian Karyawan',
            'menuRiwayat'        => 'active',
            'riwayatData'        => $riwayatData,
            'availableYears'     => $availableYears,
            'availableDivisions' => $availableDivisions,
        ]);
    }

    /**
     * Menghapus satu data riwayat berdasarkan ID.
     */
    public function destroySingle($id)
    {
        $riwayat = RiwayatPenilaian::findOrFail($id);
        $riwayat->delete();

        return redirect()->back()->with('success', 'Satu data riwayat berhasil dihapus.');
    }

    /**
     * Menghapus semua data dari tabel riwayat.
     */
    public function destroyAll(Request $request)
    {
        // 1. Siapkan query dasar
        $query = RiwayatPenilaian::query();
        $pesan = 'Semua data riwayat'; // Pesan default

        // 2. Terapkan filter tahun jika dipilih
        if ($request->filled('tahun')) {
            $query->where('periode_tahun', $request->tahun);
            $pesan = "Riwayat tahun " . $request->tahun;
        }

        // 3. Terapkan filter divisi jika dipilih
        if ($request->filled('divisi')) {
            $query->where('divisi', $request->divisi);
            // Jika tahun juga dipilih, gabungkan pesannya
            $pesan .= ($request->filled('tahun')) ? " divisi " . $request->divisi : "Riwayat divisi " . $request->divisi;
        }

        // 4. Hitung berapa data yang akan dihapus sebelum dieksekusi
        $jumlahDihapus = $query->count();

        if ($jumlahDihapus > 0) {
            // 5. Eksekusi perintah hapus
            $query->delete();
            return redirect()->route('riwayat')->with('success', "$pesan berhasil dihapus secara permanen.");
        }

        return redirect()->back()->with('failed', 'Tidak ada data riwayat yang cocok dengan filter yang dipilih untuk dihapus.');
    }
    public function exportExcel(Request $request)
    {
        // 1. Siapkan query dasar
        $query = RiwayatPenilaian::query();

        // Terapkan filter tahun jika ada
        if ($request->filled('tahun')) {
            $query->where('periode_tahun', $request->tahun);
        }

        // Terapkan filter divisi jika ada
        if ($request->filled('divisi')) {
            $query->where('divisi', $request->divisi);
        }

        // 2. Ambil semua data yang cocok dengan filter
        $dataToExport = $query->orderBy('periode_tahun', 'desc')->orderBy('divisi')->get();

        // Jika tidak ada data, kembalikan pesan
        if ($dataToExport->isEmpty()) {
            return redirect()->back()->with('failed', 'Tidak ada data riwayat yang cocok dengan filter untuk diexport.');
        }

        // 3. Buat nama file yang dinamis
        $tahun    = $request->input('tahun', 'semua-tahun');
        $divisi   = $request->input('divisi', 'semua-divisi');
        $fileName = "riwayat-penilaian-{$tahun}-{$divisi}.xlsx";

        // 4. Download file
        return Excel::download(new RiwayatExport($dataToExport), $fileName);
    }
}