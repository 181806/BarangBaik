@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <h2 class="mb-4">Dashboard Admin</h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Total Donasi</h5>
                        <h2 class="mb-0">{{ $totalDonasi }}</h2>
                        <p class="mb-0 small">Semua donasi yang masuk</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5 class="card-title">Donasi Pending</h5>
                        <h2 class="mb-0">{{ $donasiPending }}</h2>
                        <p class="mb-0 small">Menunggu verifikasi</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Total Bencana</h5>
                        <h2 class="mb-0">{{ $totalBencana }}</h2>
                        <p class="mb-0 small">Bencana terdaftar</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Donations -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Donasi Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Donatur</th>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDonasi as $donasi)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $donasi->nama_donatur }}</td>
                                    <td>{{ $donasi->nama_barang }}</td>
                                    <td>{{ $donasi->kategori_barang }}</td>
                                    <td>
                                        @if($donasi->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($donasi->status == 'diterima')
                                            <span class="badge bg-success">Diterima</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada donasi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection