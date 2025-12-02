<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('image/duniatex.png') }}" alt="Logo DMST" class="rounded-circle" style="width: 40px;">
        </div>
        <div class="sidebar-brand-text mx-3"> DMST 3 </div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ $menuDashboard ?? '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <hr class="sidebar-divider">

    @if (auth()->user()->isAdmin())
    <div class="sidebar-heading">
        Menu Admin
    </div>

    <li class="nav-item {{ $menuUser ?? '' }}">
        <a class="nav-link" href="{{ route('user') }}">
            <i class="fas fa-fw fa-user"></i>
            <span>Data User</span></a>
    </li>

    <li class="nav-item {{ $menuDatakaryawan ?? '' }}">
        <a class="nav-link" href="{{ route('datakaryawan') }}">
            <i class="fas fa-fw fa-folder"></i>
            <span>Data Karyawan</span></a>
    </li>
    <li class="nav-item {{ $menuRiwayat ?? '' }}">
        <a class="nav-link" href="{{ route('riwayat') }}">
            <i class="fas fa-fw fa-history"></i>
            <span>Riwayat Penilaian</span></a>
    </li>
    @endif

    @if (auth()->user()->isKabag())
    <div class="sidebar-heading">
        Menu Kabag
    </div>
    @endif

    <li class="nav-item {{ $inputperhitungan ?? '' }}">
        @php
        // Siapkan variabel untuk menampung link tujuan
        $linkTujuanInput = '#';
        $user = auth()->user();

        // Jika pengguna adalah Admin, arahkan ke halaman pemilihan divisi
        if ($user->isAdmin()) {
        $linkTujuanInput = route('inputperhitungan');
        }
        // Jika pengguna adalah Kabag, arahkan langsung ke halaman input divisinya
        elseif ($user->isKabag()) {
        switch ($user->divisi) {
        case 'Maintenance':
        $linkTujuanInput = route('inputmtc');
        break;
        case 'Produksi':
        $linkTujuanInput = route('inputproduksi');
        break;
        case 'Electric':
        $linkTujuanInput = route('inputelectric');
        break;
        case 'Logistik':
        $linkTujuanInput = route('inputlogistic');
        break;
        case 'QC':
        $linkTujuanInput = route('inputqc');
        break;

        }
        }
        @endphp

        <a class="nav-link" href="{{ $linkTujuanInput }}">
            <i class="fas fa-fw fa-clipboard-list"></i>
            <span>Input Penilaian</span></a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>