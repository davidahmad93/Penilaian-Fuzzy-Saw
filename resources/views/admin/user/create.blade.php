@extends ('layouts.app')
@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        <i class=" fas fa-plus mr-2"> </i>
        {{ $title }}
    </h1>
    <div class="card">
        <div class="card-header bg-success ">

            <a href="{{ route('user') }}" class=" btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>


        </div>
        <div class="card-body">
            <form action="{{ route('userStore') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-xl-6 mb-2">
                        <span class=" text-danger">*</span>
                        <label class="form-label">Nama : </label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid
                         @enderror" value="{{ old('nama') }}">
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
                         @enderror" value="{{ old('email') }}">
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
                         @enderror" value="{{ old('divisi') }}">

                            <option selected disabled>--Pilih Divisi--</option>
                            <option value="Electric">Electric</option>
                            <option value="Logistik">Logistik</option>
                            <option value="HRD">HRD</option>
                            <option value="Maintenance">Maintenance</option>
                            <option value="Produksi">Produksi</option>
                            <option value="QC">QC</option>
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
                         @enderror" value="{{ old('Jabatan') }}">


                            <option selected disabled>--Pilih Jabatan--</option>
                            <option value="Admin">Admin</option>
                            <option value="Kabag">Kabag</option>

                        </select>
                        @error('Jabatan')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                        @enderror
                    </div>
                    <div class="col-xl-6 mb-2">
                        <span class=" text-danger">*</span>
                        <label class="form-label">Password : </label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid
                         @enderror ">
                        @error('password')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                        @enderror
                    </div>
                    <div class="col-xl-6 mb-2">
                        <span class=" text-danger">*</span>
                        <label class="form-label">Konfirmasi Password : </label>
                        <input type="password" name="password_confirmation" class="form-control @error('password') is-invalid
                         @enderror ">
                    </div>
                    <div class="container">
                        <button type="submit" class="btn btn-primary btn-md btn-block">
                            <i class="fas fa-save mr-10"></i>
                            Simpan
                        </button>

                    </div>

            </form>
        </div>
    </div>
</div>
</div>
@endsection
