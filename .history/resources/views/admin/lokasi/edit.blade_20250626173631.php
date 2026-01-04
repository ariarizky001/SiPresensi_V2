@extends('layouts.app') {{-- Sesuaikan dengan layout utama Anda --}}

@section('content')
<div class="container">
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

    <h4>Edit Lokasi</h4>

    <form action="{{ route('lokasi.update', $lokasi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="kota" class="form-label">Kota</label>
            <input type="text" name="kota" id="kota" class="form-control" value="{{ old('kota', $lokasi->kota) }}" required>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" name="alamat" id="alamat" class="form-control" value="{{ old('alamat', $lokasi->alamat) }}" required>
        </div>

        <div class="mb-3">
            <label for="latitude" class="form-label">Latitude</label>
            <input type="text" name="latitude" id="latitude" class="form-control @error('latitude') is-invalid @enderror"
                   value="{{ old('latitude', $lokasi->latitude) }}" required placeholder="Contoh: -6.175110"
                   pattern="-?\d+(\.\d+)?">
            <small class="form-text text-muted">Format: Angka desimal (contoh: -6.175110)</small>
            @error('latitude')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="longitude" class="form-label">Longitude</label>
            <input type="text" name="longitude" id="longitude" class="form-control @error('longitude') is-invalid @enderror"
                   value="{{ old('longitude', $lokasi->longitude) }}" required placeholder="Contoh: 106.827153"
                   pattern="-?\d+(\.\d+)?">
            <small class="form-text text-muted">Format: Angka desimal (contoh: 106.827153)</small>
            @error('longitude')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="digunakan" class="form-label">Digunakan</label>
            <select name="digunakan" id="digunakan" class="form-select">
                <option value="1" {{ $lokasi->digunakan ? 'selected' : '' }}>Ya</option>
                <option value="0" {{ !$lokasi->digunakan ? 'selected' : '' }}>Tidak</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
