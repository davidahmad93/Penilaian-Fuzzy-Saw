@extends ('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-edit mr-2"></i>
        {{ $title }}
    </h1>


    <form action="{{ route('produksi.updateAll') }}" method="POST">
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
                            @foreach ($Produksi as $item)
                            <tr class="text-center">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->Nama }}</td>
                                <td>{{ $item->NIK }}</td>

                                @php
                                $options = ['Sangat Baik', 'Baik', 'Cukup', 'Kurang', 'Sangat Kurang'];
                                @endphp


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

    // 1. Inisialisasi DataTable & Simpan ke Variabel
    // Ini penting agar kita bisa mengakses data di halaman lain (halaman 2, 3, dst)
    var table = $('#dataTable').DataTable();

    // ==============================================================
    // A. FUNGSI MEMUAT DATA DARI MEMORI (Auto-Fill Semua Halaman)
    // ==============================================================
    function loadSavedData() {
        // Gunakan table.$() untuk mengakses SELURUH baris (termasuk yang tersembunyi)
        table.$('.evaluation-input').each(function() {
            let inputName = $(this).attr('name');
            let storageKey = 'draft_' + inputName;
            let savedValue = localStorage.getItem(storageKey);

            if (savedValue) {
                $(this).val(savedValue);
            }
        });
    }

    // ==============================================================
    // B. FUNGSI VALIDASI SEMUA HALAMAN (Cek Kelengkapan)
    // ==============================================================
    function checkAllInputs() {
        let allComplete = true;
        let totalKosong = 0;

        // table.$() adalah kuncinya! Dia mengecek semua halaman.
        table.$('.evaluation-input').each(function() {
            if ($(this).val() === '') {
                allComplete = false;
                totalKosong++;
                // Tambah warna merah (hanya efek jika sedang tampil di layar)
                $(this).addClass('is-invalid border-danger').removeClass('is-valid border-success');
            } else {
                $(this).removeClass('is-invalid border-danger').addClass('is-valid border-success');
            }
        });

        // Atur Tombol Simpan
        const btn = $('#update-all-btn');
        if (allComplete) {
            btn.prop('disabled', false)
                .removeClass('btn-secondary').addClass('btn-primary')
                .html('<i class="fas fa-save"></i> Update Semua Data Penilaian');
        } else {
            btn.prop('disabled', true)
                .removeClass('btn-primary').addClass('btn-secondary')
                .html('<i class="fas fa-exclamation-circle"></i> Lengkapi Data (' + totalKosong + ' lagi)');
        }
    }

    // ==============================================================
    // C. FUNGSI BERSIH-BERSIH
    // ==============================================================
    function clearDraft() {
        Object.keys(localStorage).forEach(function(key) {
            if (/^draft_/.test(key)) {
                localStorage.removeItem(key);
            }
        });
    }

    // ==============================================================
    // EKSEKUSI UTAMA
    // ==============================================================

    // 1. Cek Status Simpan
    var isSuccess = "{{ session('success') ? '1' : '0' }}";
    if (isSuccess === '1') {
        clearDraft();
    } else {
        loadSavedData();
    }

    // 2. Jalankan Validasi Awal
    checkAllInputs();

    // 3. Event Listener (Perbaikan untuk DataTables)
    // Kita gunakan 'tbody' sebagai perantara karena baris tabel bisa berubah saat ganti halaman
    $('#dataTable tbody').on('change', '.evaluation-input', function() {
        let inputName = $(this).attr('name');
        let inputValue = $(this).val();
        let storageKey = 'draft_' + inputName;

        localStorage.setItem(storageKey, inputValue);

        // Cek validasi lagi (menyeluruh)
        checkAllInputs();
    });

    // 4. PENTING: Pastikan Data Terkirim Semua Saat Submit
    // DataTables kadang tidak mengirim data di halaman tersembunyi jika form submit biasa.
    // Kita tambahkan logic ini untuk memastikan semua data terkirim.
    $('form').on('submit', function(e) {
        var form = this;

        // Ambil semua input dari DataTable (termasuk halaman tersembunyi)
        var params = table.$('input,select').serializeArray();

        // Hapus input yang ada di DOM saat ini agar tidak duplikat
        // (Opsional, tapi lebih aman membiarkan form mengirim apa yang dia lihat,
        //  dan kita pastikan input hidden tercover).
        // Namun, cara paling aman untuk Laravel + DataTables submit all pages:

        $.each(params, function() {
            // Cek apakah input ini sudah ada di form (karena tampil di layar)?
            if (!$.contains(document, form[this.name])) {
                // Jika tidak ada (berarti ada di halaman lain), buat hidden input
                $(form).append(
                    $('<input>')
                    .attr('type', 'hidden')
                    .attr('name', this.name)
                    .val(this.value)
                );
            }
        });
    });
});
</script>
@endpush
