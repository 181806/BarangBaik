@extends('user.layout')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-title mb-0">Detail Donasi #{{ $donasi->id_donasi }}</h2>
            <a href="{{ route('donasi.history') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="row">
            <!-- Informasi Barang -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header" style="background-color: #416545; color: white;">
                        <h5 class="mb-0"><i class="bi bi-box"></i> Informasi Barang</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%" class="fw-bold">Nama Barang</td>
                                <td>{{ $donasi->nama_barang }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Kategori</td>
                                <td><span class="badge bg-secondary">{{ $donasi->kategori_barang }}</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Kondisi</td>
                                <td><span class="badge bg-info">{{ $donasi->kondisi_barang }}</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Deskripsi</td>
                                <td>{{ $donasi->deskripsi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status</td>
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
                        </table>
                    </div>
                </div>
            </div>

            <!-- Informasi Bencana -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header" style="background-color: #416545; color: white;">
                        <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Informasi Bencana</h5>
                    </div>
                    <div class="card-body">
                        @if($donasi->bencana)
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%" class="fw-bold">Bencana</td>
                                    <td>{{ $donasi->bencana->bencana }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Lokasi</td>
                                    <td>
                                        <i class="bi bi-geo-alt text-danger"></i> {{ $donasi->bencana->lokasi }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Deskripsi</td>
                                    <td>{{ $donasi->bencana->deskripsi }}</td>
                                </tr>
                            </table>
                        @else
                            <p class="text-muted">Informasi bencana tidak tersedia</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Information -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Status Donasi</h5>
            </div>
            <div class="card-body">
                @if($donasi->status == 'pending')
                    <div class="alert alert-warning">
                        <i class="bi bi-clock-history"></i>
                        Donasi Anda sedang dalam proses review oleh admin. Harap tunggu konfirmasi.
                    </div>
                @elseif($donasi->status == 'diterima')
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i>
                        Selamat! Donasi Anda telah diterima. Terima kasih atas kontribusi Anda untuk membantu korban bencana.
                    </div>
                @else
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle"></i>
                        Maaf, donasi Anda ditolak. Silakan coba lagi dengan barang lain yang lebih sesuai kebutuhan.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection