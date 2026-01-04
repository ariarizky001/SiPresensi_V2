{{-- resources/views/admin/schedule/index.blade.php --}}
@extends('layouts.app') {{-- Ganti kalau layout utama kamu bernama lain --}}

@section('title', 'Jadwal')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Kirim Jadwal ke Pegawai via WhatsApp</h4>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.schedule.sendWA') }}" method="POST">
        @csrf
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th><input type="checkbox" id="checkAll"></th>
                        <th>Nama</th>
                        <th>Nomor WhatsApp</th>
                        <th>Jabatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pegawai as $p)
                    <tr>
                        <td><input type="checkbox" name="pegawai_id[]" value="{{ $p->id }}"></td>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->telepon }}</td> {{-- Kolom WA ambil dari kolom telepon --}}
                        <td>{{ $p->jabatan }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <button type="submit" class="btn btn-success mt-3">Kirim WhatsApp</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('checkAll').addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('input[name="pegawai_id[]"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });
</script>
@endpush
