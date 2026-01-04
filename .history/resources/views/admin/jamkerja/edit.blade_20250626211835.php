@extends('layouts.app')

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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Jam Kerja</h4>
                </div>
                <div class="card-body">
                    <!-- Data Lama -->
                    <div class="alert alert-info">
                        <h5>Data Saat Ini:</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Hari:</strong> {{ $jamkerja->hari }}</p>
                                <p><strong>Jam Masuk:</strong> {{ \Carbon\Carbon::parse($jamkerja->jam_masuk)->format('H:i') }}</p>
                                <p><strong>Jam Pulang:</strong> {{ \Carbon\Carbon::parse($jamkerja->jam_pulang)->format('H:i') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong> {{ $jamkerja->status }}</p>
                                <p><strong>Keterangan:</strong> {{ $jamkerja->keterangan ?: '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Edit -->
                    <form action="{{ route('jamkerja.update', $jamkerja->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-control" required>
                                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                                    <option value="{{ $hari }}" {{ old('hari', $jamkerja->hari) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Jam Masuk</label>
                            <input type="time" name="jam_masuk" class="form-control"
                                value="{{ old('jam_masuk', \Carbon\Carbon::parse($jamkerja->jam_masuk)->format('H:i')) }}"
                                required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Jam Pulang</label>
                            <input type="time" name="jam_pulang" class="form-control"
                                value="{{ old('jam_pulang', \Carbon\Carbon::parse($jamkerja->jam_pulang)->format('H:i')) }}"
                                required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="Aktif" {{ old('status', $jamkerja->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Nonaktif" {{ old('status', $jamkerja->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control"
                                value="{{ old('keterangan', $jamkerja->keterangan) }}"
                                placeholder="Masukkan keterangan (opsional)">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('jamkerja.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set nilai default untuk jam masuk dan jam pulang
    const jamMasukInput = document.querySelector('input[name="jam_masuk"]');
    const jamPulangInput = document.querySelector('input[name="jam_pulang"]');

    if (jamMasukInput && !jamMasukInput.value) {
        jamMasukInput.value = '{{ \Carbon\Carbon::parse($jamkerja->jam_masuk)->format("H:i") }}';
    }

    if (jamPulangInput && !jamPulangInput.value) {
        jamPulangInput.value = '{{ \Carbon\Carbon::parse($jamkerja->jam_pulang)->format("H:i") }}';
    }
});
</script>
@endpush
@endsection
