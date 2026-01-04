<!-- resources/views/admin/schedule/index.blade.php -->
<form action="{{ route('admin.schedule.sendWA') }}" method="POST">
    @csrf
    <table class="table">
        <thead>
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
                <td>{{ $p->wa }}</td>
                <td>{{ $p->jabatan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <button type="submit" class="btn btn-success">Kirim WhatsApp</button>
</form>

<script>
    document.getElementById('checkAll').addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('input[name="pegawai_id[]"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });
</script>
