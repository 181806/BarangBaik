@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Detail Donasi #{{ $donasi->id_donasi }}</h2>
            <a href="{{ route('admin.donasi') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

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

            <!-- Informasi Donatur -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header" style="background-color: #416545; color: white;">
                        <h5 class="mb-0"><i class="bi bi-person-circle"></i> Informasi Donatur</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%" class="fw-bold">Nama Donatur</td>
                                <td>{{ $donasi->nama_donatur }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Kontak</td>
                                <td>{{ $donasi->kontak }}</td>
                            </tr>
                            @if($donasi->bencana)
                                <tr>
                                    <td class="fw-bold">Untuk Bencana</td>
                                    <td>
                                        <strong>{{ $donasi->bencana->bencana }}</strong><br>
                                        <small class="text-muted">
                                            <i class="bi bi-geo-alt"></i> {{ $donasi->bencana->lokasi }}
                                        </small>
                                    </td>
                                </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        @if($donasi->status == 'pending')
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Aksi</h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">Silakan terima atau tolak donasi ini:</p>
                    <form action="{{ route('admin.donasi.approve', $donasi->id_donasi) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-check-circle"></i> Terima Donasi
                        </button>
                    </form>

                    <form action="{{ route('admin.donasi.reject', $donasi->id_donasi) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Yakin menolak donasi ini?')">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-lg">
                            <i class="bi bi-x-circle"></i> Tolak Donasi
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Donasi ini sudah diproses dengan status:
                @if($donasi->status == 'diterima')
                    <strong>Diterima</strong>
                @else
                    <strong>Ditolak</strong>
                @endif
            </div>
        @endif
    </div>
@endsection