<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Penilaian Karyawan - Login</title>

    <link href="{{ asset('sb_admin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <link href="{{ asset('sb_admin2/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-xl-6 col-lg-6 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center">

                                <img src="{{ asset('image/duniatex2.png') }}" alt="Logo" style="width: 150px;">

                                <h1 class="h4 text-gray-900 mb-4">
                                    <i class="fas fa-sign-in-alt mr-2 mb-2 mt-4"></i> Login
                                </h1>
                            </div>
                            <form class="user" method="POST" action="{{ route('loginProses') }}">
                                @csrf
                                <div class="form-group">
                                    <input type="email" name="email" value="{{ old('email') }}"
                                        class="form-control form-control-user @error('email') is-invalid @enderror"
                                        id="exampleInputEmail" aria-describedby="emailHelp"
                                        placeholder="Masukkan Alamat Email...">
                                    @error('email')
                                    <small class="text-danger pl-3">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password"
                                        class="form-control form-control-user @error('password') is-invalid @enderror"
                                        id="exampleInputPassword" placeholder="Password">
                                    @error('password')
                                    <small class="text-danger pl-3">{{ $message }}</small>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Login
                                </button>
                            </form>
                            <hr>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('sb_admin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sb_admin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sb_admin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sb_admin2/js/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('sweetalert/dist/sweetalert2.all.min.js') }}"></script>


    @if (session('success'))
    <script>
    Swal.fire({
        title: "Sukses",
        text: "{{ session('success') }}",
        icon: "success"
    });
    </script>
    @endif

    @if (session('failed'))
    <script>
    Swal.fire({
        title: "Gagal",
        text: "{{ session('failed') }}",
        icon: "error"
    });
    </script>
    @endif

    @if (session('berhasillogout'))
    <script>
    Swal.fire({
        title: "Sukses",
        text: "{{ session('berhasillogout') }}",
        icon: "success"
    });
    </script>
    @endif

</body>

</html>
