@extends('layouts/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        {{ $title }}
    </h1>

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Tambah Hak Akses</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('akses.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_akses">Nama Hak Akses</label>
                            <input type="text" class="form-control @error('nama_akses') is-invalid @enderror" 
                                   id="nama_akses" name="nama_akses" placeholder="Masukkan nama hak akses" 
                                   value="{{ old('nama_akses') }}" required>
                            @error('nama_akses')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="status" name="status" value="1" checked>
                                <label class="custom-control-label" for="status">Aktifkan Hak Akses</label>
                            </div>
                            <small class="form-text text-muted">Centang kotak untuk mengaktifkan hak akses ini</small>
                        </div>

                        <div class="form-group">
                            <label>Hak Akses Menu</label>
                            <div class="border p-3 rounded">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="menu_dashboard" name="menu[]" value="dashboard">
                                    <label class="custom-control-label" for="menu_dashboard">Dashboard</label>
                                </div>
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="menu_pengguna" name="menu[]" value="pengguna">
                                    <label class="custom-control-label" for="menu_pengguna">Pengguna</label>
                                </div>
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="menu_kategori" name="menu[]" value="kategori">
                                    <label class="custom-control-label" for="menu_kategori">Kategori</label>
                                </div>
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="menu_layanan" name="menu[]" value="layanan">
                                    <label class="custom-control-label" for="menu_layanan">Layanan</label>
                                </div>
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="menu_laporan" name="menu[]" value="laporan">
                                    <label class="custom-control-label" for="menu_laporan">Laporan</label>
                                </div>
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="menu_buku" name="menu[]" value="buku">
                                    <label class="custom-control-label" for="menu_buku">Buku</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="{{ route('akses') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection