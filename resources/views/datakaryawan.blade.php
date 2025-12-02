@extends ('layouts.app')
@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="h3 text-gray-800 mb-0">
            <i class="fas fa-folder mr-2"></i>
            {{ $title }}
        </h1>

        <div class="btn-group" role="group" aria-label="Aksi Halaman">
            <a href="{{ route('Export') }}" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel mr-2"></i>
                Export
            </a>

            <button type="button" class="btn btn-sm btn-primary ml-2" data-toggle="modal"
                data-target="#modal-simpan-semua-divisi">
                <i class="fas fa-archive mr-2"></i>
                Arsipkan
            </button>
        </div>
    </div>

    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-dark text-uppercase mb-1">
                                Data Karyawan Maintenance
                            </div>
                        </div>
                        <a class="btn btn-info" href="{{ route('Mtc') }}" role="button">Lihat Data</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-dark text-uppercase mb-1">
                                Data Karyawan Produksi
                            </div>
                        </div>
                        <a class="btn btn-info" href="{{ route('Produksi') }}" role="button">Lihat Data</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-dark text-uppercase mb-1">
                                Data Karyawan Electrik
                            </div>
                        </div>
                        <a class="btn btn-info" href="{{ route('Electric') }}" role="button">Lihat Data</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-dark text-uppercase mb-1">
                                Data Karyawan Logistik
                            </div>
                        </div>
                        <a class="btn btn-info" href="{{ route('Logistic') }}" role="button">Lihat Data</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">


        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xl font-weight-bold text-dark text-uppercase mb-1">
                                Data Karyawan <br> QC
                            </div>
                        </div>
                        <a class="btn btn-info" href="{{ route('Qc') }}" role="button">Lihat Data</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- Modal simpan semua riwayat -->
<div class="modal fade" id="modal-simpan-semua-divisi" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Arsipkan Riwayat Semua Divisi</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            <form action="{{ route('karyawan.simpanRiwayat.semuaDivisi') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Anda akan menyimpan/memperbarui riwayat penilaian untuk <strong>semua karyawan dari semua
                            divisi</strong> yang sudah memiliki nilai. Pilih tahun periode untuk pengarsipan:</p>
                    <div class="form-group">
                        <label for="periode_tahun">Periode Tahun Arsip</label>
                        <select name="periode_tahun" class="form-control" required>
                            @for ($tahun = date('Y'); $tahun >= date('Y') - 5; $tahun--)
                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Ya, Arsipkan Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection