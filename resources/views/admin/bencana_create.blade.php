@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Tambah Bencana Baru</h2>
            <a href="{{ route('admin.bencana') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.bencana.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Bencana <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('bencana') is-invalid @enderror" name="bencana"
                            value="{{ old('bencana') }}" placeholder="Contoh: Banjir, Gempa, Erupsi" required>
                        @error('bencana')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('lokasi') is-invalid @enderror" name="lokasi"
                            value="{{ old('lokasi') }}" placeholder="Contoh: Jakarta, Surabaya, Bandung" required>
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" name="deskripsi" rows="5"
                            placeholder="Jelaskan detail bencana..." required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Gambar Bencana (Nama File)</label>
                        <input type="text" class="form-control @error('gambar_bencana') is-invalid @enderror"
                            name="gambar_bencana" value="{{ old('gambar_bencana') }}" placeholder="Contoh: banjir.jpg">
                        <small class="text-muted">File harus sudah ada di folder assets/img/</small>
                        @error('gambar_bencana')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Bencana
                        </button>
                        <a href="{{ route('admin.bencana') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection