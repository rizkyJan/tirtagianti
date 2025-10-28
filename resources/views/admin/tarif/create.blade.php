@extends('layouts.app') {{-- Memakai layout admin SB Admin 2 --}}

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Tarif Baru</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulir Tarif</h6>
        </div>
        <div class="card-body">
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong> Ada masalah dengan input Anda.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.tarif.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama_tarif">Nama Tarif</label>
                    <input type="text" class="form-control" id="nama_tarif" name="nama_tarif" placeholder="Contoh: Rumah Tangga" value="{{ old('nama_tarif') }}">
                </div>
                <div class="form-group">
                    <label for="biaya_beban">Biaya Beban (Rp)</label>
                    <input type="number" class="form-control" id="biaya_beban" name="biaya_beban" placeholder="Contoh: 10000" value="{{ old('biaya_beban') }}">
                </div>
                <div class="form-group">
                    <label for="biaya_denda">Biaya Denda (Rp)</label>
                    <input type="number" class="form-control" id="biaya_denda" name="biaya_denda" placeholder="Contoh: 5000" value="{{ old('biaya_denda') }}">
                </div>
                <div class="form-group">
                    <label for="harga_per_m3">Harga per m³ (Rp)</label>
                    <input type="number" class="form-control" id="harga_per_m3" name="harga_per_m3" placeholder="Contoh: 2500" value="{{ old('harga_per_m3') }}">
                </div>
                
                <hr>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('admin.tarif.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Batal
                </a>
            </form>

        </div>
    </div>
</div>
@endsection