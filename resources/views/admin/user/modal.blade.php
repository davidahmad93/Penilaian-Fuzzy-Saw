<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="exampleModal{{ $item->id }}" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="exampleModalLongTitle">Hapus {{ $title }} ?</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-left">
                <div class="row">
                    <div class="col-6">
                        Nama
                    </div>
                    <div class="col-6">
                        : {{ $item->nama }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        Email
                    </div>
                    <div class="col-6">
                        :
                        <span class="badge badge-info">
                            {{ $item->email }}
                        </span>

                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        Divisi
                    </div>
                    <div class="col-6">
                        : {{ $item->divisi }}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        Jabatan
                    </div>
                    <div class="col-6">
                        :
                        @if ($item ->Jabatan == 'Admin')
                        <span class="badge badge-success">
                            {{ $item->Jabatan}}
                        </span>
                        @else
                        <span class="badge badge-danger">
                            {{ $item->Jabatan}}
                        </span>
                        @endif

                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <i class=" fas fa-times"></i> Tutup</button>
                <a class="btn btn-danger btn-sm" href="{{ route ('userDestroy',$item ->id) }}" type="button"><i
                        class="fas fa-trash"></i> Hapus </a>

            </div>
        </div>
    </div>
</div>
