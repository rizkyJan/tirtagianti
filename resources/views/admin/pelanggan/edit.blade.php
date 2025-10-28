@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Data Pelanggan</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulir Update Data: {{ $pelanggan->name }}</h6>
        </div>
        <div class="card-body">
            
            {{-- Form akan dikirim ke route 'admin.pelanggan.update' --}}
            <form action="{{ route('admin.pelanggan.update', $pelanggan->id) }}" method="POST">
                @csrf      {{-- Wajib untuk keamanan Laravel --}}
                @method('PUT') {{-- Wajib untuk method update --}}

                <div class="form-group row">
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                            placeholder="Masukkan Nama Lengkap" value="{{ old('name', $pelanggan->name) }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6">
                        <label for="no_sambungan">Nomor Sambungan</label>
                        <input type="text" class="form-control @error('no_sambungan') is-invalid @enderror" id="no_sambungan" name="no_sambungan"
                            placeholder="Contoh: 001/A" value="{{ old('no_sambungan', $pelanggan->no_sambungan) }}">
                        @error('no_sambungan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                        placeholder="Masukkan Email (untuk login pelanggan)" value="{{ old('email', $pelanggan->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="no_hp">Nomor HP (WhatsApp)</label>
                    <input type="text" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp"
                        placeholder="Contoh: 08123456789 (untuk notifikasi)" value="{{ old('no_hp', $pelanggan->no_hp) }}">
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat Lengkap</label>
                    <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat"
                        rows="3" placeholder="Masukkan Alamat Lengkap Pelanggan">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>
                <p class="text-muted">Update Password (Opsional):</p>
                <small class="form-text text-danger mb-2">
                    * Kosongkan field password jika Anda tidak ingin mengubah password pelanggan.
                </small>

                <div class="form-group row">
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <label for="password">Password Baru</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                            name="password" placeholder="Password Baru (Opsional)">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="password_confirmation"
                            name="password_confirmation" placeholder="Ulangi Password Baru">
                    </div>
                </div>

                <hr>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Data
                </button>
                <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </form>

        </div>
    </div>

</div>
<!-- /.container-fluid -->

@endsection
