@extends('layouts.app')

@section('title', 'Detail Unit Kerja')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-dark">
            <i class="fas fa-eye text-primary mr-2"></i> Detail Unit Kerja
        </h3>
        <div>
            <a href="{{ route('unitkerja.edit', $unitKerja->id) }}" class="btn btn-warning btn-sm mr-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('unitkerja.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-building mr-2"></i> Informasi Unit Kerja
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted">Kode Unit Kerja</label>
                                <div class="form-control-plaintext">
                                    <span class="font-weight-bold text-primary">{{ $unitKerja->kode_unit }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted">Status</label>
                                <div class="form-control-plaintext">
                                    @if($unitKerja->status == 'aktif')
                                        <span class="badge badge-success badge-lg">Aktif</span>
                                    @else
                                        <span class="badge badge-secondary badge-lg">Nonaktif</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label text-muted">Nama Unit Kerja</label>
                        <div class="form-control-plaintext">
                            <h5 class="mb-0">{{ $unitKerja->nama_unit }}</h5>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label text-muted">Deskripsi</label>
                        <div class="form-control-plaintext">
                            @if($unitKerja->deskripsi)
                                <p class="mb-0">{{ $unitKerja->deskripsi }}</p>
                            @else
                                <p class="text-muted mb-0">Tidak ada deskripsi</p>
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted">Dibuat Pada</label>
                                <div class="form-control-plaintext">
                                    <i class="fas fa-calendar-plus text-muted mr-2"></i>
                                    {{ $unitKerja->created_at->format('d M Y H:i') }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label text-muted">Terakhir Diupdate</label>
                                <div class="form-control-plaintext">
                                    <i class="fas fa-calendar-edit text-muted mr-2"></i>
                                    {{ $unitKerja->updated_at->format('d M Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users mr-2"></i> Statistik Pegawai
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <h2 class="text-primary mb-0">{{ $unitKerja->pegawai->count() }}</h2>
                        <p class="text-muted mb-0">Total Pegawai</p>
                    </div>
                    
                    @if($unitKerja->pegawai->count() > 0)
                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-info-circle mr-2"></i>
                                Unit kerja ini memiliki {{ $unitKerja->pegawai->count() }} pegawai yang terdaftar.
                            </small>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <small>
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Belum ada pegawai yang terdaftar di unit kerja ini.
                            </small>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm mt-3">
                <div class="card-header bg-warning text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-tools mr-2"></i> Aksi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('unitkerja.edit', $unitKerja->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit mr-2"></i> Edit Unit Kerja
                        </a>
                        
                        @if($unitKerja->pegawai->count() == 0)
                            <button type="button" class="btn btn-danger btn-sm delete-btn"
                                    data-id="{{ $unitKerja->id }}"
                                    data-name="{{ $unitKerja->nama_unit }}">
                                <i class="fas fa-trash mr-2"></i> Hapus Unit Kerja
                            </button>
                        @else
                            <button type="button" class="btn btn-danger btn-sm" disabled>
                                <i class="fas fa-trash mr-2"></i> Tidak Dapat Dihapus
                            </button>
                            <small class="text-muted">
                                Unit kerja tidak dapat dihapus karena masih memiliki pegawai.
                            </small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($unitKerja->pegawai->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users mr-2"></i> Daftar Pegawai
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr class="bg-light">
                                    <th>#</th>
                                    <th>Nama Pegawai</th>
                                    <th>NIK</th>
                                    <th>Jabatan</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($unitKerja->pegawai as $index => $pegawai)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($pegawai->foto)
                                                <img src="{{ asset('uploads/pegawai/' . $pegawai->foto) }}" 
                                                     alt="Foto {{ $pegawai->nama }}" 
                                                     class="rounded-circle mr-2" 
                                                     width="40" 
                                                     height="40"
                                                     onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                                            @else
                                                <div class="avatar-placeholder mr-2">
                                                    {{ substr($pegawai->nama, 0, 1) }}
                                                </div>
                                            @endif
                                            <span class="font-weight-bold">{{ $pegawai->nama }}</span>
                                        </div>
                                    </td>
                                    <td><code>{{ $pegawai->nik }}</code></td>
                                    <td>
                                        <span class="badge badge-info">{{ $pegawai->jabatan }}</span>
                                    </td>
                                    <td>{{ $pegawai->email }}</td>
                                    <td>{{ $pegawai->telepon }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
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
.avatar-placeholder {
    width: 40px;
    height: 40px;
    background-color: #e9ecef;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    font-weight: bold;
    border-radius: 50%;
}

.badge-lg {
    font-size: 1rem;
    padding: 0.5rem 1rem;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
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
