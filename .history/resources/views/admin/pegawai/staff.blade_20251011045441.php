@extends('layouts.adminlte')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Pegawai</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Pegawai</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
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

            <!-- Data Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users"></i> Daftar Pegawai
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('pegawai.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Pegawai
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($pegawai->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIK</th>
                                        <th>Nama Lengkap</th>
                                        <th>Foto</th>
                                        <th>Jabatan</th>
                                        <th>Telepon</th>
                                        <th>Email</th>
                                        <th>Unit Kerja</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pegawai as $index => $p)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $p->nik }}</td>
                                            <td>{{ $p->nama }}</td>
                                            <td>
                                                @if($p->foto)
                                                    @php
                                                        $fotoPath = asset('uploads/pegawai/' . $p->foto);
                                                        $fileExists = file_exists(public_path('uploads/pegawai/' . $p->foto));
                                                    @endphp
                                                    @if($fileExists)
                                                        <img src="{{ $fotoPath }}" alt="Foto" width="50" height="50" style="border-radius: 50%;">
                                                    @else
                                                        <span class="text-muted">File foto tidak ditemukan: {{ $p->foto }}</span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">Tidak ada foto</span>
                                                @endif
                                            </td>
                                            <td>{{ $p->jabatan }}</td>
                                            <td>{{ $p->telepon }}</td>
                                            <td>{{ $p->email }}</td>
                                            <td>{{ $p->unitKerja->nama_unit ?? '-' }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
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
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada data pegawai</h5>
                            <p class="text-muted">Belum ada pegawai yang terdaftar dalam sistem.</p>
                            <a href="{{ route('pegawai.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Pegawai Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
