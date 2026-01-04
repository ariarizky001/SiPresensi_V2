@extends('layouts.admin')

@section('title', 'Detail Akses Akun - ' . $pegawai->nama)

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Detail Akses Akun</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.pegawai.index') }}">Pegawai</a></li>
                        <li class="breadcrumb-item active">Detail Akses Akun</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Informasi Pegawai -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user"></i> Informasi Pegawai
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>NIK:</strong></td>
                                    <td>{{ $pegawai->nik }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama:</strong></td>
                                    <td>{{ $pegawai->nama }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Unit Kerja:</strong></td>
                                    <td>{{ $pegawai->unitKerja->nama_unit ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Email:</strong></td>
                                    <td>{{ $user->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Username:</strong></td>
                                    <td>{{ $user->username ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Role:</strong></td>
                                    <td>
                                        <span class="badge badge-info">{{ ucfirst($user->role ?? 'N/A') }}</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Device Binding -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-mobile-alt"></i> Status Device Binding
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-{{ $user->is_locked ? 'success' : 'warning' }}">
                                    <i class="fas fa-{{ $user->is_locked ? 'lock' : 'unlock' }}"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Status Device</span>
                                    <span class="info-box-number">
                                        {{ $user->is_locked ? 'Terikat' : 'Belum Terikat' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-clock"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Terakhir Login</span>
                                    <span class="info-box-number">
                                        @if($user->last_login)
                                            {{ \Carbon\Carbon::parse($user->last_login)->format('d/m/Y H:i') }}
                                        @else
                                            Belum pernah login
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($user->is_locked && $user->imei_device)
                        <div class="alert alert-info">
                            <h5><i class="icon fas fa-info"></i> Device Terikat</h5>
                            <p class="mb-2">Akun ini sudah terikat dengan perangkat mobile dengan IMEI:</p>
                            <code>{{ $user->imei_device }}</code>
                            <p class="mt-2 mb-0">
                                <small class="text-muted">
                                    Untuk mengizinkan login dari perangkat baru, admin dapat mereset device binding.
                                </small>
                            </p>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <h5><i class="icon fas fa-exclamation-triangle"></i> Device Belum Terikat</h5>
                            <p class="mb-0">
                                Akun ini belum terikat dengan perangkat mobile. 
                                Pegawai dapat login dari perangkat manapun untuk pertama kali.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Token Aktif -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-key"></i> Token Aktif
                    </h3>
                </div>
                <div class="card-body">
                    @if($activeTokens->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Token</th>
                                        <th>Dibuat</th>
                                        <th>Terakhir Digunakan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeTokens as $index => $token)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $token->name }}</td>
                                            <td>{{ $token->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                @if($token->last_used_at)
                                                    {{ $token->last_used_at->format('d/m/Y H:i') }}
                                                @else
                                                    <span class="text-muted">Belum digunakan</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-success">Aktif</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-key fa-2x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada token aktif</h5>
                            <p class="text-muted">User belum memiliki token aktif.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Aksi -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cogs"></i> Aksi
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            @if($user->is_locked)
                                <form method="POST" action="{{ route('admin.pegawai.reset-device', $pegawai->id) }}" 
                                      onsubmit="return confirm('Yakin ingin mereset device binding untuk pegawai ini? Semua token aktif akan dihapus.')">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="btn btn-warning btn-lg">
                                        <i class="fas fa-mobile-alt"></i> Reset Device Binding
                                    </button>
                                </form>
                                <p class="text-muted mt-2">
                                    <small>
                                        Reset device binding akan menghapus semua token aktif dan mengizinkan login dari perangkat baru.
                                    </small>
                                </p>
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    Device binding belum aktif. Tidak ada yang perlu direset.
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('admin.pegawai.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pegawai
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
.info-box {
    background: #fff;
    border-radius: 0.25rem;
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    display: flex;
    margin-bottom: 1rem;
    min-height: 80px;
    padding: .5rem;
    position: relative;
    width: 100%;
}

.info-box-icon {
    align-items: center;
    border-radius: 0.25rem;
    display: flex;
    font-size: 1.875rem;
    justify-content: center;
    text-align: center;
    width: 70px;
}

.info-box-content {
    display: flex;
    flex: 1;
    flex-direction: column;
    justify-content: center;
    padding: 0 10px;
}

.info-box-text {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    text-transform: uppercase;
    font-weight: bold;
    font-size: 0.875rem;
}

.info-box-number {
    display: block;
    font-weight: bold;
    font-size: 1.875rem;
}
</style>
@endpush
