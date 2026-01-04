@extends('user.layout')

@section('content')
    <div class="container">
        <h2 class="page-title">Riwayat Donasi Saya</h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter Tabs -->
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <a class="nav-link {{ request('status', 'all') == 'all' ? 'active' : '' }}"
                    href="{{ route('donasi.history') }}">
                    Semua ({{ \App\Models\Donasi::where('id_user', Auth::user()->id_user)->count() }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'pending' ? 'active' : '' }}"
                    href="{{ route('donasi.history', ['status' => 'pending']) }}">
                    Pending
                    ({{ \App\Models\Donasi::where('id_user', Auth::user()->id_user)->where('status', 'pending')->count() }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'diterima' ? 'active' : '' }}"
                    href="{{ route('donasi.history', ['status' => 'diterima']) }}">
                    Diterima
                    ({{ \App\Models\Donasi::where('id_user', Auth::user()->id_user)->where('status', 'diterima')->count() }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'ditolak' ? 'active' : '' }}"
                    href="{{ route('donasi.history', ['status' => 'ditolak']) }}">
                    Ditolak
                    ({{ \App\Models\Donasi::where('id_user', Auth::user()->id_user)->where('status', 'ditolak')->count() }})
                </a>
            </li>
        </ul>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Barang</th>
                                <th width="12%">Kategori</th>
                                <th width="15%">Kondisi</th>
                                <th width="25%">Bencana</th>
                                <th width="10%">Status</th>
                                <th width="13%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $status = request('status', 'all');
                                $query = \App\Models\Donasi::where('id_user', Auth::user()->id_user);

                                if ($status !== 'all') {
                                    $query->where('status', $status);
                                }

                                $donasi = $query->orderBy('id_donasi', 'desc')->get();
                            @endphp

                            @forelse($donasi as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nama_barang }}</td>
                                    <td><span class="badge bg-secondary">{{ $item->kategori_barang }}</span></td>
                                    <td><span class="badge bg-info">{{ $item->kondisi_barang }}</span></td>
                                    <td>
                                        @if($item->bencana)
                                            <strong>{{ $item->bencana->bencana }}</strong><br>
                                            <small class="text-muted">
                                                <i class="bi bi-geo-alt"></i> {{ $item->bencana->lokasi }}
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($item->status == 'diterima')
                                            <span class="badge bg-success">Diterima</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('user.donasi.detail', $item->id_donasi) }}"
                                            class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                        <p class="mt-2 text-muted">
                                            @if($status !== 'all')
                                                Belum ada donasi dengan status {{ $status }}
                                            @else
                                                Belum ada riwayat donasi. Mulai berdonasi sekarang!
                                            @endif
                                        </p>
                                        <a href="{{ route('bencana') }}" class="btn btn-primary">
                                            <i class="bi bi-plus-circle"></i> Donasi Sekarang
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection