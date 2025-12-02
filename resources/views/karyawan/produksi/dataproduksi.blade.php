@extends ('layouts.app')
@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        <i class=" fas fa-folder mr-2"> </i>
        {{ $title }}
    </h1>
    <div class="card-header">

        <div class="d-flex flex-wrap">
            <div class="mr-2 mb-2">
                <a href="{{ route('datakaryawan') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>

            <div class="mr-2 mb-2">
                <a href="{{ route('Produksicreate') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Data
                </a>
            </div>
            <div class="mr-2 mb-2">
                <button type="button" class="btn btn-sm btn-info" data-toggle="modal"
                    data-target="#modal-simpan-riwayat-all">
                    <i class="fas fa-save mr-2"></i> Simpan Riwayat
                </button>
            </div>

            <div class="mb-2">
                <form action="{{ route('produksi.reset.all') }}" method="POST" id="form-reset-all">
                    @csrf
                    <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                        data-target="#modal-reset-all">
                        <i class="fas fa-undo mr-2"></i>
                        Reset Semua Penilaian
                    </button>
                </form>
            </div>

        </div>
    </div>

</div>
<div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr class="text-center bg-info text-white">
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Absensi</th>
                    <th>Kedisiplinan</th>
                    <th>Keterampilan</th>
                    <th>Inisiatif</th>
                    <th>Sikap</th>
                    <th>Nilai</th>
                    <th>Rekomendasi</th>
                    <th><i class=" fas fa-cog"> </i> Edit</th>


                </tr>
            </thead>

            <tbody>
                @foreach ( $Produksi as $item )
                <tr class="text-center">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item-> Nama }}</td>
                    <td>{{ $item-> NIK }}</td>
                    <td>{{ $item-> Absensi }}</td>
                    <td>{{ $item-> Kedisiplinan }}</td>
                    <td>{{ $item-> Keterampilan}}</td>
                    <td>{{ $item-> Inisiatif}}</td>
                    <td>{{ $item-> Sikap}}</td>
                    <td><b>{{ number_format($item->Nilai, 2) }}</b></td>
                    <td>
                        @php
                        $status = $item->recommendation_status;
                        @endphp
                        <span class="badge badge-{{ $status['class'] }}">{{ $status['text'] }}</span>
                    </td>


                    <td> <a href="{{ route('Produksiedit',$item->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>

                        </a>
                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                            data-target="#exampleModal{{ $item->id }}">

                            <i class=" fas fa-trash"></i>
                        </button>
                        <div class="modal fade" id="exampleModal{{ $item->id }}" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="exampleModalLongTitle">Hapus / Reset {{ $title }} ?
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal"
                                            aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body text-left ">
                                        <div class="row">
                                            <div class="col-6">
                                                Nama
                                            </div>
                                            <div class="col-6">
                                                : {{ $item->Nama }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                NIK
                                            </div>
                                            <div class="col-6">
                                                :
                                                <span class="badge badge-info">
                                                    {{ $item->NIK }}
                                                </span>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <form action="{{ route('Produksireset', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm">
                                                <i class="fas fa-undo mr-1"></i> Reset Penilaian
                                            </button>
                                        </form>
                                        <form action="{{ route('Produksidestroy', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash mr-1"></i> Hapus Karyawan
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </td>
    </div>
    </tr>
    @endforeach
</div>
</tbody>
</table>
</div>


</div>
</div>
</div>
<!-- Modal Reset Semua Penilaian -->
<div class="modal fade" id="modal-reset-all" tabindex="-1" role="dialog" aria-labelledby="modal-reset-label"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modal-reset-label">Konfirmasi Reset Semua Penilaian</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin mereset <strong>semua</strong> data penilaian karyawan?
                <br><br>
                <small class="text-muted">
                    Nama dan NIK tidak akan terhapus, tetapi semua nilai kriteria (Absensi, Sikap, dll.) akan
                    dikosongkan.
                    <strong>Tindakan ini tidak dapat diurungkan.</strong>
                </small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Batal
                </button>
                <button type="submit" form="form-reset-all" class="btn btn-danger btn-sm">
                    <i class="fas fa-undo mr-1"></i> Ya, Reset Sekarang
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Modal Simpan Riwayat -->
<div class="modal fade" id="modal-simpan-riwayat-all" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Simpan Riwayat Penilaian Divisi Produksi</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            <form action="{{ route('produksi.simpanRiwayat.all') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Anda akan menyimpan **semua** data penilaian yang ada saat ini sebagai riwayat. Pilih tahun
                        periode penilaian:</p>
                    <div class="form-group">
                        <label for="periode_tahun">Periode Tahun</label>
                        <select name="periode_tahun" class="form-control" required>
                            @for ($tahun = date('Y'); $tahun >= date('Y') - 5; $tahun--)
                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Simpan Semua Riwayat</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection