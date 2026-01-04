@extends('user.layout')

@section('content')
    <div class="container">
        <h2 class="page-title">Pilih Bencana untuk Donasi</h2>

        <p class="lead mb-4">Silakan pilih bencana yang ingin Anda bantu dengan donasi barang Anda</p>

        <div class="row">
            @forelse($bencana as $item)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm hover-shadow">
                        @if($item->gambar_bencana)
                            <img src="{{ asset('assets/img/' . $item->gambar_bencana) }}" class="card-img-top"
                                alt="{{ $item->bencana }}" style="height: 180px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                style="height: 180px;">
                                <i class="bi bi-exclamation-triangle" style="font-size: 3rem; color: #dc3545;"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-danger">
                                <i class="bi bi-exclamation-triangle-fill"></i> {{ $item->bencana }}
                            </h5>
                            <h6 class="text-muted mb-3">
                                <i class="bi bi-geo-alt"></i> {{ $item->lokasi }}
                            </h6>
                            <p class="card-text text-muted small flex-grow-1">
                                {{ Str::limit($item->deskripsi, 100) }}
                            </p>

                            <div class="mt-auto">
                                <a href="{{ route('donasi.form', $item->id_bencana) }}" class="btn btn-primary w-100">
                                    <i class="bi bi-hand-thumbs-up"></i> Donasi untuk Bencana Ini
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 5rem; color: #ccc;"></i>
                    <h4 class="mt-3 text-muted">Belum Ada Bencana</h4>
                    <p class="text-muted">Saat ini belum ada bencana yang membutuhkan bantuan</p>
                </div>
            @endforelse
        </div>
    </div>

    <style>
        .hover-shadow {
            transition: all 0.3s ease;
        }

        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2) !important;
        }
    </style>
@endsection