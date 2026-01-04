@extends('admin.layout')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-3">Tambah Data Produk</h2>
                <a href="/admin/produk_admin" class="btn btn-secondary mb-3">Kembali</a>

                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('produk_store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Produk</label>
                                <input type="text" class="form-control" name="nama_produk" placeholder="Nama Produk"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Gambar Produk</label>
                                <input type="file" class="form-control" name="gambar_produk">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Jumlah Produk</label>
                                <input type="number" class="form-control" name="Jumlah_produk" placeholder="Jumlah"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Deskripsi Produk</label>
                                <textarea class="form-control" name="deskripsi_produk" rows="4"
                                    placeholder="Deskripsi produk"></textarea>
                            </div>

                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary">Simpan Produk</button>
                                <a href="/admin/produk_admin" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection