@extends ('layouts.app')
@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        <i class=" fas fa-edit mr-2"> </i>
        {{ $title }}
    </h1>
    <div class="card">
        <div class="card-header bg-warning ">

            <a href="{{ route('Logistic') }}" class=" btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>


        </div>
        <div class="card-body">
            <form action="{{ route('Logisticupdate',$Logistic->id) }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-xl-6 mb-2">
                        <span class=" text-danger">*</span>
                        <label class="form-label">Nama : </label>
                        <input type="text" name="Nama" class="form-control @error('Nama') is-invalid
                         @enderror" value="{{ ($Logistic -> Nama) }}">
                        @error('Nama')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                        @enderror
                    </div>
                    <div class="col-xl-6 mb-2">
                        <span class=" text-danger">*</span>
                        <label class="form-label">NIK : </label>
                        <input type="text" name="NIK" class="form-control @error('NIK') is-invalid
                         @enderror" value="{{ ($Logistic -> NIK) }}">
                        @error('NIK')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                        @enderror


                    </div>


                    <div class="container">
                        <button type="submit" class="btn btn-primary btn-md btn-block">
                            <i class="fas fa-edit mr-10"></i>
                            Edit
                        </button>
                    </div>

            </form>
        </div>
    </div>
</div>
</div>
@endsection