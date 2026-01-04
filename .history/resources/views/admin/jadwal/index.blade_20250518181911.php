@extends('layouts.app')

@section('title', 'Kirim Pemberitahuan')

@section('content')
<div class="container-fluid">
    <h4>Kirim Pemberitahuan WhatsApp</h4>

    <form action="{{ route('admin.schedule.sendWA') }}" method="POST">
        @csrf

        <!-- Pilih Template -->
        <div class="form-group">
            <label for="template">Pilih Template</label>
            <select class="form-control" id="template" name="template">
                <option value="">-- Pilih Template --</option>
                <option value="rapat">Undangan Rapat</option>
                <option value="monitoring">Kunjungan Monitoring</option>
                <option value="custom">Custom Manual</option>
            </select>
        </div>

        <!-- Dynamic Input -->
        <div id="templateFields"></div>

        <!-- Tabel Pegawai -->
        <div class="table-responsive mt-3">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="checkAll"></th>
                        <th>Nama</th>
                        <th>No. WhatsApp</th>
                        <th>Jabatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pegawai as $p)
                    <tr>
                        <td><input type="checkbox" name="pegawai_id[]" value="{{ $p->id }}"></td>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->telepon }}</td>
                        <td>{{ $p->jabatan }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Preview Pesan -->
        <div class="form-group mt-4">
            <label>Preview Pesan</label>
            <textarea class="form-control" id="preview" rows="5" readonly></textarea>
        </div>

        <!-- Tombol Kirim -->
        <button type="submit" class="btn btn-success">Kirim WhatsApp</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    const templateSelect = document.getElementById('template');
    const templateFields = document.getElementById('templateFields');
    const previewBox = document.getElementById('preview');

    templateSelect.addEventListener('change', function () {
        const val = this.value;
        let html = '';

        if (val === 'rapat') {
            html = `
                <div class="form-group">
                    <label>Tanggal Rapat</label>
                    <input type="date" name="tanggal" class="form-control" id="tanggal">
                </div>
                <div class="form-group">
                    <label>Jam</label>
                    <input type="time" name="jam" class="form-control" id="jam">
                </div>
                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" id="lokasi">
                </div>
                <div class="form-group">
                    <label>Topik</label>
                    <input type="text" name="topik" class="form-control" id="topik">
                </div>
            `;
        } else if (val === 'monitoring') {
            html = `
                <div class="form-group">
                    <label>Tanggal Monitoring</label>
                    <input type="date" name="tanggal" class="form-control" id="tanggal">
                </div>
                <div class="form-group">
                    <label>Lokasi Tujuan</label>
                    <input type="text" name="lokasi" class="form-control" id="lokasi">
                </div>
                <div class="form-group">
                    <label>Keperluan</label>
                    <input type="text" name="keperluan" class="form-control" id="keperluan">
                </div>
            `;
        } else if (val === 'custom') {
            html = `
                <div class="form-group">
                    <label>Pesan Custom</label>
                    <textarea name="pesan_custom" class="form-control" rows="4" id="pesan_custom" placeholder="Tulis pesan di sini..."></textarea>
                </div>
            `;
        }

        templateFields.innerHTML = html;
        previewBox.value = '';

        setTimeout(bindPreviewListeners, 100); // Tunggu elemen dirender baru bind listener
    });

    function bindPreviewListeners() {
        const template = templateSelect.value;

        if (template === 'rapat') {
            ['tanggal', 'jam', 'lokasi', 'topik'].forEach(id => {
                document.getElementById(id).addEventListener('input', updatePreview);
            });
        } else if (template === 'monitoring') {
            ['tanggal', 'lokasi', 'keperluan'].forEach(id => {
                document.getElementById(id).addEventListener('input', updatePreview);
            });
        } else if (template === 'custom') {
            document.getElementById('pesan_custom').addEventListener('input', updatePreview);
        }
    }

    function updatePreview() {
        const template = templateSelect.value;
        let message = '';

        if (template === 'rapat') {
            const tanggal = document.getElementById('tanggal').value;
            const jam = document.getElementById('jam').value;
            const lokasi = document.getElementById('lokasi').value;
            const topik = document.getElementById('topik').value;

            message = `Assalamu'alaikum,\n\nDengan hormat,\nKami mengundang Bapak/Ibu untuk menghadiri rapat dengan rincian berikut:\n\n📅 Tanggal: ${tanggal}\n🕒 Jam: ${jam}\n📍 Lokasi: ${lokasi}\n📌 Topik: ${topik}\n\nAtas perhatian dan kehadirannya, kami ucapkan terima kasih.`;
        } else if (template === 'monitoring') {
            const tanggal = document.getElementById('tanggal').value;
            const lokasi = document.getElementById('lokasi').value;
            const keperluan = document.getElementById('keperluan').value;

            message = `Yth. Bapak/Ibu,\n\nKami akan melakukan kunjungan monitoring dengan rincian sebagai berikut:\n\n📅 Tanggal: ${tanggal}\n📍 Lokasi Tujuan: ${lokasi}\n📌 Keperluan: ${keperluan}\n\nMohon kesiapan dan kerjasamanya.`;
        } else if (template === 'custom') {
            const pesan = document.getElementById('pesan_custom').value;
            message = pesan;
        }

        previewBox.value = message;
    }

    // Check All
    document.getElementById('checkAll').addEventListener('change', function () {
        document.querySelectorAll('input[name="pegawai_id[]"]').forEach(cb => cb.checked = this.checked);
    });
</script>
@endsection

