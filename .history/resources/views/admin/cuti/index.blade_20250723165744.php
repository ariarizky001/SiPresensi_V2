@extends('layouts.adminlte')

@section('title', 'Permohonan Cuti')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Permohonan Cuti</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
                    <li class="breadcrumb-item active">Permohonan Cuti</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @elseif(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- Status Summary Cards -->
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $countPending }}</h3>
                        <p>Menunggu Persetujuan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <a href="{{ route('cuti.index', ['status' => 'pending']) }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $countDisetujui }}</h3>
                        <p>Disetujui</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <a href="{{ route('cuti.index', ['status' => 'disetujui']) }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ $countDitolak }}</h3>
                        <p>Ditolak</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <a href="{{ route('cuti.index', ['status' => 'ditolak']) }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Filter Options -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Filter</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('cuti.index') }}" method="GET">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="{{ route('cuti.index') }}" class="btn btn-default">
                                <i class="fas fa-sync"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card">
            <div class="card-header bg-primary">
                <h3 class="card-title">Daftar Permohonan Cuti</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="cuti-table">
                        <thead class="bg-primary">
                            <tr>
                                <th class="text-center" style="width: 50px">NO</th>
                                <th class="text-center">NAMA PEGAWAI</th>
                                <th class="text-center">JENIS</th>
                                <th class="text-center">TANGGAL PENGAJUAN</th>
                                <th class="text-center">PERIODE TANGGAL</th>
                                <th class="text-center">KETERANGAN</th>
                                <th class="text-center" style="width: 80px">BUKTI</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-center">BATALKAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cuti as $i => $item)
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>{{ $item->user->name }}</td>
                                <td>{{ $item->jenis_pengajuan }}</td>
                                <td class="text-center">{{ $item->tanggal_pengajuan->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    @if($item->tanggal_mulai && $item->tanggal_selesai)
                                        {{ $item->tanggal_mulai->format('d/m/Y') }} - {{ $item->tanggal_selesai->format('d/m/Y') }}
                                    @else
                                        {{ $item->tanggal_pengajuan->format('d/m/Y') }}
                                    @endif
                                </td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                                <td class="text-center">
                                    @if(isset($item->bukti_file) && $item->bukti_file)
                                        <a href="{{ asset('storage/' . $item->bukti_file) }}" target="_blank" class="btn btn-sm btn-info">
                                            <i class="far fa-file-pdf"></i>
                                        </a>
                                    @else
                                        <span class="badge badge-secondary">Tidak Ada</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($item->status == 'pending')
                                        <button type="button" class="btn btn-success" onclick="approveCuti({{ $item->id }})">
                                            Disetujui Atasan
                                        </button>
                                    @elseif($item->status == 'disetujui')
                                        <span class="badge badge-success">Disetujui</span>
                                    @else
                                        <span class="badge badge-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($item->status == 'pending')
                                        <button type="button" class="btn btn-danger" onclick="rejectCuti({{ $item->id }})">
                                            Batalkan
                                        </button>
                                    @elseif($item->status == 'disetujui')
                                        <button type="button" class="btn btn-danger" disabled>Batalkan</button>
                                    @else
                                        <button type="button" class="btn btn-danger" disabled>Batalkan</button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data permohonan cuti</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hapus seluruh modal penolakan
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Batalkan Permohonan Cuti</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="alasan_penolakan">Alasan Pembatalan</label>
                        <textarea class="form-control" id="alasan_penolakan" name="alasan_penolakan" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Batalkan Permohonan</button>
                </div>
            </form>
        </div>
    </div>
</div>
-->

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<style>
    .table thead th {
        color: white;
        vertical-align: middle;
    }
    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }
    .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
    }
    /* Memastikan semua kolom tabel ditampilkan */
    .table {
        table-layout: fixed;
        width: 100%;
    }
    .table th, .table td {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(function() {
        $('#cuti-table').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "columnDefs": [
                { "width": "50px", "targets": 0 },
                { "width": "80px", "targets": 6 }
            ]
        });

        // Hapus handler modal yang tidak digunakan lagi
        /*
        $('#rejectModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var form = $('#rejectForm');
            form.attr('action', '{{ route("cuti.tolak", ["id" => "_id_"]) }}'.replace('_id_', id));
        });
        */
    });

    function approveCuti(id) {
        if (confirm('Apakah Anda yakin ingin menyetujui permohonan cuti ini?')) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("cuti.acc", ["id" => "_id_"]) }}'.replace('_id_', id);
            form.style.display = 'none';

            var csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);

            document.body.appendChild(form);
            form.submit();
        }
    }

    function rejectCuti(id) {
        if (confirm('Apakah Anda yakin ingin menolak permohonan cuti ini?')) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("cuti.tolak", ["id" => "_id_"]) }}'.replace('_id_', id);
            form.style.display = 'none';

            var csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);

            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endpush
