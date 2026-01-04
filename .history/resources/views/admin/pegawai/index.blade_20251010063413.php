@extends('layouts.app')

@section('title', 'Daftar Pegawai')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-dark">
            <i class="fas fa-users text-primary mr-2"></i> Data Pegawai
        </h3>
        <div>
            <button class="btn btn-outline-primary mr-2 btn-sm" id="toggleView">
                <i class="fas fa-th-large"></i> <span id="viewText">Mode Kartu</span>
            </button>
            <a href="{{ route('pegawai.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus-circle"></i> Tambah Pegawai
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
        <div class="card-header bg-white">
            <div class="row">
                <div class="col-md-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0">
                                <i class="fas fa-search text-primary"></i>
                            </span>
                        </div>
                        <input type="text" id="searchInput" class="form-control border-left-0" placeholder="Cari pegawai...">
                    </div>
                </div>
            </div>
        </div>

        <!-- Table View -->
        <div class="card-body table-responsive" id="tableView">
            <table class="table table-hover" id="pegawaiTable">
                <thead>
                    <tr class="bg-light">
                        <th class="text-center">#</th>
                        <th>Nama Lengkap</th>
                        <th class="text-center">Foto</th>
                        <th>Jabatan</th>
                        <th>Unit Kerja</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pegawai as $index => $p)
                    <tr class="employee-row">
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <span class="font-weight-bold">{{ $p->nama }}</span>
                            <br>
                            <small class="text-muted">NIK: {{ $p->nik ?? '-' }}</small>
                        </td>
                        <td class="text-center">
                            @if($p->foto)
                                @php
                                    $photoPath = public_path('uploads/pegawai/' . $p->foto);
                                    $photoUrl = file_exists($photoPath)
                                        ? asset('uploads/pegawai/' . $p->foto)
                                        : asset('images/default-avatar.png');
                                @endphp
                                <img src="{{ $photoUrl }}"
                                     alt="Foto {{ $p->nama }}"
                                     width="50"
                                     height="50"
                                     class="rounded-circle border employee-photo"
                                     data-toggle="tooltip"
                                     title="Klik untuk melihat foto"
                                     onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                            @else
                                <div class="avatar-placeholder">
                                    {{ substr($p->nama, 0, 1) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $p->jabatan }}</span>
                        </td>
                        <td>
                            @if($p->kode_unit)
                                <span class="badge badge-success">{{ $p->kode_unit }}</span>
                                <br>
                                <small class="text-muted">{{ $p->unitKerja->nama_unit ?? 'Unit tidak ditemukan' }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <i class="fas fa-phone text-secondary mr-1"></i> {{ $p->telepon }}
                        </td>
                        <td>
                            <i class="fas fa-envelope text-secondary mr-1"></i> {{ $p->email }}
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-info" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger delete-btn"
                                        data-id="{{ $p->id }}"
                                        data-name="{{ $p->nama }}"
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
                                <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                                <h5>Belum ada data pegawai</h5>
                                <p class="text-muted">Tambahkan pegawai dengan mengklik tombol tambah pegawai di atas</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Card View -->
        <div class="card-body" id="cardView" style="display:none;">
            <div class="row employee-cards">
                @forelse($pegawai as $index => $p)
                <div class="col-md-4 col-sm-6 mb-4 employee-card">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                @if($p->foto)
                                    @php
                                        $photoPath = public_path('uploads/pegawai/' . $p->foto);
                                        $photoUrl = file_exists($photoPath)
                                            ? asset('uploads/pegawai/' . $p->foto)
                                            : asset('images/default-avatar.png');
                                    @endphp
                                    <img src="{{ $photoUrl }}"
                                         alt="Foto {{ $p->nama }}"
                                         class="rounded-circle employee-card-photo"
                                         onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                                @else
                                    <div class="avatar-placeholder-large">
                                        {{ substr($p->nama, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <h5 class="card-title mb-1">{{ $p->nama }}</h5>
                            <div class="badge badge-info mb-2">{{ $p->jabatan }}</div>
                            <div class="card-text text-muted mb-3">
                                <div><i class="fas fa-phone mr-2"></i> {{ $p->telepon }}</div>
                                <div><i class="fas fa-envelope mr-2"></i> {{ $p->email }}</div>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-info" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <button type="button" class="btn btn-danger delete-btn"
                                        data-id="{{ $p->id }}"
                                        data-name="{{ $p->nama }}">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                        <h5>Belum ada data pegawai</h5>
                        <p class="text-muted">Tambahkan pegawai dengan mengklik tombol tambah pegawai di atas</p>
                    </div>
                </div>
                @endforelse
            </div>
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
                <p>Apakah Anda yakin ingin menghapus pegawai <span id="employeeName" class="font-weight-bold"></span>?</p>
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

<!-- Modal Photo Preview -->
<div class="modal fade" id="photoModal" tabindex="-1" role="dialog" aria-labelledby="photoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="photoModalLabel">Foto Pegawai</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="photoPreview" src="" alt="Foto Pegawai" class="img-fluid">
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.employee-photo {
    cursor: pointer;
    transition: transform 0.2s;
}

.employee-photo:hover {
    transform: scale(1.1);
}

.employee-card-photo {
    width: 120px;
    height: 120px;
    object-fit: cover;
    margin-bottom: 1rem;
}

.avatar-placeholder {
    width: 50px;
    height: 50px;
    background-color: #e9ecef;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
    border-radius: 50%;
}

.avatar-placeholder-large {
    width: 120px;
    height: 120px;
    background-color: #e9ecef;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    font-weight: bold;
    border-radius: 50%;
    margin: 0 auto 1rem;
}

.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
}

.empty-state {
    padding: 2rem;
    text-align: center;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();

    // Toggle view (table/card)
    $('#toggleView').on('click', function() {
        const tableView = $('#tableView');
        const cardView = $('#cardView');
        const viewText = $('#viewText');

        if (tableView.is(':visible')) {
            tableView.hide();
            cardView.show();
            viewText.text('Mode Tabel');
        } else {
            cardView.hide();
            tableView.show();
            viewText.text('Mode Kartu');
        }
    });

    // Search functionality
    $('#searchInput').on('keyup', function() {
        const value = $(this).val().toLowerCase();

        // Search in table view
        $('.employee-row').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });

        // Search in card view
        $('.employee-card').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Delete confirmation
    $('.delete-btn').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');

        $('#employeeName').text(name);
        $('#deleteForm').attr('action', `/admin/pegawai/${id}`);
        $('#deleteModal').modal('show');
    });

    // Photo preview
    $('.employee-photo').on('click', function() {
        const imgSrc = $(this).attr('src');
        $('#photoPreview').attr('src', imgSrc);
        $('#photoModal').modal('show');
    });
});
</script>
@endpush
