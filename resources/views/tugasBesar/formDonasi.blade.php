@extends('user.layout')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="card-header bg-success text-white py-3">
                        <h4 class="mb-0 fw-bold text-center"><i class="bi bi-card-checklist me-2"></i>Ringkasan Donasi</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="bg-light rounded p-3 mb-4 border-start border-success border-4">
                            <h6 class="text-success fw-bold mb-3">Detail Barang</h6>
                            <div class="row g-2">
                                <div class="col-4 text-muted small">Nama Barang</div>
                                <div class="col-8 fw-semibold text-dark">{{ session('donasi_barang.nama_barang') }}</div>
                                
                                <div class="col-4 text-muted small">Kategori</div>
                                <div class="col-8 text-dark">{{ session('donasi_barang.kategori_barang') }}</div>
                                
                                <div class="col-4 text-muted small">Kondisi</div>
                                <div class="col-8 text-dark"><span class="badge bg-success-subtle text-success">{{ session('donasi_barang.kondisi_barang') }}</span></div>
                                
                                <div class="col-4 text-muted small">Deskripsi</div>
                                <div class="col-8 text-dark small">{{ session('donasi_barang.deskripsi') ?? '-' }}</div>
                            </div>
                        </div>

                        @guest
                        <div class="alert alert-info border-0 shadow-sm mb-4">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                                <div>
                                    <h6 class="mb-1 fw-bold">Belum Masuk Akun?</h6>
                                    <p class="mb-0 small">Anda bisa masuk terlebih dahulu agar donasi tercatat di riwayat akun Anda, atau mengisi data secara manual.</p>
                                </div>
                            </div>
                        </div>

                        <ul class="nav nav-pills nav-fill bg-light rounded p-1 mb-4" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active rounded-pill px-4" id="pills-manual-tab" data-bs-toggle="pill" data-bs-target="#pills-manual" type="button" role="tab">Donasi Manual</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="{{ route('login') }}" class="nav-link rounded-pill px-4">Login Terlebih Dahulu</a>
                            </li>
                        </ul>

                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-manual" role="tabpanel">
                                <form action="{{ route('donasi.store') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Nama Donatur</label>
                                        <input type="text" name="nama_donatur" class="form-control" placeholder="Masukkan nama Anda" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Kontak (HP/WhatsApp)</label>
                                        <input type="text" name="kontak" class="form-control" placeholder="Contoh: 0812XXXXXXXX" required>
                                    </div>
                                    <button type="submit" class="btn btn-success w-100 py-2 fw-bold rounded-pill shadow-sm">Kirim Donasi Tanpa Login</button>
                                </form>
                            </div>
                        </div>
                        @else
                        <div class="text-center py-3">
                            <div class="mb-4">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=198754&color=fff&size=64" class="rounded-circle shadow-sm mb-2">
                                <h6 class="fw-bold mb-0">Donasi sebagai {{ Auth::user()->nama }}</h6>
                                <p class="text-muted small">Data Anda akan otomatis terhubung dengan donasi ini.</p>
                            </div>
                            <form action="{{ route('donasi.store') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100 py-2 fw-bold rounded-pill shadow-sm">Kirim Donasi Sekarang</button>
                            </form>
                        </div>
                        @endguest
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="{{ url('/') }}" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left me-1"></i>Batal dan Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
