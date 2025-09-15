@extends('layouts/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        {{ $title }}
    </h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Pendaftaran Pengguna</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('profil')}}" method="POST">
                @csrf

                <div class="form-group row">
                    <label for="nama" class="col-sm-2 col-form-label">Nama *</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="nama" name="nama" required>
                        <small class="form-text text-muted">Nama harus diisi dan maksimal 45 karakter.</small>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="nik" class="col-sm-2 col-form-label">NIK *</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="nik" name="nik" required>
                        <small class="form-text text-muted">NIK hanya angka 16 karakter.</small>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="email" class="col-sm-2 col-form-label">Email *</label>
                    <div class="col-sm-10">
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="nip" class="col-sm-2 col-form-label">NIP / NO THL</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="nip" name="nip">
                        <small class="form-text text-muted">NIP / NO THL hanya angka minimal 7 karakter dan maksimal 18 karakter.</small>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="whatsapp" class="col-sm-2 col-form-label">No. WhatsApp *</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="whatsapp" name="whatsapp" required>
                        <small class="form-text text-muted">Nomor WhatsApp harus diisi.</small>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="password" class="col-sm-2 col-form-label">Password *</label>
                    <div class="col-sm-10">
                        <input type="password" class="form-control" id="password" name="password" required>
                        <small class="form-text text-muted">Password minimal 8 karakter dengan kombinasi angka, huruf besar, huruf kecil, dan simbol.</small>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-sm-10 offset-sm-2 text-right">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
@endsection
