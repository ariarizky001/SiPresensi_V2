{{-- resources/views/admin/absensi.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Absensi</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Tanggal</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Pulang</th>
                                    <th>Status</th>
                                    <th>Lokasi Masuk</th>
                                    <th>Foto Masuk</th>
                                    <th>Lokasi Pulang</th>
                                    <th>Foto Pulang</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($absensi as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->user->name }}</td>
                                    <td>{{ $item->tanggal->format('Y-m-d') }}</td>
                                    <td>{{ $item->jam_masuk ? $item->jam_masuk->format('H:i:s') : '-' }}</td>
                                    <td>{{ $item->jam_pulang ? $item->jam_pulang->format('H:i:s') : '-' }}</td>
                                    <td>{{ $item->status }}</td>
                                    <td>{{ $item->lokasi_masuk }}</td>
                                    <td>
                                        @if($item->foto_masuk)
                                            <img src="{{ asset('storage/' . $item->foto_masuk) }}"
                                                 alt="Foto Masuk"
                                                 class="img-thumbnail"
                                                 style="max-width: 100px;">
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $item->lokasi_pulang }}</td>
                                    <td>
                                        @if($item->foto_pulang)
                                            <img src="{{ asset('storage/' . $item->foto_pulang) }}"
                                                 alt="Foto Pulang"
                                                 class="img-thumbnail"
                                                 style="max-width: 100px;">
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($absensi instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        <div class="mt-3">
                            {{ $absensi->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .table-responsive {
        overflow-x: auto;
    }
    .img-thumbnail {
        cursor: pointer;
        transition: transform 0.2s;
    }
    .img-thumbnail:hover {
        transform: scale(1.1);
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add click event to images to show them in full size
    document.querySelectorAll('.img-thumbnail').forEach(function(img) {
        img.addEventListener('click', function() {
            window.open(this.src, '_blank');
        });
    });
});
</script>
@endpush
@endsection
