@extends('user.layout')

@section('content')
    <div class="container">
        <h2 class="page-title">Form Donasi Barang</h2>

        <!-- Progress Steps -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-center flex-fill">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-1-circle-fill"></i>
                        </div>
                        <div class="mt-2 small fw-bold text-primary">Pilih Bencana</div>
                    </div>
                    <div class="flex-fill" style="height: 2px; background: #416545;"></div>
                    <div class="text-center flex-fill">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-2-circle-fill"></i>
                        </div>
                        <div class="mt-2 small fw-bold text-primary">Isi Data Barang</div>
                    </div>
                    <div class="flex-fill" style="height: 2px; background: #ddd;"></div>
                    <div class="text-center flex-fill">
                        <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-3-circle"></i>
                        </div>
                        <div class="mt-2 small text-muted">Selesai</div>
                    </div>
                </div>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header" style="background-color: #416545; color: white;">
                        <h5 class="mb-0"><i class="bi bi-box"></i> Informasi Barang Donasi</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('donasi.barang', $bencana->id_bencana) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_barang') is-invalid @enderror"
                                    name="nama_barang" value="{{ old('nama_barang') }}"
                                    placeholder="Contoh: Pakaian, Makanan, Obat-obatan" required>
                                @error('nama_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Kategori Barang <span class="text-danger">*</span></label>
                                <select class="form-select @error('kategori_barang') is-invalid @enderror"
                                    name="kategori_barang" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Pakaian" {{ old('kategori_barang') == 'Pakaian' ? 'selected' : '' }}>
                                        Pakaian</option>
                                    <option value="Makanan" {{ old('kategori_barang') == 'Makanan' ? 'selected' : '' }}>
                                        Makanan</option>
                                    <option value="Obat-obatan" {{ old('kategori_barang') == 'Obat-obatan' ? 'selected' : '' }}>Obat-obatan</option>
                                    <option value="Alat Kesehatan" {{ old('kategori_barang') == 'Alat Kesehatan' ? 'selected' : '' }}>Alat Kesehatan</option>
                                    <option value="Perlengkapan Bayi" {{ old('kategori_barang') == 'Perlengkapan Bayi' ? 'selected' : '' }}>Perlengkapan Bayi</option>
                                    <option value="Lainnya" {{ old('kategori_barang') == 'Lainnya' ? 'selected' : '' }}>
                                        Lainnya</option>
                                </select>
                                @error('kategori_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Kondisi Barang <span class="text-danger">*</span></label>
                                <select class="form-select @error('kondisi_barang') is-invalid @enderror"
                                    name="kondisi_barang" required>
                                    <option value="">-- Pilih Kondisi --</option>
                                    <option value="Baru" {{ old('kondisi_barang') == 'Baru' ? 'selected' : '' }}>Baru</option>
                                    <option value="Bekas Baik" {{ old('kondisi_barang') == 'Bekas Baik' ? 'selected' : '' }}>
                                        Bekas - Kondisi Baik</option>
                                    <option value="Bekas Layak Pakai" {{ old('kondisi_barang') == 'Bekas Layak Pakai' ? 'selected' : '' }}>Bekas - Layak Pakai</option>
                                </select>
                                @error('kondisi_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi Barang</label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" name="deskripsi"
                                    rows="4"
                                    placeholder="Jelaskan detail barang yang akan didonasikan...">{{ old('deskripsi') }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Foto Barang (Opsional)</label>
                                <input type="file" class="form-control @error('foto_barang') is-invalid @enderror"
                                    name="foto_barang" accept="image/*">
                                <small class="text-muted">Format: JPG, PNG, Max 2MB</small>
                                @error('foto_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('bencana') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Kirim Donasi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar Info -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header" style="background-color: #416545; color: white;">
                        <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Info Bencana</h5>
                    </div>
                    <div class="card-body">
                        <h5 class="text-danger">{{ $bencana->bencana }}</h5>
                        <p class="mb-2">
                            <i class="bi bi-geo-alt"></i> <strong>{{ $bencana->lokasi }}</strong>
                        </p>
                        <p class="text-muted small">{{ $bencana->deskripsi }}</p>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-info-circle"></i> Panduan Donasi</h6>
                        <ul class="small text-muted mb-0">
                            <li>Pastikan barang dalam kondisi layak pakai</li>
                            <li>Isi data dengan lengkap dan jujur</li>
                            <li>Donasi akan diverifikasi oleh admin</li>
                            <li>Status donasi dapat dilihat di "Donasi Saya"</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection