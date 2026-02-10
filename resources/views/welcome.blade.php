<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Beranda - Catatan Guru</title>
  <meta name="description" content="Aplikasi manajemen tugas digital untuk guru dan siswa.">
  <meta name="keywords" content="manajemen tugas, sekolah, guru, siswa, aplikasi pendidikan">

  <!-- Favicons -->
  <link href="{{ asset('enno/assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('enno/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Raleway:wght@400;700&family=Ubuntu:wght@400;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('enno/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('enno/assets/css/main.css') }}" rel="stylesheet">
</head>

<body class="index-page">

  <!-- ======= Header ======= -->
  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="#" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename">Catatan Guru</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Beranda</a></li>
          <li><a href="#about">Tentang Kami</a></li>
          <li><a href="#contact">Kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      @auth
        <a class="btn-getstarted" href="{{ route('dashboard') }}">Dashboard</a>
      @else
        <a class="btn-getstarted" href="{{ route('login') }}">Login</a>
      @endauth

    </div>
  </header><!-- End Header -->

  <main class="main">

    <!-- ======= Hero Section ======= -->
    <section id="hero" class="hero section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="fade-up">
            <h1>Catatan Guru</h1>
            <p>Aplikasi Catatan guru</p>
            <div class="d-flex">
              @auth
                <a href="{{ route('dashboard') }}" class="btn-get-started">Dashboard</a>
              @else
                <a href="{{ route('login') }}" class="btn-get-started">Get Started</a>
              @endauth
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="100">
            <img src="{{ asset('enno/assets/img/apaaja.png') }}" class="img-fluid animated" alt="Gambar Hero Catatan Guru ">
          </div>
        </div>
      </div>
    </section><!-- End Hero -->

    <!-- ======= Featured Services Section ======= -->
    <section id="featured-services" class="featured-services section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-clipboard-data"></i></div>
              <h4>Manajemen Tugas</h4>
              <p>Mengelola tugas dengan cepat dan efisien.</p>
            </div>
          </div>
          <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-people"></i></div>
              <h4>Kolaborasi Mudah</h4>
              <p>Interaksi antara guru dan siswa lebih baik.</p>
            </div>
          </div>
          <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-cloud-arrow-up"></i></div>
              <h4>Akses Online</h4>
              <p>Tugas dan laporan bisa diakses kapan saja.</p>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Featured Services -->

    <!-- ======= About Section ======= -->
    <section id="about" class="about section">
      <div class="container section-title" data-aos="fade-up">
        <span>Tentang Kami  </span>
        <h2>Tentang Kami</h2>
        <p>
          Website manajemen tugas adalah aplikasi web yang membantu guru, siswa, dan karyawan dalam pemberian,
          pengumpulan, penilaian, dan pelaporan tugas.
        </p>
      </div>
      <div class="container">
        <div class="row gy-4">
          <div class="col-12 content" data-aos="fade-up" data-aos-delay="200">
            <h3>Manfaat Manajemen Tugas Sekolah</h3>
            <ul>
              <li><i class="bi bi-check2-all"></i> Mempermudah guru dalam memberi, mengelola, dan menilai tugas secara cepat dan terorganisir.</li>
              <li><i class="bi bi-check2-all"></i> Mendorong siswa lebih tertib dalam mengerjakan dan mengumpulkan tugas tepat waktu.</li>
              <li><i class="bi bi-check2-all"></i> Semua data tugas, nilai, dan laporan tersimpan rapi dan bisa diakses kapan saja secara online.</li>
            </ul>
            <p>
              Kami percaya bahwa teknologi dapat meningkatkan kualitas pendidikan. Sistem ini dirancang untuk memudahkan pengelolaan tugas digital
              secara efisien, aman, dan mudah digunakan oleh semua pihak sekolah.
            </p>
          </div>
        </div>
      </div>
    </section><!-- End About Section -->

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact section">
      <div class="container section-title" data-aos="fade-up">
        <span>Kontak Kami</span>
        <h2>Kontak</h2>
        <p>Ada pertanyaan? Kirim pesan kepada kami sekarang.</p>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-xl-12">
            <div class="info-wrap">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Alamat</h3>
                  <p>Jl. Lembayung No.4, Sidoharjo, Pulisen, Boyolali, Jawa Tengah 57316</p>
                </div>
              </div>
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3>Telepon</h3>
                  <p>0276-324016</p>
                </div>
              </div>
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-instagram flex-shrink-0"></i>
                <div>
                  <h3>Instagram</h3>
                  <p>@smkmuhammadiyah04boyolali</p>
                </div>
              </div>
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.4066154699835!2d110.5938850740453!3d-7.530551874321053!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a6eb6fddaa7bb%3A0x94f51cc0049817d8!2sSMK%20Muhammadiyah%204%20Boyolali!5e0!3m2!1sid!2sid!4v1751937356294!5m2!1sid!2sid" frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Contact Section -->

  </main><!-- End Main -->

  <!-- ======= Footer ======= -->
  <footer class="footer py-4 text-center">
    <div class="container">
      <p>&copy; {{ date('Y') }} Catatan Guru Semua hak dilindungi.</p>
    </div>
  </footer>

  <!-- Scroll Top Button -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{ asset('enno/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('enno/assets/js/main.js') }}"></script>

</body>

</html>
