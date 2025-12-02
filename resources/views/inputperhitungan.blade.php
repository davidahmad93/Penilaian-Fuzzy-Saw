@extends ('layouts.app')
@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="h3 text-gray-800 mb-0">
            <i class="fas fa-clipboard-list mr-2"></i>
            {{ $title }}
        </h1>
    </div>



    <!-- Content Row -->
    <div class="row">

        <!-- Earnings (Monthly) Card Example -->

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2 ">
                            <div class="text-xl font-weight-bold text-dark text-uppercase mb-1">
                                Data Karyawan Maintenance</div>

                        </div>
                        <a class="btn btn-info" href="{{ route('inputmtc') }}" role="button">Lihat Data</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2 ">
                            <div class="text-xl font-weight-bold text-dark text-uppercase mb-1">
                                Data Karyawan Produksi</div>

                        </div>
                        <a class="btn btn-info" href="{{ route('inputproduksi') }}" role="button">Lihat Data</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings (Monthly) Card Example -->

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2 ">
                            <div class="text-xl font-weight-bold text-dark text-uppercase mb-1">
                                Data Karyawan Electrik</div>

                        </div>
                        <a class="btn btn-info" href="{{ route('inputelectric') }}" role="button">Lihat Data</a>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2 ">
                            <div class="text-xl font-weight-bold text-dark text-uppercase mb-1">
                                Data Karyawan Logistik</div>

                        </div>
                        <a class="btn btn-info" href="{{ route('inputlogistic') }}" role="button">Lihat Data</a>

                    </div>
                </div>
            </div>
        </div>


    </div>
    <div class="row">

        <!-- Earnings (Monthly) Card Example -->

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2 ">
                            <div class="text-xl font-weight-bold text-dark text-uppercase mb-1">
                                Data Karyawan QC</div>

                        </div>
                        <a class="btn btn-info" href="{{ route('inputqc') }}" role="button">Lihat Data</a>

                    </div>
                </div>
            </div>
        </div>


        <!-- Earnings (Monthly) Card Example -->


        <!-- Pending Requests Card Example -->

    </div>

</div>

@endsection