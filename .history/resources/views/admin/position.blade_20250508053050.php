@extends('layouts.app') {{-- Ganti sesuai layout kamu --}}
@section('content')
<div class="container">
    <h2>Data Lokasi Kantor</h2>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Form Tambah Lokasi --}}
    <div class="card mb-4">
        <div class="card-header">Tambah Lokasi Kantor</div>
        <div class="card-body">
            <form action="{{ route('locations.store') }}" method="POST">
                @csrf
                <div class="form-group mb-2">
                    <label>Kota</label>
                    <input type="text" name="kota" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" required></textarea>
                </div>
                <div class="form-group mb-2">
                    <label>Latitude</label>
                    <input type="text" name="latitude" class="form-control" required>
                </div>
                <div class="form-group mb-2">
                    <label>Longitude</label>
                    <input type="text" name="longitude" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Gunakan Lokasi Ini?</label>
                    <select name="is_active" class="form-control" required>
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Tambah Lokasi</button>
            </form>
        </div>
    </div>

    {{-- Tabel Lokasi --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kota</th>
                <th>Alamat</th>
                <th>Latitude</th>
                <th>Longitude</th>
                <th>Digunakan?</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($locations as $location)
            <tr>
                <td>{{ $location->kota }}</td>
                <td>{{ $location->alamat }}</td>
                <td>{{ $location->latitude }}</td>
                <td>{{ $location->longitude }}</td>
                <td>
                    @if($location->is_active)
                        <span class="badge bg-success">Ya</span>
                    @else
                        <span class="badge bg-secondary">Tidak</span>
                    @endif
                </td>
                <td>
                    {{-- Form Edit (pakai modal untuk UX lebih baik, ini versi inline) --}}
                    <form action="{{ route('locations.update', $location->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="button" class="btn btn-sm btn-warning" onclick="editForm({{ $location }})">Edit</button>
                    </form>

                    {{-- Delete --}}
                    <form action="{{ route('locations.destroy', $location->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- Modal Edit Lokasi --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="editForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Lokasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-2">
                    <label>Kota</label>
                    <input type="text" name="kota" class="form-control" id="editKota" required>
                </div>
                <div class="form-group mb-2">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" id="editAlamat" required></textarea>
                </div>
                <div class="form-group mb-2">
                    <label>Latitude</label>
                    <input type="text" name="latitude" class="form-control" id="editLatitude" required>
                </div>
                <div class="form-group mb-2">
                    <label>Longitude</label>
                    <input type="text" name="longitude" class="form-control" id="editLongitude" required>
                </div>
                <div class="form-group mb-2">
                    <label>Gunakan Lokasi Ini?</label>
                    <select name="is_active" class="form-control" id="editIsActive" required>
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </form>
  </div>
</div>

{{-- Script Modal --}}
<script>
function editForm(location) {
    const form = document.getElementById('editForm');
    form.action = `/locations/${location.id}`;
    document.getElementById('editKota').value = location.kota;
    document.getElementById('editAlamat').value = location.alamat;
    document.getElementById('editLatitude').value = location.latitude;
    document.getElementById('editLongitude').value = location.longitude;
    document.getElementById('editIsActive').value = location.is_active ? 1 : 0;

    var myModal = new bootstrap.Modal(document.getElementById('editModal'));
    myModal.show();
}
</script>
@endsection
