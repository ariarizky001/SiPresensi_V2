@extends('layouts.admin')

@section('title', 'Daftar Pegawai')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Daftar Pegawai</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Pegawai</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Filter Form -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter"></i> Filter Pencarian
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.pegawai.index') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="search">Cari Nama/NIK</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="{{ request('search') }}" placeholder="Masukkan nama atau NIK">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="unit_kerja_id">Unit Kerja</label>
                                    <select class="form-control select2" id="unit_kerja_id" name="unit_kerja_id">
                                        <option value="">Semua Unit Kerja</option>
                                        @foreach($unitKerjas as $unitKerja)
                                            <option value="{{ $unitKerja->id }}" 
                                                    {{ request('unit_kerja_id') == $unitKerja->id ? 'selected' : '' }}>
                                                {{ $unitKerja->nama_unit }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div class="d-flex">
                                        <button type="submit" class="btn btn-primary mr-2">
                                            <i class="fas fa-search"></i> Cari
                                        </button>
                                        <a href="{{ route('admin.pegawai.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-refresh"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Data Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users"></i> Data Pegawai
                    </h3>
                </div>
                <div class="card-body">
                    @if($pegawais->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIK</th>
                                        <th>Nama</th>
                                        <th>Unit Kerja</th>
                                        <th>Status Akun</th>
                                        <th>Terakhir Login</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pegawais as $index => $pegawai)
                                        @php
                                            $user = \App\Models\User::where('username', $pegawai->nik)->first();
                                        @endphp
                                        <tr>
                                            <td>{{ $pegawais->firstItem() + $index }}</td>
                                            <td>{{ $pegawai->nik }}</td>
                                            <td>{{ $pegawai->nama }}</td>
                                            <td>{{ $pegawai->unitKerja->nama_unit ?? '-' }}</td>
                                            <td>
                                                @if($user)
                                                    @if($user->is_locked)
                                                        <span class="badge badge-success">
                                                            <i class="fas fa-lock"></i> Terikat
                                                        </span>
                                                    @else
                                                        <span class="badge badge-warning">
                                                            <i class="fas fa-unlock"></i> Belum Terikat
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="badge badge-danger">
                                                        <i class="fas fa-times"></i> Tidak Ada Akun
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($user && $user->last_login)
                                                    {{ \Carbon\Carbon::parse($user->last_login)->format('d/m/Y H:i') }}
                                                @else
                                                    <span class="text-muted">Belum pernah login</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.pegawai.access-detail', $pegawai->id) }}" 
                                                       class="btn btn-info btn-sm" title="Detail Akses Akun">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @if($user && $user->is_locked)
                                                        <form method="POST" action="{{ route('admin.pegawai.reset-device', $pegawai->id) }}" 
                                                              style="display: inline;" 
                                                              onsubmit="return confirm('Yakin ingin mereset device binding untuk pegawai ini?')">
                                                            @csrf
                                                            @method('POST')
                                                            <button type="submit" class="btn btn-warning btn-sm" title="Reset Device">
                                                                <i class="fas fa-mobile-alt"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $pegawais->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada data pegawai</h5>
                            <p class="text-muted">Belum ada pegawai yang terdaftar dalam sistem.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('lte/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('lte/plugins/select2/js/select2.full.min.js') }}"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4',
        placeholder: 'Pilih Unit Kerja'
    });
});
</script>
@endpush