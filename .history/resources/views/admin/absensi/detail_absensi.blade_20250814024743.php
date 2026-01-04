@extends('layouts.app')

@section('content')
<div class="c                                                                 @if($absensi->foto_pulang)
                                        <!-- Debug info -->
                                        <div class="alert alert-info">
                                            <small>Debug - Foto Pulang Value: {{ $absensi->foto_pulang }}</small>
                                        </div>
                                        
                                        <img src="{{ asset('storage/' . $absensi->foto_pulang) }}"
                                             alt="Foto Absen Pulang"
                                             class="img-fluid"
                                             style="max-height: 300px;">
                                    @else
                                        <p class="text-muted">Tidak ada foto absen pulang</p>
                                    @endifif($absensi->foto_masuk)
                                        <!-- Debug info -->
                                        <div class="alert alert-info">
                                            <small>Debug - Foto Masuk Value: {{ $absensi->foto_masuk }}</small>
                                        </div>
                                        
                                        <img src="{{ asset('storage/' . $absensi->foto_masuk) }}"
                                             alt="Foto Absen Masuk"
                                             class="img-fluid"
                                             style="max-height: 300px;">
                                    @else
                                        <p class="text-muted">Tidak ada foto absen masuk</p>
                                    @endif-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Detail Absensi</h3>
                        <a href="{{ route('admin.absensi') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th style="width: 200px">Nama Pegawai</th>
                                    <td>: {{ optional($absensi->user)->name }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>: {{ $absensi->tanggal->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Jam Masuk</th>
                                    <td>: {{ $absensi->jam_masuk ? $absensi->jam_masuk->format('H:i:s') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Jam Pulang</th>
                                    <td>: {{ $absensi->jam_pulang ? $absensi->jam_pulang->format('H:i:s') : '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>: <span class="badge badge-{{ $absensi->status == 'hadir' ? 'success' : ($absensi->status == 'terlambat' ? 'warning' : ($absensi->status == 'izin' ? 'info' : 'danger')) }}">
                                        {{ ucfirst($absensi->status) }}
                                    </span></td>
                                </tr>
                                @if($absensi->keterangan)
                                <tr>
                                    <th>Keterangan</th>
                                    <td>: {{ $absensi->keterangan }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Foto Absen Masuk</h5>
                                </div>
                                <div class="card-body text-center">
                                    @if($absensi->foto_masuk)
                                        <img src="{{ Storage::url('app/public/absensi-photos/masuk/' . $absensi->foto_masuk) }}"
                                             alt="Foto Absen Masuk"
                                             class="img-fluid"
                                             style="max-height: 300px;">
                                    @else
                                        <p class="text-muted">Tidak ada foto absen masuk</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Foto Absen Pulang</h5>
                                </div>
                                <div class="card-body text-center">
                                    @if($absensi->foto_pulang)
                                        <img src="{{ Storage::url('app/public/absensi-photos/pulang/' . $absensi->foto_pulang) }}"
                                             alt="Foto Absen Pulang"
                                             class="img-fluid"
                                             style="max-height: 300px;">
                                    @else
                                        <p class="text-muted">Tidak ada foto absen pulang</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
