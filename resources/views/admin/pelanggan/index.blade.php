@extends('layouts.app') {{-- Memakai layout admin SB Admin 2 --}}

@section('content')
    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Manajemen Pelanggan</h1>
        <p class="mb-4">Daftar semua pelanggan yang terdaftar di sistem Pamsimas.</p>

        <!-- Tombol Tambah Pelanggan -->
        {{-- Kita arahkan ke rute 'create' yang akan kita buat nanti --}}
        <a href="{{ route('admin.pelanggan.create') }}" class="btn btn-primary btn-icon-split mb-3">
            <span class="icon text-white-50">
                <i class="fas fa-plus"></i>
            </span>
            <span class="text">Tambah Pelanggan Baru</span>
        </a>

        <!-- DataTables Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Data Pelanggan</h6>
            </div>
            <div class="card-body">

                {{-- Pesan Sukses (jika ada) --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>No. Sambungan</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- 
                          Ini adalah loop untuk menampilkan data pelanggan 
                          yang dikirim dari PelangganController@index 
                        --}}
                            @forelse ($pelanggan as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->no_sambungan ?? '-' }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->nomor_hp ?? '-' }}</td>
                                    <td>
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.pelanggan.edit', $user->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        {{-- Tombol Hapus (akan memicu modal) --}}
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                            data-target="#deleteModal-{{ $user->id }}">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>

                                        <!-- Modal Konfirmasi Hapus -->
                                        <div class="modal fade" id="deleteModal-{{ $user->id }}" tabindex="-1"
                                            role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                                                        <button class="close" type="button" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Anda yakin ingin menghapus pelanggan
                                                        <strong>{{ $user->name }}</strong>? Tindakan ini tidak dapat
                                                        dibatalkan.
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button class="btn btn-secondary" type="button"
                                                            data-dismiss="modal">Batal</button>
                                                        <form action="{{ route('admin.pelanggan.destroy', $user->id) }}"
                                                            method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            @empty
                                {{-- Jika data pelanggan kosong --}}
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data pelanggan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <!-- /.container-fluid -->
@endsection
