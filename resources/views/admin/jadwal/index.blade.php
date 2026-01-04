@extends('layouts.app')

@section('title', 'Kirim Pemberitahuan WhatsApp')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Main Card -->
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fab fa-whatsapp mr-2"></i> Kirim Pemberitahuan WhatsApp
                    </h3>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('jadwal.kirim') }}" method="POST">
                        @csrf
                        
                        <!-- Template Selection -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card shadow-sm">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0"><i class="fas fa-envelope-open-text mr-1"></i> Pilih Template Pesan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <select name="template" id="template" class="form-control" required>
                                                <option value="">-- Pilih Template --</option>
                                                <option value="rapat">Undangan Rapat</option>
                                                <option value="monitoring">Kunjungan Monitoring</option>
                                                <option value="custom">Custom Manual</option>
                                            </select>
                                        </div>
                                        
                                        <div id="templateFields"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card shadow-sm">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0"><i class="fas fa-eye mr-1"></i> Preview Pesan</h5>
                                    </div>
                                    <div class="card-body">
                                        <textarea id="preview" class="form-control" rows="12" readonly style="background-color: #f8f9fa;"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Employee Selection -->
                        <div class="card shadow-sm mt-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0"><i class="fas fa-users mr-1"></i> Pilih Penerima</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-3">
                                    <div>
                                        <button type="button" class="btn btn-sm btn-outline-primary" id="checkAll">
                                            <i class="fas fa-check-square mr-1"></i> Pilih Semua
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" id="uncheckAll">
                                            <i class="fas fa-square mr-1"></i> Batalkan Semua
                                        </button>
                                    </div>
                                    <div class="input-group" style="width: 300px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        </div>
                                        <input type="text" id="searchEmployee" class="form-control" placeholder="Cari pegawai...">
                                    </div>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="50px" class="text-center"><i class="fas fa-check"></i></th>
                                                <th>Nama</th>
                                                <th>No. WhatsApp</th>
                                                <th>Jabatan</th>
                                            </tr>
                                        </thead>
                                        <tbody id="employeeTable">
                                            @foreach($pegawai as $p)
                                                <tr class="employee-row">
                                                    <td class="text-center">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input employee-check" name="pegawai_id[]" value="{{ $p->id }}" id="emp-{{ $p->id }}">
                                                            <label class="custom-control-label" for="emp-{{ $p->id }}"></label>
                                                        </div>
                                                    </td>
                                                    <td><strong>{{ $p->nama }}</strong></td>
                                                    <td><i class="fab fa-whatsapp text-success mr-1"></i> {{ $p->telepon }}</td>
                                                    <td>{{ $p->jabatan }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div id="employeeCount" class="mt-3">
                                    Pegawai terpilih: <span class="badge badge-primary">0</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Send Button -->
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fab fa-whatsapp mr-2"></i> Kirim Pesan WhatsApp
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Template selection and preview
    const templateSelect = document.getElementById('template');
    const templateFields = document.getElementById('templateFields');
    const previewBox = document.getElementById('preview');

    templateSelect.addEventListener('change', function() {
        const val = this.value;
        let html = '';

        if(val === 'rapat') {
            html = `
                <div class="form-group">
                    <label><i class="far fa-calendar-alt mr-1"></i> Tanggal Rapat</label>
                    <input type="date" name="tanggal" class="form-control" id="tanggal" required>
                </div>
                <div class="form-group">
                    <label><i class="far fa-clock mr-1"></i> Jam</label>
                    <input type="time" name="jam" class="form-control" id="jam" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt mr-1"></i> Lokasi</label>
                    <input type="text" name="lokasi" class="form-control" id="lokasi" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-tag mr-1"></i> Topik</label>
                    <input type="text" name="topik" class="form-control" id="topik" required>
                </div>
            `;
        } else if(val === 'monitoring') {
            html = `
                <div class="form-group">
                    <label><i class="far fa-calendar-alt mr-1"></i> Tanggal Monitoring</label>
                    <input type="date" name="tanggal" class="form-control" id="tanggal" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt mr-1"></i> Lokasi Tujuan</label>
                    <input type="text" name="lokasi" class="form-control" id="lokasi" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-clipboard-list mr-1"></i> Keperluan</label>
                    <input type="text" name="keperluan" class="form-control" id="keperluan" required>
                </div>
            `;
        } else if(val === 'custom') {
            html = `
                <div class="form-group">
                    <label><i class="fas fa-pencil-alt mr-1"></i> Pesan Custom</label>
                    <textarea name="pesan_custom" class="form-control" id="pesan_custom" rows="5" placeholder="Tulis pesan di sini..." required></textarea>
                </div>
            `;
        }

        templateFields.innerHTML = html;
        previewBox.value = '';
        bindPreviewListeners();
    });

    function bindPreviewListeners() {
        const template = templateSelect.value;
        if(template === 'rapat') {
            ['tanggal','jam','lokasi','topik'].forEach(id => {
                document.getElementById(id).addEventListener('input', updatePreview);
            });
        } else if(template === 'monitoring') {
            ['tanggal','lokasi','keperluan'].forEach(id => {
                document.getElementById(id).addEventListener('input', updatePreview);
            });
        } else if(template === 'custom') {
            document.getElementById('pesan_custom').addEventListener('input', updatePreview);
        }
    }

    function updatePreview() {
        const template = templateSelect.value;
        let message = '';

        if(template === 'rapat') {
            const tanggal = document.getElementById('tanggal').value;
            const jam = document.getElementById('jam').value;
            const lokasi = document.getElementById('lokasi').value;
            const topik = document.getElementById('topik').value;
            message = `Assalamu'alaikum,\n\nDengan hormat,\nKami mengundang Bapak/Ibu untuk menghadiri rapat dengan rincian:\n\n📅 Tanggal: ${tanggal}\n🕒 Jam: ${jam}\n📍 Lokasi: ${lokasi}\n📌 Topik: ${topik}\n\nTerima kasih.`;
        } else if(template === 'monitoring') {
            const tanggal = document.getElementById('tanggal').value;
            const lokasi = document.getElementById('lokasi').value;
            const keperluan = document.getElementById('keperluan').value;
            message = `Yth. Bapak/Ibu,\n\nKami akan melakukan kunjungan monitoring dengan rincian:\n\n📅 Tanggal: ${tanggal}\n📍 Lokasi Tujuan: ${lokasi}\n📌 Keperluan: ${keperluan}\n\nMohon kesiapan.`;
        } else if(template === 'custom') {
            const pesan = document.getElementById('pesan_custom').value;
            message = pesan;
        }

        previewBox.value = message;
    }

    // Employee selection
    const checkAllBtn = document.getElementById('checkAll');
    const uncheckAllBtn = document.getElementById('uncheckAll');
    const employeeCheckboxes = document.querySelectorAll('.employee-check');
    const employeeCountSpan = document.querySelector('#employeeCount .badge');
    const searchInput = document.getElementById('searchEmployee');
    
    function updateSelectedCount() {
        const count = document.querySelectorAll('.employee-check:checked').length;
        employeeCountSpan.textContent = count;
        
        if (count > 0) {
            employeeCountSpan.classList.remove('badge-primary');
            employeeCountSpan.classList.add('badge-success');
        } else {
            employeeCountSpan.classList.remove('badge-success');
            employeeCountSpan.classList.add('badge-primary');
        }
    }
    
    checkAllBtn.addEventListener('click', function() {
        employeeCheckboxes.forEach(cb => {
            const row = cb.closest('tr');
            if (row.style.display !== 'none') {
                cb.checked = true;
            }
        });
        updateSelectedCount();
    });
    
    uncheckAllBtn.addEventListener('click', function() {
        employeeCheckboxes.forEach(cb => cb.checked = false);
        updateSelectedCount();
    });
    
    employeeCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateSelectedCount);
    });
    
    // Search functionality
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('.employee-row');
        
        rows.forEach(row => {
            const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const phone = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
            const position = row.querySelector('td:nth-child(4)').textContent.toLowerCase();
            
            if (name.includes(searchTerm) || phone.includes(searchTerm) || position.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
@endpush
