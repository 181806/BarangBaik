@extends('tugasBesar.main')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="card-title text-center mb-4" style="color: #416545;">Hubungi Kami</h2>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h5>Alamat</h5>
                                <p>Jl. Contoh No. 123, Jakarta Selatan, DKI Jakarta 12345</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h5>Email</h5>
                                <p>info@barangbaik.com</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h5>Telepon</h5>
                                <p>+62 21 1234 5678</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h5>WhatsApp</h5>
                                <p>+62 812 3456 7890</p>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mt-4 mb-3">Kirim Pesan</h5>
                        <form>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="pesan" class="form-label">Pesan</label>
                                <textarea class="form-control" id="pesan" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection