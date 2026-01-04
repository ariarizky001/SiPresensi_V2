@extends('layouts.adminlte')

@section('title', 'Detail Permohonan Cuti')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Detail Permohonan Cuti</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cuti.index') }}">Permohonan Cuti</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-calendar-minus mr-2"></i>
                            Detail Permohonan Cuti
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('cuti.index') }}" class="btn btn-sm btn-default">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th style="width: 200px">Status</th>
                                        <td>
                                            @if($cuti->status == 'pending')
                                                <span class="badge badge-warning">Menunggu Persetujuan</span>
                                            @elseif($cuti->status == 'disetujui')
                                                <span class="badge badge-success">Disetujui</span>
                                            @else
                                                <span class="badge badge-danger">Ditolak</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Nama Pegawai</th>
                                        <td>{{ $cuti->user->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $cuti->user->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jenis Pengajuan</th>
                                        <td>{{ $cuti->jenis_pengajuan }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th style="width: 200px">Tanggal Pengajuan</th>
                                        <td>{{ $cuti->tanggal_pengajuan->format('d/m/Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Periode Cuti</th>
                                        <td>
                                            @if($cuti->tanggal_mulai && $cuti->tanggal_selesai)
                                                {{ $cuti->tanggal_mulai->format('d/m/Y') }} - {{ $cuti->tanggal_selesai->format('d/m/Y') }}
                                            @else
                                                {{ $cuti->tanggal_pengajuan->format('d/m/Y') }}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Durasi</th>
                                        <td>{{ $cuti->jumlah_hari ?? 1 }} hari</td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat Pada</th>
                                        <td>{{ $cuti->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h3 class="card-title">Keterangan</h3>
                                    </div>
                                    <div class="card-body">
                                        <p>{{ $cuti->keterangan ?? 'Tidak ada keterangan' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($cuti->bukti_file)
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-info">
                                        <h3 class="card-title">Bukti Pendukung</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span><i class="far fa-file-pdf mr-2"></i> Dokumen Bukti</span>
                                            <a href="{{ asset('storage/' . $cuti->bukti_file) }}" class="btn btn-sm btn-primary" target="_blank">
                                                <i class="fas fa-eye mr-1"></i> Lihat Dokumen
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($cuti->status == 'ditolak' && $cuti->alasan_penolakan)
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-danger">
                                        <h3 class="card-title">Alasan Penolakan</h3>
                                    </div>
                                    <div class="card-body">
                                        <p>{{ $cuti->alasan_penolakan }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($cuti->status == 'pending')
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h3 class="card-title">Tindakan</h3>
                                    </div>
                                    <div class="card-body">
                                        <form action="{{ route('cuti.acc', $cuti->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success mr-2">
                                                <i class="fas fa-check"></i> Setujui Permohonan
                                            </button>
                                        </form>
                                        <form action="{{ route('cuti.tolak', $cuti->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fas fa-times"></i> Tolak Permohonan
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reject Modal -->
@if($cuti->status == 'pending')
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Tolak Permohonan Cuti</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('cuti.tolak', $cuti->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="alasan_penolakan">Alasan Penolakan</label>
                        <textarea class="form-control" id="alasan_penolakan" name="alasan_penolakan" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Permohonan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
