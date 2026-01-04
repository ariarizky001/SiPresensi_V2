{{-- resources/views/admin/position.blade.php --}}
@extends('layouts.app')
@section('content')
@extends('layout.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Lokasi Kantor</h4>
        <a href="{{ route('lokasi.create') }}" class="btn btn-primary" style="background-color: #5a00ff;">
            Tambah Data
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered text-center table-striped" style="background-color: #f5f7fa;">
            <thead class="text-muted">
                <tr>
                    <th>#</th>
                    <th>Kota</th>
                    <th>Alamat</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Is Used?</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lokasis as $lokasi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $lokasi->kota }}</td>
                        <td>{{ $lokasi->alamat }}</td>
                        <td>{{ $lokasi->latitude }}</td>
                        <td>{{ $lokasi->longitude }}</td>
                        <td>
                            @if($lokasi->is_used)
                                <span class="text-success">✔</span>
                            @else
                                <span class="text-danger">✘</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('lokasi.edit', $lokasi->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('lokasi.destroy', $lokasi->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Belum ada data lokasi kantor</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@endsection
