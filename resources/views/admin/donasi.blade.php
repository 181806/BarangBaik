@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <h2 class="mb-4">Kelola Donasi</h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter Tabs -->
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <a class="nav-link {{ $status == 'all' ? 'active' : '' }}" href="{{ route('admin.donasi') }}">
                    Semua ({{ \App\Models\Donasi::count() }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status == 'pending' ? 'active' : '' }}"
                    href="{{ route('admin.donasi', ['status' => 'pending']) }}">
                    Pending ({{ \App\Models\Donasi::where('status', 'pending')->count() }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status == 'diterima' ? 'active' : '' }}"
                    href="{{ route('admin.donasi', ['status' => 'diterima']) }}">
                    Diterima ({{ \App\Models\Donasi::where('status', 'diterima')->count() }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status == 'ditolak' ? 'active' : '' }}"
                    href="{{ route('admin.donasi', ['status' => 'ditolak']) }}">
                    Ditolak ({{ \App\Models\Donasi::where('status', 'ditolak')->count() }})
                </a>
            </li>
        </ul>

        <!-- Donations Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Donatur</th>
                                <th width="12%">Kontak</th>
                                <th width="15%">Barang</th>
                                <th width="10%">Kategori</th>
                                <th width="15%">Bencana</th>
                                <th width="10%">Status</th>
                                <th width="18%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($donasi as $item)
                                <tr>
                                    <td>{{ ($donasi->currentPage() - 1) * $donasi->perPage() + $loop->iteration }}</td>
                                    <td>{{ $item->nama_donatur }}</td>
                                    <td>{{ $item->kontak }}</td>
                                    <td>{{ $item->nama_barang }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $item->kategori_barang }}</span>
                                    </td>
                                    <td>
                                        @if($item->bencana)
                                            {{ $item->bencana->bencana }} - {{ $item->bencana->lokasi }}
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
                                        <a href="{{ route('admin.donasi.detail', $item->id_donasi) }}"
                                            class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>

                                        @if($item->status == 'pending')
                                            <form action="{{ route('admin.donasi.approve', $item->id_donasi) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="bi bi-check-circle"></i> Terima
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.donasi.reject', $item->id_donasi) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin menolak donasi ini?')">
                                                    <i class="bi bi-x-circle"></i> Tolak
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                        <p class="mt-2 text-muted">Belum ada donasi</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $donasi->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection