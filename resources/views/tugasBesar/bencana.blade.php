@extends('user.layout')

@section('content')
    <div class="container">
        <h2 class="page-title">Daftar Bencana yang Membutuhkan Bantuan</h2>

        <p class="lead mb-4">Pilih bencana yang ingin Anda bantu dengan donasi barang</p>

        <div class="row">
            @forelse($bencana as $item)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if($item->gambar_bencana)
                            <img src="{{ asset('assets/img/' . $item->gambar_bencana) }}" class="card-img-top"
                                alt="{{ $item->bencana }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center"
                                style="height: 200px;">
                                <i class="bi bi-image" style="font-size: 4rem; color: #999;"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-danger">
                                <i class="bi bi-exclamation-triangle-fill"></i> {{ $item->bencana }}
                            </h5>
                            <p class="text-muted mb-2">
                                <i class="bi bi-geo-alt"></i> {{ $item->lokasi }}
                            </p>
                            <p class="card-text flex-grow-1">{{ Str::limit($item->deskripsi, 120) }}</p>

                            <div class="mt-auto">
                                <a href="{{ route('donasi.form', $item->id_bencana) }}" class="btn btn-primary w-100">
                                    <i class="bi bi-hand-thumbs-up"></i> Donasi Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 5rem; color: #ccc;"></i>
                    <h4 class="mt-3 text-muted">Belum Ada Data Bencana</h4>
                    <p class="text-muted">Saat ini belum ada bencana yang membutuhkan bantuan</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection