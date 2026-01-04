@extends('layouts.app') {perlu --}}

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-dark">
            <i class="fas fa-clock text-primary mr-2"></i> Data Jam Kerja
        </h3>
        <div>
            <a href="{{ route('jamkerja.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus-circle"></i> Tambah Jam Kerja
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

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover">
        <thead>
                    <tr class="bg-light">
                <th>Hari</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Status</th>
                <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
                    @forelse($jamkerja as $jam)
            <tr>
                        <td class="font-weight-bold">{{ $jam->hari }}</td>
                        <td><i class="far fa-clock text-info mr-1"></i> {{ $jam->jam_masuk }}</td>
                        <td><i class="far fa-clock text-danger mr-1"></i> {{ $jam->jam_pulang }}</td>
                        <td>
                            <span class="badge badge-{{ $jam->status == 'Aktif' ? 'success' : 'secondary' }} px-3">
                                {{ $jam->status }}
                            </span>
                        </td>
                        <td>{{ $jam->keterangan ?: '-' }}</td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('jamkerja.edit', $jam->id) }}" class="btn btn-info" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                    <form action="{{ route('jamkerja.destroy', $jam->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data jam kerja ini?')">
                        @csrf
                        @method('DELETE')
                                    <button type="submit" class="btn btn-danger" data-toggle="tooltip" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                    </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                                <h5>Belum ada data jam kerja</h5>
                                <p class="text-muted">Tambahkan jam kerja dengan mengklik tombol tambah di atas</p>
                            </div>
                </td>
            </tr>
                    @endforelse
        </tbody>
    </table>
</div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endpush
@endsection
