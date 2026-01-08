<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tugas Pemograman Berbasis Web</title>
    <link rel="icon" href="assets/img/logo.png" />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />

    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    />

    <link rel="stylesheet" href="/style.css" />

    <style>
      section {
        padding-top: 5rem;
      }

    </style>
  </head>

  <body>
    <!-- Navbar -->
    <nav
      id="navbar"
      class="navbar navbar-expand-lg shadow fixed-top"
      style="background-color: #ffa4a4"
    >
      <div id="text_navbar" class="container">
        <a class="navbar-brand" href="#">Pemograman Basis Web</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
          aria-controls="navbarNav"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#Home"
                >Home</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#Article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#Berita">Berita & Tutors</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#Gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#Schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#AboutMe">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#Kontak">Kontak</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
            <button
              type="button"
              class="btn btn-dark theme"
              id="dark"
              title="dark"
            >
              <i class="bi bi-moon-stars-fill"></i>
            </button>
            <button
              type="button"
              class="btn btn-danger theme"
              id="light"
              title="light"
            >
              <i class="bi bi-brightness-high"></i>
            </button>
          </ul>
        </div>
      </div>
    </nav>
    <!-- Akhir Navbar -->

    <!-- Header -->
    <section
      id="Home"
      class="text-center p5 text-sm-start pt-5"
      style="background-color: #ddc3c3"
    >
      <div class="container">
        <div
          class="d-md-flex flex-md-row-reverse align-items-center justify-content-md-between"
        >
          <img
            src="assets/img/WhatsApp_Image_2025-10-08_at_21.23.35_ad2c4d5e-removebg-preview.png"
            alt="profile"
            width="300"
            class="pb-5"
          />

          <div class="text-center pb-5">
            <h3 class="fw-semibold display-5">
              Hello, My name is
              <h2 class="fw-bold display-6">Nathaniel Shalom</h2>
            </h3>
            <h4>NIM : A11.2024.15601</h4>
            <h4>Jurusan : Teknik Informatika</h4>
            <h4>Fakultas : Ilmu Komputer</h4>
            <h4>Universitas : Dian Nuswantoro</h4>
            <h6>
              <span id="tanggal"></span>
              <span id="jam"></span>
            </h6>
          </div>
        </div>
      </div>
    </section>
    <!-- Akhir Header -->

    <!-- Article -->
    <section id="Article">
      <div class="container">
        <div class="row text-center mb-3">
          <div class="col">
            <h2>Artikel Sederhana</h2>
          </div>
        </div>
        <div class="row justify-content-center mb-3">
          <div class="col-md text-center">
            <h4 class="text-center">Pengertian Otomotif</h4>
            <p>
              Dunia otomotif terus berkembang pesat seiring kemajuan teknologi,
              dan sepeda motor menjadi salah satu sektor yang mengalami
              perubahan paling signifikan. Dari mesin pembakaran konvensional
              hingga motor listrik modern, evolusi ini tidak hanya menghadirkan
              performa yang lebih efisien tetapi juga mencerminkan kesadaran
              global terhadap lingkungan dan efisiensi energi.
            </p>
          </div>
          <div class="col-md text-center">
            <h4 class="text-center">Pengertian Engine</h4>
            <p>
              engine adalah perangkat yang mengambil sumber daya tertentu,
              seperti bahan bakar atau listrik, dan mengubahnya menjadi gerakan
              yang dapat digunakan untuk melakukan pekerjaan. Hal tersebut
              merupakan jantung dari banyak sistem yang memberikan energi untuk
              berbagai tujuan, dari menggerakkan kendaraan hingga menggerakkan
              alat-alat dalam industri besar.
            </p>
          </div>
        </div>
      </div>
      <br />
    </section>
    <!-- Akhir Article -->

    <!-- Berita n Tutor -->
    <section id="Berita" style="background-color: #ddc3c3">
      <div class="container">
        <div class="row text-center mb-3">
          <div class="col">
            <h2>Berita</h2>
          </div>
        </div>
        <div class="row">
          <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()) {

        ?>
          <div class="col-md-4 text-center pb-3">
            <div class="card h-100" style="height: 32rem;">
              <img
                src="assets/img/<?= $row["gambar"]?>"
                class="card-img-top"
                alt="Berita1"
                height="250"
                width="auto"
              />
              <div class="card-body d-flex flex-column">
                <h5>
                  <strong class="card-title">
                    <?=$row["judul"]?>
                  </strong>
                </h5>
                <p class="card-text">
                  <?=$row["isi"]?>
                </p>
                  <a
                  href=<?=$row["link"]?>
                  class="btn btn-primary mt-auto"
                  >Lihat lebih lengkap</a
                >
              </div>
              <div class="card-footer">
                <small class="text-body-secondary">Last Update - <?=$row["tanggal"]?></small>
              </div>
            </div>
          </div>
        <?php
        }
        ?>

      <div class="container">
        <div class="row text-center mb-3 mt-3">
          <div class="col">
            <h2>Tutorials</h2>
          </div>
        </div>
        <div class="row">
          <?php
        $sql = "SELECT * FROM tutorial ORDER BY id DESC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()){

        ?>
          <div class="col-md-4 text-center pb-3">
            <div class="card" style="height: 32rem;">
              <img
                src="assets/img/<?= $row["gambar"]?>"
                class="card-img-top"
                alt="Tutor1"
                width="auto"
                height="255"
              />
              <div class="card-body d-flex flex-column">
                <h5><strong class="card-title"><?=$row["judul"]?></strong></h5>
                <p class="card-text">
                  <?=$row["isi"]?>
                </p>
                <a
                  href=<?=$row["link"]?>
                  class="btn btn-primary mt-auto"
                  >Lihat lebih lengkap</a
                >
              </div>
            </div>
          </div>
          <?php
        }
        ?>
        </div>
      </div>
      <br />
      <br />
    </section>
    <!-- Akhir Berita n Tutor -->

    <!-- Galery -->
    <section id="Gallery">
      <div class="container">
        <div class="row text-center mb-3">
          <div class="col">
            <h2>Gallery</h2>
          </div>
        </div>
      </div>
      <div class="container">
        <div class="row">
          <div class="col-md">
            <div id="carouselExampleIndicators" class="carousel slide">
              <div class="carousel-indicators">
                <button
                  type="button"
                  data-bs-target="#carouselExampleIndicators"
                  data-bs-slide-to="0"
                  class="active"
                  aria-current="true"
                  aria-label="Slide 1"
                ></button>
                <button
                  type="button"
                  data-bs-target="#carouselExampleIndicators"
                  data-bs-slide-to="1"
                  aria-label="Slide 2"
                ></button>
                <button
                  type="button"
                  data-bs-target="#carouselExampleIndicators"
                  data-bs-slide-to="2"
                  aria-label="Slide 3"
                ></button>
                <button
                  type="button"
                  data-bs-target="#carouselExampleIndicators"
                  data-bs-slide-to="3"
                  aria-label="Slide 4"
                ></button>
                <button
                  type="button"
                  data-bs-target="#carouselExampleIndicators"
                  data-bs-slide-to="4"
                  aria-label="Slide 5"
                ></button>
                <button
                  type="button"
                  data-bs-target="#carouselExampleIndicators"
                  data-bs-slide-to="5"
                  aria-label="Slide 6"
                ></button>
                <button
                  type="button"
                  data-bs-target="#carouselExampleIndicators"
                  data-bs-slide-to="6"
                  aria-label="Slide 7"
                ></button>
                <button
                  type="button"
                  data-bs-target="#carouselExampleIndicators"
                  data-bs-slide-to="7"
                  aria-label="Slide 8"
                ></button>
                <button
                  type="button"
                  data-bs-target="#carouselExampleIndicators"
                  data-bs-slide-to="8"
                  aria-label="Slide 9"
                ></button>
              </div>
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <img
                    src="assets/img/Hyper.jpg"
                    class="d-block w-100"
                    alt="Hyperliquid"
                  />
                </div>
                <div class="carousel-item">
                  <img
                    src="assets/img/Solana.jpg"
                    class="d-block w-100"
                    alt="Solana"
                  />
                </div>
                <div class="carousel-item">
                  <img
                    src="assets/img/aster.jpg"
                    class="d-block w-100"
                    alt="Aster"
                  />
                </div>
                <div class="carousel-item">
                  <img
                    src="assets/img/porsche.jpg"
                    class="d-block w-100"
                    alt="Aster"
                  />
                </div>
                <div class="carousel-item">
                  <img
                    src="assets/img/porsche2"
                    class="d-block w-100"
                    alt="Aster"
                  />
                </div>
                <div class="carousel-item">
                  <img
                    src="assets/img/porsche3"
                    class="d-block w-100"
                    alt="Aster"
                  />
                </div>
                <div class="carousel-item">
                  <img
                    src="assets/img/zx.jpeg"
                    class="d-block w-100"
                    alt="Aster"
                  />
                </div>
                <div class="carousel-item">
                  <img
                    src="assets/img/r6.jpg"
                    class="d-block w-100"
                    alt="Aster"
                  />
                </div>
                <div class="carousel-item">
                  <img
                    src="assets/img/r1m.jpg"
                    class="d-block w-100"
                    alt="Aster"
                  />
                </div>
              </div>
              <button
                class="carousel-control-prev"
                type="button"
                data-bs-target="#carouselExampleIndicators"
                data-bs-slide="prev"
              >
                <span
                  class="carousel-control-prev-icon"
                  aria-hidden="true"
                ></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button
                class="carousel-control-next"
                type="button"
                data-bs-target="#carouselExampleIndicators"
                data-bs-slide="next"
              >
                <span
                  class="carousel-control-next-icon"
                  aria-hidden="true"
                ></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>
          </div>
        </div>
      </div>
      <br />
    </section>
    <!-- Akhir Galery -->

    <!-- schedule -->
    <section id="Schedule" style="background-color: #ddc3c3">
      <div class="container">
        <div class="row text-center mb-3">
          <div class="col">
            <h2>Schedule</h2>
          </div>
        </div>
        <div class="row text-center justify-content-center">
          <div class="col-md-3 text-center pb-3">
            <div
              class="card border rounded shadow-sm mx-auto"
              style="width: 18rem"
            >
              <i class="bi bi-book h3 p-3" style="color: #ddc3c3"></i>
              <div class="card-body">
                <h5 class="card-title">Membaca</h5>
                <p class="card-text">
                  Menambah wawasan setiap pagi sebelum beraktifitas
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 text-center pb-3">
            <div
              class="card border rounded shadow-sm mx-auto"
              style="width: 18rem"
            >
              <i class="bi bi-laptop h3 p-3" style="color: #ddc3c3"></i>
              <div class="card-body">
                <h5 class="card-title">Menulis</h5>
                <p class="card-text">
                  Mencatat setiap pengalaman harian di jurnal pribadi
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 text-center pb-3">
            <div
              class="card border rounded shadow-sm mx-auto"
              style="width: 18rem"
            >
              <i class="bi bi-people h3 p-3" style="color: #ddc3c3"></i>
              <div class="card-body">
                <h5 class="card-title">Diskusi</h5>
                <p class="card-text">
                  Bertukar ide dengan teman dalam kelompok belajar
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 text-center pb-3">
            <div
              class="card border rounded shadow-sm mx-auto"
              style="width: 18rem"
            >
              <i class="bi bi-bicycle h3 p-3" style="color: #ddc3c3"></i>
              <div class="card-body">
                <h5 class="card-title">Olahraga</h5>
                <p class="card-text">
                  Menjaga kesehatan dengan bersepeda sore hari
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-3 text-center pb-3">
            <div
              class="card border rounded shadow-sm mx-auto"
              style="width: 18rem; height: 188px"
            >
              <i class="bi bi-film h3 p-3" style="color: #ddc3c3"></i>
              <div class="card-body">
                <h5 class="card-title">Movie</h5>
                <p class="card-text">Menonton film bagus di bioskop</p>
              </div>
            </div>
          </div>
          <div class="col-md-3 text-center pb-3">
            <div
              class="card border rounded shadow-sm mx-auto"
              style="width: 18rem"
            >
              <i class="bi bi-bag-dash-fill h3 p-3" style="color: #ddc3c3"></i>
              <div class="card-body">
                <h5 class="card-title">Belanja</h5>
                <p class="card-text">
                  Membeli kebutuhan bulanan di supermarket
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <br />
    </section>
    <!-- akhir schedule -->

    <!-- about me -->
    <section id="AboutMe">
      <div class="containter">
        <div class="row text-center mb-3">
          <div class="col">
            <h2>About Me</h2>
          </div>
        </div>
        <div class="row justify-content-center">
          <div class="col-md-8 text-center">
            <div class="accordion" id="accordionExample">
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button
                    class="accordion-button"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapseOne"
                    aria-expanded="true"
                    aria-controls="collapseOne"
                    style="background-color: #ddc3c3"
                  >
                    Universitas Dian Nuswantoro Semarang (2024-Now)
                  </button>
                </h2>
                <div
                  id="collapseOne"
                  class="accordion-collapse collapse show"
                  data-bs-parent="#accordionExample"
                >
                  <div class="accordion-body">
                    <strong>This is the first item’s accordion body.</strong> It
                    is shown by default, until the collapse plugin adds the
                    appropriate classes that we use to style each element. These
                    classes control the overall appearance, as well as the
                    showing and hiding via CSS transitions. You can modify any
                    of this with custom CSS or overriding our default variables.
                    It’s also worth noting that just about any HTML can go
                    within the <code>.accordion-body</code>, though the
                    transition does limit overflow.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button
                    class="accordion-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapseTwo"
                    aria-expanded="false"
                    aria-controls="collapseTwo"
                    style="background-color: #ddc3c3"
                  >
                    SMA Negeri 1 Semarang (2024-2021)
                  </button>
                </h2>
                <div
                  id="collapseTwo"
                  class="accordion-collapse collapse"
                  data-bs-parent="#accordionExample"
                >
                  <div class="accordion-body">
                    <strong>This is the second item’s accordion body.</strong>
                    It is hidden by default, until the collapse plugin adds the
                    appropriate classes that we use to style each element. These
                    classes control the overall appearance, as well as the
                    showing and hiding via CSS transitions. You can modify any
                    of this with custom CSS or overriding our default variables.
                    It’s also worth noting that just about any HTML can go
                    within the <code>.accordion-body</code>, though the
                    transition does limit overflow.
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button
                    class="accordion-button collapsed"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapseThree"
                    aria-expanded="false"
                    aria-controls="collapseThree"
                    style="background-color: #ddc3c3"
                  >
                    SMP Negeri 2 Semarang (2021-2018)
                  </button>
                </h2>
                <div
                  id="collapseThree"
                  class="accordion-collapse collapse"
                  data-bs-parent="#accordionExample"
                >
                  <div class="accordion-body">
                    <strong>This is the third item’s accordion body.</strong> It
                    is hidden by default, until the collapse plugin adds the
                    appropriate classes that we use to style each element. These
                    classes control the overall appearance, as well as the
                    showing and hiding via CSS transitions. You can modify any
                    of this with custom CSS or overriding our default variables.
                    It’s also worth noting that just about any HTML can go
                    within the <code>.accordion-body</code>, though the
                    transition does limit overflow.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <br />
      <br />
    </section>
    <!-- akhir about me -->

    <!-- Kontak -->
    <section id="Kontak" style="background-color: #ddc3c3">
      <div class="container">
        <div class="row text-center mb-3">
          <div class="col">
            <h2>Contact Me</h2>
          </div>
        </div>
        <div class="row justify-content-center">
          <div class="col-md-6">
            <form>
              <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input
                  type="text"
                  class="form-control"
                  id="name"
                  aria-describedby="name"
                />
                <label for="email" class="form-label">Email</label>
                <input
                  type="email"
                  class="form-control"
                  id="email"
                  aria-describedby="email"
                  placeholder="name@example.com"
                />
              </div>
              <div class="mb-3">
                <label for="pesan" class="form-label">Pesan Anda</label>
                <textarea class="form-control" id="pesan" rows="3"></textarea>
              </div>
              <button type="submit" class="btn btn-primary">Submit</button>
            </form>
          </div>
        </div>
      </div>
      <br />
    </section>
    <!-- Akhir Kontak -->

    <!-- footer -->
    <footer id="footer" class="text-center" style="background-color: #ddc3c3">
      <div>
        <a
          href="https://www.instagram.com/nathaniel.shalom?utm_source=qr&igsh=bHdqNnRmNGR3cDl1"
          ><i class="bi bi-instagram h3 p-3 text-dark"></i
        ></a>
        <a href="https://x.com/Gabbiez19?t=uOjOdm215rakjMAExR4wtw&s=08"
          ><i class="bi bi-twitter-x h3 p-3 text-dark"></i
        ></a>
        <a href="https://wa.me/+6285156326643"
          ><i class="bi bi-whatsapp h3 p-3 text-dark"></i
        ></a>
      </div>
      <div>Gabbiez &copy; 2025</div>
    </footer>
    <!-- Akhir footer -->

    <!-- Tombol back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>
    <!-- Akhir Tombol back to Top -->

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      function tampilWaktu() {
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = [
          '1',
          '2',
          '3',
          '4',
          '5',
          '6',
          '7',
          '8',
          '9',
          '10',
          '11',
          '12',
        ];

        const tanggal_full = tanggal + '/' + arrBulan[bulan] + '/' + tahun;
        const jam_full = jam + ':' + menit + ':' + detik;

        document.getElementById('tanggal').innerHTML = tanggal_full;
        document.getElementById('jam').innerHTML = jam_full;
      }

      setInterval(tampilWaktu, 1000);
    </script>
    <script type="text/javascript">
      const backToTop = document.getElementById('backToTop');

      window.addEventListener('scroll', function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove('d-none');
          backToTop.classList.add('d-block');
        } else {
          backToTop.classList.remove('d-block');
          backToTop.classList.add('d-none');
        }
      });

      backToTop.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script type="text/javascript">
      document.getElementById('dark').onclick = function () {
        document.body.style.backgroundColor = 'black';

        document.getElementById('navbar').removeAttribute('style');
        document.getElementById('navbar').classList.add('bg-dark');
        document.getElementById('navbar').classList.add('navbar-dark');

        document.getElementById('Home').removeAttribute('style');
        document.getElementById('Home').classList.add('bg-secondary');
        document.getElementById('Home').classList.remove('text-black');
        document.getElementById('Home').classList.add('text-white');

        document.getElementById('Berita').removeAttribute('style');
        document.getElementById('Berita').classList.add('bg-secondary');
        document.getElementById('Berita').classList.remove('text-black');
        document.getElementById('Berita').classList.add('text-white');

        document.getElementById('Schedule').removeAttribute('style');
        document.getElementById('Schedule').classList.add('bg-secondary');
        document.getElementById('Schedule').classList.remove('text-black');
        document.getElementById('Schedule').classList.add('text-white');

        document.getElementById('Kontak').removeAttribute('style');
        document.getElementById('Kontak').classList.add('bg-secondary');
        document.getElementById('Kontak').classList.remove('text-black');
        document.getElementById('Kontak').classList.add('text-white');

        document.getElementById('footer').removeAttribute('style');
        document.getElementById('footer').classList.add('bg-secondary');
        document.getElementById('footer').classList.remove('text-black');
        document.getElementById('footer').classList.add('text-white');

        document.getElementById('Article').classList.remove('text-black');
        document.getElementById('Article').classList.add('text-white');

        document.getElementById('Gallery').classList.remove('text-black');
        document.getElementById('Gallery').classList.add('text-white');

        document.getElementById('AboutMe').classList.remove('text-black');
        document.getElementById('AboutMe').classList.add('text-white');

        const collection = document.getElementsByClassName('card');
        for (let i = 0; i < collection.length; i++) {
          collection[i].classList.add('bg-secondary');
          collection[i].classList.add('text-white');
        }
      };

      document.getElementById('light').onclick = function () {
        document.body.style.backgroundColor = 'white';

        document.getElementById('navbar').classList.remove('bg-dark');
        document.getElementById('navbar').classList.remove('navbar-dark');
        document.getElementById('navbar').style.backgroundColor = '#ffa4a4';

        document.getElementById('Home').classList.remove('bg-secondary');
        document.getElementById('Home').classList.remove('text-white');
        document.getElementById('Home').style.backgroundColor = '#ddc3c3';

        document.getElementById('Berita').classList.remove('bg-secondary');
        document.getElementById('Berita').classList.remove('text-white');
        document.getElementById('Berita').style.backgroundColor = '#ddc3c3';

        document.getElementById('Schedule').classList.remove('bg-secondary');
        document.getElementById('Schedule').classList.remove('text-white');
        document.getElementById('Schedule').style.backgroundColor = '#ddc3c3';

        document.getElementById('Kontak').classList.remove('bg-secondary');
        document.getElementById('Kontak').classList.remove('text-white');
        document.getElementById('Kontak').style.backgroundColor = '#ddc3c3';

        document.getElementById('footer').classList.remove('bg-secondary');
        document.getElementById('footer').classList.remove('text-white');
        document.getElementById('footer').style.backgroundColor = '#ddc3c3';

        document.getElementById('Article').classList.remove('text-white');

        document.getElementById('Gallery').classList.remove('text-white');

        document.getElementById('AboutMe').classList.remove('text-white');

        const collection = document.getElementsByClassName('card');
        for (let i = 0; i < collection.length; i++) {
          collection[i].classList.remove('bg-secondary');
          collection[i].classList.remove('text-white');
          collection[i].classList.add('text-black');
        }
      };
    </script>
  </body>
</html>
