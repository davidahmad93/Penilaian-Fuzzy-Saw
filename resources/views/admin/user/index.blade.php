@extends ('layouts.app')
@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        <i class=" fas fa-user-alt mr-2"> </i>
        {{ $title }}
    </h1>
    <div class="card">
        <div class="card-header ">
            <div class="div">
                <a href="{{ route ('userCreate') }}" class=" btn btn-sm btn-success">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Data
                </a>
            </div>

        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr class="text-center bg-primary text-white">
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Divisi</th>
                            <th>Jabatan</th>
                            <th>
                                <i class=" fas fa-cog"> </i>
                                Edit
                            </th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ( $user as $item )
                        <tr class="text-center">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item-> nama }}</td>
                            <td class="text center">
                                <span class="badge badge-info">
                                    {{ $item-> email }}
                                </span>
                            </td>
                            <td>{{ $item-> divisi }}</td>
                            <td>
                                @if ($item ->Jabatan == 'Admin')
                                <span class="badge badge-success">
                                    {{ $item->Jabatan}}
                                </span>
                                @else
                                <span class="badge badge-danger">
                                    {{ $item->Jabatan}}
                                </span>
                                @endif
                            </td>

                            <td> <a href="{{ route('userEdit',$item->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>

                                </a>
                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                    data-target="#exampleModal{{ $item->id }}">

                                    <i class=" fas fa-trash"></i>
                                </button>
                                @include ('admin/user/modal')


                            </td>
                            </td>
                        </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
