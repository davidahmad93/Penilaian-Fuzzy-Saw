@extends ('layouts.app')
@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        <i class=" fas fa-tachometer-alt mr-2"> </i>
        {{ $title }}
    </h1>

    {{-- ======================================================= --}}
    {{--               BLOK UTAMA UNTUK ADMIN                    --}}
    {{-- ======================================================= --}}
    @if (auth()->user()->isAdmin())

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total User</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUser }} User</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Maintenance</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMtc }} Karyawan</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-hard-hat fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Produksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProduksi }} Karyawan</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-industry fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Total Electric
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalElectric }} Karyawan</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-bolt fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">Total Logistic</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalLogistic}} Karyawan</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-truck fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total QC</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalQc}} Karyawan</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-check-double fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>



        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card bg-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-white text-uppercase mb-1">Total Seluruh Karyawan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $totalSemuaKaryawan }} Karyawan</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-users-cog fa-2x text-white"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endif {{-- AKHIR DARI BLOK ADMIN --}}

    {{-- ======================================================= --}}
    {{--                BLOK UTAMA UNTUK KABAG                   --}}
    {{-- ======================================================= --}}
    @if (auth()->user()->isKabag())
    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Karyawan Divisi
                                {{ auth()->user()->divisi }}</div>
                            {{-- ✅ DIPERBAIKI: Menggunakan variabel yang benar untuk Kabag --}}
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalKaryawanDivisi }} Karyawan
                            </div>
                        </div>
                        <div class="col-auto"><i class="fas fa-user-friends fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif {{-- AKHIR DARI BLOK KABAG --}}

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Progress Penilaian Karyawan</h6>
                </div>
                <div class="card-body">
                    @forelse ($progressData as $divisi)
                    @php
                    $persentase = round($divisi['persentase']);
                    $warna = 'bg-danger';
                    if ($persentase >= 100) { $warna = 'bg-success'; }
                    elseif ($persentase >= 75) { $warna = 'bg-info'; }
                    elseif ($persentase >= 50) { $warna = 'bg-primary'; }
                    elseif ($persentase >= 25) { $warna = 'bg-warning'; }
                    @endphp

                    <h4 class="small font-weight-bold">{{ $divisi['nama'] }}
                        <span class="float-right">
                            @if ($persentase >= 100) Selesai! @else {{ $persentase }}% @endif
                        </span>
                    </h4>

                    <div class="progress mb-4">
                        <div class="progress-bar {{ $warna }}" role="progressbar"
                            style="width: {{ $persentase ?? 0 }}%;" aria-valuenow="{{ $persentase ?? 0 }}"
                            aria-valuemin="0" aria-valuemax="100">
                            @if ($persentase > 15) {{ $persentase }}% @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-muted">Belum ada data progres untuk ditampilkan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
@endsection