@extends('tugasBesar.main')

@section('content')
    <section class="py-5 bg-light min-vh-100 d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <h3 class="fw-bold text-success">Daftar Akun Baru</h3>
                                <p class="text-muted">Bergabunglah dengan BarangBaik sekarang.</p>
                            </div>

                            <form method="POST" action="{{ route('register.process') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                        placeholder="Contoh: Budi Santoso" value="{{ old('nama') }}" required>
                                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="nama@email.com" value="{{ old('email') }}" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Kontak (HP/WA)</label>
                                    <input type="text" name="kontak"
                                        class="form-control @error('kontak') is-invalid @enderror"
                                        placeholder="0812XXXXXXXX" value="{{ old('kontak') }}" required>
                                    @error('kontak') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Alamat</label>
                                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror"
                                        rows="2" placeholder="Alamat lengkap Anda" required>{{ old('alamat') }}</textarea>
                                    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Password</label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Minimal 3 karakter" required>
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow-sm">
                                    Daftar Sekarang
                                </button>

                                <div class="text-center mt-4">
                                    <p class="text-muted small">Sudah punya akun? <a href="{{ route('login') }}"
                                            class="text-success fw-bold text-decoration-none">Masuk</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection