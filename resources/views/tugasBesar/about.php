@extends('tugasBesar.main')   

@section('content')
    <!-- SECTION ABOUT START -->

    <h1 class="text-center fw-bold m-3" style="color: #416545;">Tentang Kami</h1>
    <!-- TEXT -->
    <div class="container mb-5">
        <div class="row">
            <div class="col text-center">
                <p style="font-size: 20px;">BarangBaik adalah platform daring yang didedikasikan untuk memfasilitasi donasi barang bekas yang masih layak pakai kepada mereka yang membutuhkan. Kami percaya bahwa setiap barang memiliki potensi untuk memberikan manfaat lebih, dan melalui BarangBaik, kami ingin menyederhanakan proses berbagi kebaikan ini.</p>
                <p style="font-size: 20px;">Misi kami adalah menciptakan komunitas yang peduli dan berkontribusi dalam mengurangi limbah serta membantu sesama. Dengan menyediakan platform yang mudah digunakan, kami berharap dapat menghubungkan para dermawan dengan individu atau organisasi yang membutuhkan bantuan.</p>
                <p style="font-size: 20px;">Kami berkomitmen untuk menjaga transparansi dan kepercayaan dalam setiap transaksi donasi. Setiap barang yang didonasikan akan diperiksa kualitasnya sebelum disalurkan kepada penerima manfaat. Kami juga bekerja sama dengan berbagai lembaga sosial untuk memastikan bahwa bantuan yang diberikan tepat sasaran.</p>
                <p style="font-size: 20px;">Bergabunglah dengan kami di BarangBaik dan jadilah bagian dari gerakan kebaikan ini. Bersama-sama, kita dapat membuat perbedaan positif dalam kehidupan banyak orang melalui tindakan sederhana namun bermakna.</p>
            </div>
        </div>
     <div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="assets/img/1.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h4>BarangBaik</h4>
        <p>Satu Barang, Banyak Harapan.Akses mudah untuk semua orang</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="assets/img/2.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
        <h4>Menyederhanakan Kebaikan.</h4>
        <p>Kebaikan kecil membawa manfaat yang besar</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="assets/img/3.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
      <h4>Menyederhanakan Kebaikan.</h4>
        <p>Kebaikan kecil membawa manfaat yang besar</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>


    <!-- SECTION ABOUT END -->
@endsection
