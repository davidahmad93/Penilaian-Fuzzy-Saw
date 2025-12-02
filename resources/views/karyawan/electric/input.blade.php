@extends ('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-edit mr-2"></i>
        {{ $title }}
    </h1>

    {{-- PERBAIKAN 1: Form sekarang membungkus seluruh card --}}
    <form action="{{ route('electrics.updateAll') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                @if (auth()->user()->isAdmin())
                <a href="{{ route('inputperhitungan') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
                @endif

            </div>
            <div class="card-body">
                @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr class="text-center bg-info text-white">
                                <th>No</th>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Absensi</th>
                                <th>Kedisiplinan</th>
                                <th>Keterampilan</th>
                                <th>Inisiatif</th>
                                <th>Sikap</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($Electric as $item)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->Nama }}</td>
                                <td>{{ $item->NIK }}</td>

                                @php
                                $options = ['Sangat Baik', 'Baik', 'Cukup', 'Kurang', 'Sangat Kurang'];
                                @endphp

                                {{-- PERBAIKAN 2: Atribut 'name' diubah menjadi array --}}
                                <td>
                                    <select name="evaluations[{{ $item->id }}][Absensi]"
                                        class="form-control form-control-sm evaluation-input">
                                        <option value="">Pilih</option>
                                        @foreach($options as $option)
                                        <option value="{{ $option }}" @if($item->Absensi == $option) selected
                                            @endif>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="evaluations[{{ $item->id }}][Kedisiplinan]"
                                        class="form-control form-control-sm evaluation-input">
                                        <option value="">Pilih</option>
                                        @foreach($options as $option)
                                        <option value="{{ $option }}" @if($item->Kedisiplinan == $option) selected
                                            @endif>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="evaluations[{{ $item->id }}][Keterampilan]"
                                        class="form-control form-control-sm evaluation-input">
                                        <option value="">Pilih</option>
                                        @foreach($options as $option)
                                        <option value="{{ $option }}" @if($item->Keterampilan == $option) selected
                                            @endif>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="evaluations[{{ $item->id }}][Inisiatif]"
                                        class="form-control form-control-sm evaluation-input">
                                        <option value="">Pilih</option>
                                        @foreach($options as $option)
                                        <option value="{{ $option }}" @if($item->Inisiatif == $option) selected
                                            @endif>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="evaluations[{{ $item->id }}][Sikap]"
                                        class="form-control form-control-sm evaluation-input">
                                        <option value="">Pilih</option>
                                        @foreach($options as $option)
                                        <option value="{{ $option }}" @if($item->Sikap == $option) selected
                                            @endif>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- PERBAIKAN 3: Satu tombol update di luar tabel --}}
            <div class="card-footer text-right">
                <button type="submit" class="btn btn-primary" id="update-all-btn" disabled>
                    <i class="fas fa-save"></i> Update Semua Data Penilaian
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Fungsi ini memeriksa SEMUA dropdown di halaman
    function checkAllInputs() {
        let allComplete = true;
        // Ia mencari semua elemen dengan class 'evaluation-input'
        $('.evaluation-input').each(function() {
            if ($(this).val() === '') {
                allComplete = false;
                return false;
            }
        });
        // Lalu ia mengaktifkan/menonaktifkan tombol dengan ID 'update-all-btn'
        $('#update-all-btn').prop('disabled', !allComplete);
    }

    // Jalankan pemeriksaan saat halaman dimuat
    checkAllInputs();

    // Jalankan pemeriksaan lagi setiap kali ada dropdown yang berubah
    $('.evaluation-input').on('change', function() {
        checkAllInputs();
    });
});
</script>
@endpush