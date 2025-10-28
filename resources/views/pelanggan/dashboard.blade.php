{{-- 1. Beritahu Blade untuk memakai layout 'pelanggan.blade.php' --}}
@extends('layouts.pelanggan')

{{-- 2. Definisikan isi dari @yield('content') --}}
@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="h3 mb-3">Dashboard Pelanggan</h1>
        <p class="lead">Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>!</p>
        <hr>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header">
                Informasi Terbaru dari Admin
            </div>
            <div class="card-body">
                {{-- Nanti kita isi ini dengan data dari Fitur #3 (CRUD Informasi) --}}
                <p>Belum ada informasi terbaru saat ini.</p>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header">
                Tagihan Terakhir Anda
            </div>
            <div class="card-body">
                {{-- Nanti kita isi ini dengan data dari Fitur #2 (Tagihan) --}}
                <p>Belum ada data tagihan yang tercatat.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header">
                Aksi Cepat
            </div>
            <div class="list-group list-group-flush">
                {{-- Nanti kita arahkan ke halaman pengaduan dari Fitur #4 --}}
                <a href="#" class="list-group-item list-group-item-action">
                    Buat Pengaduan Baru
                </a>
                <a href="#" class="list-group-item list-group-item-action">
                    Lihat Riwayat Pembayaran
                </a>
            </div>
        </div>
    </div>
</div>
@endsection