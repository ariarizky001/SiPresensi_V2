@extends('layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0 text-center">Edit Staff</h4>
                </div>

                <div class="card-body">
                    <div class="alert alert-warning">
                        <strong>Keterangan!!</strong><br>
                        Inputan yang ditandai bintang merah (<span class="text-danger">*</span>) harus diisi!
                    </div>

                    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group row">
                            <label for="nama" class="col-sm-3 col-form-label">Nama <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $pegawai->nama) }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="foto" class="col-sm-3 col-form-label">Foto</label>
                            <div class="col-sm-9">
                                <input type="file" name="foto" class="form-control-file" accept="image/*">
                                @if ($pegawai->foto)
                                    <small>Foto sekarang: <a href="{{ asset('uploads/pegawai/'.$pegawai->foto) }}" target="_blank">Lihat</a></small>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="jabatan" class="col-sm-3 col-form-label">Jabatan <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $pegawai->jabatan) }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="telepon" class="col-sm-3 col-form-label">No. Telp <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $pegawai->telepon) }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="email" class="col-sm-3 col-form-label">Email <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="email" name="email" class="form-control" value="{{ old('email', $pegawai->email) }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="nik" class="col-sm-3 col-form-label">NIK <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="text" name="nik" id="nik" class="form-control" value="{{ $pegawai->nik }}" readonly>
                            </div>
                        </div>

                        <div class="form-group row mt-4">
                            <div class="col-sm-9 offset-sm-3">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
