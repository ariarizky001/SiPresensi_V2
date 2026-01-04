@extends('layouts.app')

@section('title', 'Data Unit Kerja')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-dark">
            <i class="fas fa-building text-primary mr-2"></i> Data Unit Kerja
        </h3>
        <div>
            <a href="{{ route('unitkerja.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Unit Kerja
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
            <h5 class="card-title mb-0">
                <i class="fas fa-list mr-2"></i> Daftar Unit Kerja
            </h5>
        </div>
        <div class="card-body">
            @if($unitKerja->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Kode Unit</th>
                                <th width="25%">Nama Unit</th>
                                <th width="30%">Deskripsi</th>
                                <th width="10%">Status</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($unitKerja as $index => $unit)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="font-weight-bold text-primary">{{ $unit->kode_unit }}</span>
                                    </td>
                                    <td>{{ $unit->nama_unit }}</td>
                                    <td>
                                        @if($unit->deskripsi)
                                            {{ Str::limit($unit->deskripsi, 50) }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($unit->status == 'aktif')
                                            <span class="badge badge-success badge-lg">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary badge-lg">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('unitkerja.show', $unit->id) }}" 
                                               class="btn btn-info btn-sm" 
                                               title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('unitkerja.edit', $unit->id) }}" 
                                               class="btn btn-warning btn-sm" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('unitkerja.destroy', $unit->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit kerja ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-danger btn-sm" 
                                                        title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada data unit kerja</h5>
                    <p class="text-muted">Silakan tambah unit kerja baru untuk memulai.</p>
                    <a href="{{ route('unitkerja.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Unit Kerja
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
