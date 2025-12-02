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

            <a href="{{ route('user') }}" class=" btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>


        </div>
        <div class="card-body">
            <form action="{{ route('userUpdate',$user->id) }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-xl-6 mb-2">
                        <span class=" text-danger">*</span>
                        <label class="form-label">Nama : </label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid
                         @enderror" value="{{ ($user -> nama) }}">
                        @error('nama')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                        @enderror
                    </div>
                    <div class="col-xl-6 mb-2">
                        <span class=" text-danger">*</span>
                        <label class="form-label">Email : </label>
                        <input type="text" name="email" class="form-control @error('email') is-invalid
                         @enderror" value="{{ ($user -> email) }}">
                        @error('email')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                        @enderror
                    </div>
                    <div class="col-xl-12 mb-2">
                        <span class=" text-danger">*</span>
                        <label class="form-label">Divisi : </label>
                        <select name="divisi" class="form-control @error('divisi') is-invalid
                         @enderror">

                            <option selected disabled>--Pilih Divisi--</option>
                            <option value="Electric" {{ $user ->divisi =='Electric'?'selected':'' }}>Electric</option>
                            <option value="Logistik" {{ $user ->divisi =='Logistik'?'selected':'' }}>Logistik</option>
                            <option value="HRD" {{ $user ->divisi =='HRD'?'selected':'' }}>HRD</option>
                            <option value="Maintenance" {{ $user ->divisi =='mMaintenance'?'selected':'' }}>Maintenance
                            </option>
                            <option value="Produksi" {{ $user ->divisi =='Produksi'?'selected':'' }}>Produksi</option>
                            <option value="QC" {{ $user ->divisi =='QC'?'selected':'' }}>QC</option>
                        </select>
                        @error('divisi')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                        @enderror
                    </div>
                    <div class="col-xl-12 mb-2">
                        <span class=" text-danger">*</span>
                        <label class="form-label">Jabatan : </label>
                        <select name="Jabatan" class="form-control @error('Jabatan') is-invalid
                         @enderror">


                            <option selected disabled>--Pilih Jabatan--</option>
                            <option value="Admin" {{ $user ->Jabatan =='Admin'?'selected':'' }}>Admin</option>
                            <option value="Kabag" {{ $user ->Jabatan =='Kabag'?'selected':'' }}>Kabag</option>

                        </select>
                        @error('Jabatan')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                        @enderror
                    </div>

                    <div>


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