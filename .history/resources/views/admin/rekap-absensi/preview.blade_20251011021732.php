{{-- resources/views/admin/rekap-absensi/preview.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-eye"></i> Preview Rekap Absensi
                        </h3>
                        <div class="d-flex align-items-center">
                            <a href="{{ route('admin.rekap-absensi.index') }}" class="btn btn-outline-secondary btn-sm mr-2">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $summary['total_records'] }}</h4>
                                    <p class="card-text">Total Records</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $summary['hadir'] }}</h4>
                                    <p class="card-text">Hadir</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $summary['terlambat'] }}</h4>
                                    <p class="card-text">Terlambat</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $summary['alpha'] }}</h4>
                                    <p class="card-text">Alpha</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Summary -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $summary['izin'] }}</h4>
                                    <p class="card-text">Izin</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-secondary text-white">
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $summary['sakit'] }}</h4>
                                    <p class="card-text">Sakit</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-dark text-white">
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $summary['cuti'] }}</h4>
                                    <p class="card-text">Cuti</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-light text-dark">
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $summary['total_pegawai'] }}</h4>
                                    <p class="card-text">Total Pegawai</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($summary['total_late_minutes'] > 0)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-clock"></i> Total Menit Terlambat: <strong>{{ $summary['total_late_minutes'] }} menit</strong></h6>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="previewTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pegawai</th>
                                    <th>NIK</th>
                                    <th>Unit Kerja</th>
                                    <th>Tanggal</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Pulang</th>
                                    <th>Status</th>
                                    <th>Jadwal Masuk</th>
                                    <th>Toleransi</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($absensiData->isEmpty())
                                    <tr>
                                        <td colspan="11" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                                <h5>Data Tidak Ditemukan</h5>
                                                <p class="text-muted">Tidak ada data absensi untuk filter yang dipilih</p>
                                            </div>
                                        </td>
                                    </tr>
                                @else
                                    @foreach($absensiData as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->user->name ?? '-' }}</td>
                                        <td>{{ $item->user->pegawai->nik ?? '-' }}</td>
                                        <td>{{ $item->user->pegawai->unitKerja->nama_unit ?? '-' }}</td>
                                        <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                                        <td>{{ $item->jam_masuk ? $item->jam_masuk->format('H:i:s') : '-' }}</td>
                                        <td>{{ $item->jam_pulang ? $item->jam_pulang->format('H:i:s') : '-' }}</td>
                                        <td>
                                            <span class="badge badge-{{ $item->status == 'hadir' ? 'success' : ($item->status == 'terlambat' ? 'warning' : ($item->status == 'izin' ? 'info' : 'danger')) }}">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $item->jamkerja->jam_masuk ?? '-' }}</td>
                                        <td>{{ $item->jamkerja->toleransi ?? 0 }} menit</td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                    </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @if($absensiData->isNotEmpty())
                        <div class="mt-3">
                            {{ $absensiData->appends(request()->except('page'))->links() }}
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Export Data</h5>
                                    <p class="card-text">Jika data sudah sesuai, Anda dapat mengunduh dalam format PDF atau Excel</p>
                                    <form action="{{ route('admin.rekap-absensi.generate') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}">
                                        <input type="hidden" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}">
                                        <input type="hidden" name="employee_id" value="{{ request('employee_id') }}">
                                        <input type="hidden" name="unit_kerja_id" value="{{ request('unit_kerja_id') }}">
                                        <input type="hidden" name="status" value="{{ request('status') }}">
                                        
                                        <button type="submit" name="format" value="pdf" class="btn btn-danger mr-2">
                                            <i class="fas fa-file-pdf"></i> Download PDF
                                        </button>
                                        <button type="submit" name="format" value="excel" class="btn btn-success">
                                            <i class="fas fa-file-excel"></i> Download Excel
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        border-radius: 0.5rem;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    .badge {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }
    
    .empty-state {
        text-align: center;
        padding: 2rem;
    }
    
    .empty-state i {
        display: block;
        margin-bottom: 1rem;
        color: #6c757d;
    }
    
    .bg-primary { background-color: #007bff !important; }
    .bg-success { background-color: #28a745 !important; }
    .bg-warning { background-color: #ffc107 !important; }
    .bg-danger { background-color: #dc3545 !important; }
    .bg-info { background-color: #17a2b8 !important; }
    .bg-secondary { background-color: #6c757d !important; }
    .bg-dark { background-color: #343a40 !important; }
    .bg-light { background-color: #f8f9fa !important; }
    
    .text-white { color: #fff !important; }
    .text-dark { color: #212529 !important; }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable if needed
    if ($.fn.DataTable) {
        $('#previewTable').DataTable({
            "pageLength": 25,
            "responsive": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    }
});
</script>
@endpush
@endsection
