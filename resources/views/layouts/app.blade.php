  @include ('layouts.header')

  <body id="page-top">

      <!-- Page Wrapper -->
      <div id="wrapper">

          <!-- Sidebar -->
          @include ('layouts.sidebar')
          <!-- End of Sidebar -->

          <!-- Content Wrapper -->
          <div id="content-wrapper" class="d-flex flex-column">

              <!-- Main Content -->
              <div id="content">

                  <!-- Topbar -->
                  <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                      <!-- Sidebar Toggle (Topbar) -->
                      <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                          <i class="fa fa-bars"></i>
                      </button>

                      <!-- Topbar Search -->


                      <!-- Topbar Navbar -->
                      @include('layouts.navbar')

                  </nav>
                  <!-- End of Topbar -->

                  <!-- Begin Page Content -->
                  @yield('content')
                  <!-- /.container-fluid -->

              </div>
              <!-- End of Main Content -->

              <!-- Footer -->
              @include('layouts.footer')
              <!-- End of Footer -->

          </div>
          <!-- End of Content Wrapper -->

      </div>
      <!-- End of Page Wrapper -->

      <!-- Scroll to Top Button-->
      <a class="scroll-to-top rounded" href="#page-top">
          <i class="fas fa-angle-up"></i>
      </a>

      <!-- Logout Modal-->
      <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
          aria-hidden="true">
          <div class="modal-dialog" role="document">
              <div class="modal-content ">
                  <div class="modal-header bg-danger text-white">
                      <h5 class="modal-title" id="exampleModalLabel">Ingin Keluar dari akun ini ?</h5>
                      <button class="close" type="button" data-dismiss="modal" aria-label="Tidak">
                          <span aria-hidden="Ya">×</span>
                      </button>
                  </div>
                  <div class="modal-body">Jika anda keluar, maka akan kembali kehalaman login</div>
                  <div class="modal-footer">
                      <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                      <a class="btn btn-danger" href="{{ route('logout') }}">Logout</a>
                  </div>
              </div>
          </div>
      </div>

      <!-- Bootstrap core JavaScript-->
      <script src="{{ asset ('sb_admin2/vendor/jquery/jquery.min.js')}}"></script>
      <script src="{{ asset ('sb_admin2/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

      <!-- Core plugin JavaScript-->
      <script src="{{ asset ('sb_admin2/vendor/jquery-easing/jquery.easing.min.js')}}"></script>

      <!-- Custom scripts for all pages-->
      <script src="{{ asset ('sb_admin2/js/sb-admin-2.min.js')}}"></script>
      <!-- Page level plugins -->
      <script src="{{ asset ('sb_admin2/vendor/datatables/jquery.dataTables.min.js')}}"></script>
      <script src="{{ asset ('sb_admin2/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>

      <!-- Page level custom scripts -->
      <script src="{{ asset ('sb_admin2/js/demo/datatables-demo.js')}}"></script>
      <script src="{{ asset('sweetalert/dist/sweetalert2.all.min.js') }}"> </script>

      @session('success')
      <script>
      Swal.fire({
          title: "Sukses",
          text: "{{session('success')}}",
          icon: "success"
      });
      </script>
      @endsession
      @stack('scripts')

  </body>

  </html>