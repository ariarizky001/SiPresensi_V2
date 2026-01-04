@extends('layouts.app')

@section('title', 'Daftar Unit Kerja')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-dark">
            <i class="fas fa-building text-primary mr-2"></i> Data Unit Kerja
        </h3>
        <div>
            <a href="{{ route('unitkerja.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus-circle"></i> Tambah Unit Kerja
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <div class="row">
                <div class="col-md-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0">
                                <i class="fas fa-search text-primary"></i>
                            </span>
                        </div>
                        <input type="text" id="searchInput" class="form-control border-left-0" placeholder="Cari unit kerja...">
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover" id="unitKerjaTable">
                <thead>
                    <tr class="bg-light">
                        <th class="text-center">#</th>
                        <th>Kode Unit</th>
                        <th>Nama Unit</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Jumlah Pegawai</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($unitKerja as $index => $uk)
                    <tr class="unitkerja-row">
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <span class="font-weight-bold text-primary">{{ $uk->kode_unit }}</span>
                        </td>
                        <td>
                            <span class="font-weight-bold">{{ $uk->nama_unit }}</span>
                        </td>
                        <td>
                            <span class="text-muted">{{ $uk->deskripsi ? Str::limit($uk->deskripsi, 50) : '-' }}</span>
                        </td>
                        <td class="text-center">
                            @if($uk->status == 'aktif')
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge badge-info">{{ $uk->pegawai->count() }} Pegawai</span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('unitkerja.show', $uk->id) }}" class="btn btn-info" data-toggle="tooltip" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('unitkerja.edit', $uk->id) }}" class="btn btn-warning" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger delete-btn"
                                        data-id="{{ $uk->id }}"
                                        data-name="{{ $uk->nama_unit }}"
                                        data-toggle="tooltip"
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                <h5>Belum ada data unit kerja</h5>
                                <p class="text-muted">Tambahkan unit kerja dengan mengklik tombol tambah unit kerja di atas</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Delete Confirmation -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus unit kerja <span id="unitKerjaName" class="font-weight-bold"></span>?</p>
                <p class="text-danger"><i class="fas fa-exclamation-triangle mr-2"></i> Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form id="deleteForm" action="" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.empty-state {
    padding: 2rem;
    text-align: center;
}

.unitkerja-row:hover {
    background-color: #f8f9fa;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Search functionality
    $('#searchInput').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        
        $('.unitkerja-row').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Delete confirmation
    $('.delete-btn').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');

        $('#unitKerjaName').text(name);
        $('#deleteForm').attr('action', `/admin/unitkerja/${id}`);
        $('#deleteModal').modal('show');
    });
});
</script>
@endpush
