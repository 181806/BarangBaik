@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Kelola Bencana</h2>
            <a href="{{ route('admin.bencana.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Bencana
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Bencana</th>
                                <th width="15%">Lokasi</th>
                                <th width="40%">Deskripsi</th>
                                <th width="10%">Gambar</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bencana as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item->bencana }}</strong></td>
                                    <td>
                                        <i class="bi bi-geo-alt text-danger"></i> {{ $item->lokasi }}
                                    </td>
                                    <td>{{ Str::limit($item->deskripsi, 100) }}</td>
                                    <td>
                                        @if($item->gambar_bencana)
                                            <span class="badge bg-success">Ada</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.bencana.edit', $item->id_bencana) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.bencana.delete', $item->id_bencana) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Yakin hapus bencana ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                        <p class="mt-2 text-muted">Belum ada data bencana</p>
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