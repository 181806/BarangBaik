@extends('user.layout')

@section('content')
    <div class="container">
        <!-- Welcome Banner -->
        <div class="card mb-4" style="background: linear-gradient(135deg, #416545 0%, #2d4a32 100%); color: white;">
            <div class="card-body p-4">
                <h2 class="mb-2"><i class="bi bi-person-heart"></i> Selamat Datang, {{ Auth::user()->nama }}!</h2>
                <p class="mb-0">Terima kasih telah menjadi bagian dari BarangBaik. Mari bantu mereka yang membutuhkan.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white" style="background: linear-gradient(135deg, #28a745 0%, #20883a 100%);">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Total Donasi</h6>
                                <h2 class="mb-0">{{ $totalDonasi }}</h2>
                            </div>
                            <i class="bi bi-gift" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white" style="background: linear-gradient(135deg, #ffc107 0%, #e6ac00 100%);">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Pending</h6>
                                <h2 class="mb-0">{{ $pendingDonasi }}</h2>
                            </div>
                            <i class="bi bi-clock-history" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title mb-1">Diterima</h6>
                                <h2 class="mb-0">{{ $diterimaDonasi }}</h2>
                            </div>
                            <i class="bi bi-check-circle" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Donations -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center"
                style="background-color: #416545; color: white;">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Donasi Terakhir</h5>
                <a href="{{ route('donasi.history') }}" class="btn btn-light btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Bencana</th>
                                <th>Kategori</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDonasi as $donasi)
                                <tr>
                                    <td>{{ $donasi->nama_barang }}</td>
                                    <td>
                                        @if($donasi->bencana)
                                            {{ $donasi->bencana->bencana }} - {{ $donasi->bencana->lokasi }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $donasi->kategori_barang }}</span></td>
                                    <td>
                                        @if($donasi->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($donasi->status == 'diterima')
                                            <span class="badge bg-success">Diterima</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                        <p class="mt-2 text-muted">Belum ada donasi</p>
                                    </td>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Available Disasters -->
        <div class="card">
            <div class="card-header" style="background-color: #416545; color: white;">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Bencana yang Membutuhkan Bantuan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($bencana as $item)
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $item->bencana }}</h5>
                                    <p class="card-text">
                                        <i class="bi bi-geo-alt text-danger"></i> {{ $item->lokasi }}<br>
                                        <small class="text-muted">{{ Str::limit($item->deskripsi, 80) }}</small>
                                    </p>
                                </div>
                                <div class="card-footer bg-white border-0">
                                    <a href="/donasi/{{ $item->id_bencana }}/form" class="btn btn-primary btn-sm w-100">
                                        <i class="bi bi-hand-thumbs-up"></i> Donasi Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="mt-2 text-muted">Belum ada bencana</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection