@extends('layouts.app')

@section('title', 'Edit Unit Kerja')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-dark">
            <i class="fas fa-edit text-primary mr-2"></i> Edit Unit Kerja
        </h3>
        <div>
            <a href="{{ route('unitkerja.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-building mr-2"></i> Form Edit Unit Kerja
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('unitkerja.update', $unitKerja->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kode_unit" class="form-label">
                                        Kode Unit Kerja <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('kode_unit') is-invalid @enderror" 
                                           id="kode_unit" 
                                           name="kode_unit" 
                                           value="{{ old('kode_unit', $unitKerja->kode_unit) }}" 
                                           placeholder="Contoh: IT, HRD, FIN"
                                           maxlength="20"
                                           required>
                                    @error('kode_unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Kode unik untuk unit kerja (maksimal 20 karakter)
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="form-label">
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value="">Pilih Status</option>
                                        <option value="aktif" {{ old('status', $unitKerja->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="nonaktif" {{ old('status', $unitKerja->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="nama_unit" class="form-label">
                                Nama Unit Kerja <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nama_unit') is-invalid @enderror" 
                                   id="nama_unit" 
                                   name="nama_unit" 
                                   value="{{ old('nama_unit', $unitKerja->nama_unit) }}" 
                                   placeholder="Contoh: Divisi Teknologi Informasi"
                                   maxlength="100"
                                   required>
                            @error('nama_unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" 
                                      name="deskripsi" 
                                      rows="4" 
                                      placeholder="Deskripsi singkat tentang unit kerja ini...">{{ old('deskripsi', $unitKerja->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i> Update Data
                            </button>
                            <a href="{{ route('unitkerja.index') }}" class="btn btn-secondary ml-2">
                                <i class="fas fa-times mr-2"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle mr-2"></i> Informasi Unit Kerja
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-primary">Data Saat Ini:</h6>
                        <p><strong>Kode:</strong> <code>{{ $unitKerja->kode_unit }}</code></p>
                        <p><strong>Nama:</strong> {{ $unitKerja->nama_unit }}</p>
                        <p><strong>Status:</strong> 
                            @if($unitKerja->status == 'aktif')
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-secondary">Nonaktif</span>
                            @endif
                        </p>
                        <p><strong>Jumlah Pegawai:</strong> 
                            <span class="badge badge-info">{{ $unitKerja->pegawai->count() }} Pegawai</span>
                        </p>
                    </div>

                    <hr>

                    <h6 class="text-warning">Peringatan:</h6>
                    <div class="alert alert-warning">
                        <small>
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Mengubah kode unit kerja akan mempengaruhi data pegawai yang terhubung dengan unit ini.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto uppercase kode unit
    $('#kode_unit').on('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Character counter
    $('#kode_unit').on('input', function() {
        const maxLength = 20;
        const currentLength = this.value.length;
        const remaining = maxLength - currentLength;
        
        if (remaining < 0) {
            this.value = this.value.substring(0, maxLength);
        }
    });

    $('#nama_unit').on('input', function() {
        const maxLength = 100;
        const currentLength = this.value.length;
        const remaining = maxLength - currentLength;
        
        if (remaining < 0) {
            this.value = this.value.substring(0, maxLength);
        }
    });
});
</script>
@endpush
