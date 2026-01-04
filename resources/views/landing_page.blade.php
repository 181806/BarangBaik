@extends('tugasBesar.main')

@section('content')
    <!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Barang Baik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
<!-- style="background-color: #416545;" -->
    <!-- LANDING PAGE START -->
     <section class="py-5" style="min-height: 90vh;">
    <div class="container p-5" style="border-radius:2%; background-color: #416545; opacity: 90%;">
        <h1 class="m-2 fw-bold text-center" style="color: #ffff;">Selamat Datang di Barang Baik</h1>

        <div class="d-flex align-items-center justify-content-between gap-5">
            <div>
                <img src="{{ asset('assets/img/logo-putih.png') }}"
                     alt="Donasi Barang"
                     style="width: 350px; max-width:100%;">
            </div>
             <div style="max-width: 520px; color: #ffff;">
                <h3>Kebaikan Kecil Membawa Manfaat Besar</h3>
                <h3>Wujudkan Harapan Baru, Sayangi Bumi</h3>
                <div class="d-flex gap-4 align-items-center justify-content-center">
                    <a href="/bencana" class="btn btn-outline-light btn-lg">
                        Mulai Donasi
                    </a>
                </div>
            </div>

        </div>
    </div>
   
     <!-- landing page 1-->
       <!-- <section
    class="d-flex flex-column align-items-center justify-content-center gap-5 ">

  <div
    style="width: 1200px;overflow: hidden; border-radius: 2%; 
    box-shadow: 2px 5px #416545; transition: box-shadow 0.5s ease, border-color 0.5s ease;">
    <img src="{{ asset('assets/img/landing-page.png') }}"style="width:100%; height:100%; object-fit:cover;"alt="">

     <div class="card-img-overlay d-flex flex-column justify-content-end text-center">
         <p class=" fw-bold mb-2" style="color: #416545;">Wujudkan Harapan Baru, Sayangi Bumi</p>
         <div><button class="btn btn-outline-success"href="/donasi" role="button">Donasi disni</button></div>
  </div>
  </div>
</section> -->

<!-- TENTANG KAMI START -->

<section class="py-5" style="min-height: 90vh;">
    <div class="container">
       <h1 class="m-3 display-4 fw-bold text-center" style="color: #416545;">Tentang Kami</h1>
   
        <div class="d-flex align-items-center justify-content-between gap-5">
            <div style="max-width: 520px; color: #416545;">
                 <h5 style="font-family: 'sans-serif';">Barang Baik adalah platform berbagi untuk menyalurkan barang layak pakai kepada mereka yang membutuhkan. 
                  Kami menghubungkan kepedulian sosial dengan kepedulian lingkungan, agar kebaikan tidak berhenti di tempat sampah, 
                  tetapi sampai ke tangan yang tepat.</h5>
                <div class="d-flex gap-3">
                    <a href="/bencana" class="btn btn-success btn-lg">
                        Mulai Donasi
                    </a>
                    <a href="#cara-kerja" class="btn btn-outline-success btn-lg">
                        Cara Kerja
                    </a>
                </div>
            </div>

            <div>
                     <div id="carouselExampleIndicators" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{ asset('assets/img/1.jpg') }}" style="width: 480px; max-width:100%;">
    </div>
    <div class="carousel-item">
      <img src="{{ asset('assets/img/2.jpg') }}" style="width: 480px; max-width:100%;">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
            </div>

        </div>
    </div>
</section>
<!-- TENTANG KAMI END -->

<!-- Keunggulan Strast -->
<section class="py-5" style="background-color: #416545;">
    <div class="container">
        <div class="text-center mb-5" style="color: #ffff;">
            <h2 class="fw-bold">Mengapa BarangBaik?</h2>
            <p style="color: #416545;">
                Kami memastikan setiap donasi benar-benar sampai dan bermanfaat.
            </p>
        </div>

        <div class="d-flex justify-content-between gap-4 text-center" style="color: #416545;">
            <div class="p-4 border rounded bg-white flex-fill">
                <h5 class="fw-bold">Tepat Sasaran</h5>
                <p class="text-muted small">
                    Barang disesuaikan dengan kebutuhan korban bencana.
                </p>
            </div>

            <div class="p-4 border rounded bg-white flex-fill">
                <h5 class="fw-bold">Transparan</h5>
                <p class="text-muted small">
                    Setiap donasi dicatat dan dipantau oleh admin.
                </p>
            </div>

            <div class="p-4 border rounded bg-white flex-fill">
                <h5 class="fw-bold">Ramah Lingkungan</h5>
                <p class="text-muted small">
                    Mengurangi limbah dengan memanfaatkan barang layak pakai.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- Keunggulan End -->


<!-- Cara DONASI -->
<section id="cara-kerja" class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Cara Donasi di BarangBaik</h2>
            <p class="text-muted">
                Proses mudah, cepat, dan aman.
            </p>
        </div>

        <div class="d-flex justify-content-between gap-4">

            <div class="text-center flex-fill">
                <div class="fw-bold fs-1" style="color: #416545;">1</div>
                <h5>Pilih Bencana</h5>
                <p class="text-muted small">
                    Tentukan lokasi bencana yang ingin kamu bantu.
                </p>
            </div>

            <div class="text-center flex-fill">
                <div class="fw-bold fs-1" style="color: #416545;">2</div>
                <h5>Isi Data Donasi</h5>
                <p class="text-muted small">
                    Masukkan informasi barang dan data donatur.
                </p>
            </div>

            <div class="text-center flex-fill">
                <div class="fw-bold fs-1 " style="color: #416545;">3</div>
                <h5>Barang Disalurkan</h5>
                <p class="text-muted small">
                    Admin memverifikasi dan menyalurkan barang.
                </p>
            </div>

        </div>
    </div>
</section>
<!-- Cara DONASI END -->


<section class="py-5 text-white text-center" style="border-radius:2%; background-color: #416545;">
    <div class="container">
        <div class="align-items-center justify-content-center">
            <div>
                <h3 class="fw-bold">
                    Satu Barang, Banyak Harapan
                </h3>
                <p class="mb-0">
                    Barang yang tidak terpakai bisa menjadi penyelamat bagi orang lain.
                </p>
            </div>

        </div>
    </div>
</section>




    <!-- CONTENT END -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
@endsection