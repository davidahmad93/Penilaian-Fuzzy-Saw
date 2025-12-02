@extends ('layouts.app')
@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-history mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <form action="{{ route('riwayat') }}" method="GET" class="form-inline">

                    {{-- Grup untuk Dropdown Tahun --}}
                    <div class="form-group mr-2 mb-2">
                        <label for="tahun" class="sr-only">Tahun</label>
                        <select name="tahun" id="tahun" class="form-control form-control-sm">
                            <option value="">Semua Tahun</option>
                            @foreach ($availableYears as $tahun)
                            <option value="{{ $tahun }}" {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Grup untuk Dropdown Divisi --}}
                    <div class="form-group mr-2 mb-2">
                        <label for="divisi" class="sr-only">Divisi</label>
                        <select name="divisi" id="divisi" class="form-control form-control-sm">
                            <option value="">Semua Divisi</option>
                            @foreach ($availableDivisions as $divisi)
                            <option value="{{ $divisi }}" {{ request('divisi') == $divisi ? 'selected' : '' }}>
                                {{ $divisi }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Grup untuk Pencarian dan Tombol Filter --}}
                    <div class="input-group input-group-sm mb-2">
                        <input type="text" name="search" class="form-control" placeholder="Cari NIK atau Nama..."
                            value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter mr-1"></i> Filter
                            </button>
                        </div>
                    </div>
                </form>

                <div>
                    <button type="button" class="btn btn-sm btn-success" data-toggle="modal"
                        data-target="#modal-export-excel">
                        <i class="fas fa-file-excel mr-1"></i> Export Excel
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                        data-target="#modal-hapus-semua">
                        <i class="fas fa-trash-alt mr-1"></i> Hapus Semua Riwayat
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr class="text-center bg-primary text-white">
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIK</th>
                            <th>Divisi</th>
                            <th>Periode</th>
                            <th>Nilai Akhir</th>
                            <th>Rekomendasi</th>
                            <th>Tanggal Disimpan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatData as $item)
                        <tr class="text-center">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->nik }}</td>
                            <td>
                                @php

                                $colorMap = [
                                'Electric' => 'badge-secondary',
                                'Logistic' => 'badge-danger',
                                'Maintenance' => 'badge-info',
                                'Produksi' => 'badge-warning',
                                'QC' => 'badge-success',

                                ];

                                $badgeClass = $colorMap[$item->divisi] ?? 'badge-light';
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $item->divisi }}</span>
                            </td>
                            <td><b>{{ $item->periode_tahun }}</b></td>
                            <td>{{ number_format($item->Nilai, 3) }}</td>
                            <td>
                                @php
                                $status = $item->recommendation_status;
                                @endphp
                                <span class="badge badge-{{ $status['class'] }}">{{ $status['text'] }}</span>
                            </td>
                            <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center">
                                    <button type="button" class="btn btn-primary btn-sm mr-1" data-toggle="modal"
                                        data-target="#modal-detail-{{ $item->id }}" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                        data-target="#modal-hapus-single-{{ $item->id }}" title="Hapus Riwayat">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Tidak ada data riwayat yang ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                {{-- Tampilkan link pagination --}}
                <div class="mt-3">
                    {{ $riwayatData->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL Hapus Semua Riwayat-->
<div class="modal fade" id="modal-hapus-semua" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Hapus Riwayat Penilaian</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            {{-- Form ini akan mengirim filter ke route destroyAll --}}
            <form action="{{ route('riwayat.destroy.all') }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p><strong>PERINGATAN!</strong> Anda akan menghapus data riwayat secara permanen. Silakan pilih
                        kriteria data yang ingin dihapus.</p>

                    {{-- Filter Tahun --}}
                    <div class="form-group">
                        <label for="hapus_tahun">Hapus Berdasarkan Tahun</label>
                        <select name="tahun" id="hapus_tahun" class="form-control">
                            <option value="">-- Hapus Semua Tahun --</option>
                            @foreach ($availableYears as $tahun)
                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Divisi --}}
                    <div class="form-group">
                        <label for="hapus_divisi">Hapus Berdasarkan Divisi</label>
                        <select name="divisi" id="hapus_divisi" class="form-control">
                            <option value="">-- Hapus Semua Divisi --</option>
                            @foreach ($availableDivisions as $divisi)
                            <option value="{{ $divisi }}">{{ $divisi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <small class="text-muted">Jika Anda tidak memilih filter apa pun, **semua data riwayat** akan
                        dihapus.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus Sesuai Filter</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal detail -->
@foreach ($riwayatData as $item)
<div class="modal fade" id="modal-detail-{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="modalDetailLabel-{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalDetailLabel-{{ $item->id }}">Detail Penilaian: {{ $item->nama }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                {{-- Informasi Dasar --}}
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>NIK</strong></div>
                    <div class="col-sm-7">: {{ $item->nik }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Divisi</strong></div>
                    <div class="col-sm-7">: {{ $item->divisi }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-5"><strong>Periode Tahun</strong></div>
                    <div class="col-sm-7">: <strong>{{ $item->periode_tahun }}</strong></div>
                </div>
                <hr>

                {{-- Detail Nilai Kriteria --}}
                <h6 class="font-weight-bold">Rincian Nilai:</h6>
                <div class="row mb-2">
                    <div class="col-sm-5">Absensi</div>
                    <div class="col-sm-7">: {{ $item->Absensi }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5">Kedisiplinan</div>
                    <div class="col-sm-7">: {{ $item->Kedisiplinan }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5">Keterampilan</div>
                    <div class="col-sm-7">: {{ $item->Keterampilan }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5">Inisiatif</div>
                    <div class="col-sm-7">: {{ $item->Inisiatif }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-5">Sikap</div>
                    <div class="col-sm-7">: {{ $item->Sikap }}</div>
                </div>
                <hr>


                <div class="row mb-2">
                    <div class="col-sm-5"><strong>Nilai Akhir</strong></div>
                    <div class="col-sm-7">: <strong>{{ number_format($item->Nilai, 3) }}</strong></div>
                </div>
                <div class="row align-items-center">
                    <div class="col-sm-5"><strong>Rekomendasi</strong></div>
                    <div class="col-sm-7">
                        : @php
                        $status = $item->recommendation_status;
                        @endphp
                        <span class="badge badge-{{ $status['class'] }}">{{ $status['text'] }}</span>

                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach
<!-- Modal Excel -->
<div class="modal fade" id="modal-export-excel" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Export Riwayat Penilaian</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            {{-- Form ini akan mengirim filter ke route export --}}
            <form action="{{ route('riwayat.export') }}" method="GET" target="_blank">
                <div class="modal-body">
                    <p>Pilih kriteria data riwayat yang ingin Anda export.</p>

                    {{-- Filter Tahun --}}
                    <div class="form-group">
                        <label for="export_tahun">Periode Tahun</label>
                        <select name="tahun" id="export_tahun" class="form-control">
                            <option value="">-- Semua Tahun --</option>
                            @foreach ($availableYears as $tahun)
                            <option value="{{ $tahun }}">{{ $tahun }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Divisi --}}
                    <div class="form-group">
                        <label for="export_divisi">Divisi</label>
                        <select name="divisi" id="export_divisi" class="form-control">
                            <option value="">-- Semua Divisi --</option>
                            @foreach ($availableDivisions as $divisi)
                            <option value="{{ $divisi }}">{{ $divisi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-download mr-1"></i> Export Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal Hapus Satu -->
@foreach ($riwayatData as $item)
<div class="modal fade" id="modal-hapus-single-{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="modalHapusLabel-{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalHapusLabel-{{ $item->id }}">Konfirmasi Hapus Riwayat</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Anda yakin ingin menghapus riwayat penilaian untuk:</p>
                <ul class="list-unstyled">
                    <li><strong>Nama:</strong> {{ $item->nama }}</li>
                    <li><strong>Periode:</strong> {{ $item->periode_tahun }}</li>
                </ul>
                <p class="text-danger">Tindakan ini tidak dapat diurungkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                {{-- Form ini akan mengirim permintaan hapus --}}
                <form action="{{ route('riwayat.destroy.single', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection