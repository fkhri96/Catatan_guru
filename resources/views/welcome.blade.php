@php
    $findSchoolAsset = function (string $baseName): ?string {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $rel = "img/sekolah/{$baseName}.{$ext}";
            if (file_exists(public_path($rel))) {
                return asset($rel);
            }
        }
        return null;
    };

    $heroPhoto = $findSchoolAsset('hero-sekolah');
    $aboutPhoto = $findSchoolAsset('tentang-sekolah') ?? asset('enno/assets/img/apaaja.png');
    $schoolLogo = $findSchoolAsset('logo-sekolah') ?? asset('img/download-removebg-preview.png');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda | Catatan Guru SMK Muhammadiyah 4 Boyolali</title>
    <meta name="description" content="Catatan Guru, aplikasi pencatatan mengajar, jadwal kelas, dan absensi siswa untuk guru SMK Muhammadiyah 4 Boyolali.">

    <link href="{{ asset('enno/assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('enno/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/catatan-design.css') }}" rel="stylesheet">
    <script src="{{ asset('js/theme-toggle.js') }}"></script>

    <style>
        /*
         * Reading this as: halaman beranda sekolah untuk guru dan staf SMK Muhammadiyah 4 Boyolali,
         * gaya datar geometris terinspirasi GitHub dari DESIGN.md dengan komposisi banner sekolah,
         * dial ENERGY 1 / RHYTHM 2 / MOTION 1.
         */
        html {
            scroll-padding-top: 84px;
        }

        .cg-wrap {
            width: 100%;
            max-width: var(--cg-container-max);
            margin: 0 auto;
            padding: 0 16px;
        }

        /* Pita info sekolah paling atas (#191F1B) */
        .cg-util-bar {
            background-color: var(--cg-header-bg);
            color: var(--cg-header-muted);
            border-bottom: 1px solid var(--cg-header-border);
            font-size: 12px;
        }

        .cg-util-bar .cg-wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 16px;
            padding-top: 6px;
            padding-bottom: 6px;
        }

        .cg-util-items {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px 16px;
        }

        .cg-util-items a {
            color: var(--cg-header-fg);
            text-decoration: none;
        }

        .cg-util-items a:hover {
            text-decoration: underline;
        }

        /* Navbar utama terang di bawah utility bar */
        .cg-site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background-color: var(--cg-canvas);
            border-bottom: 1px solid var(--cg-border);
            box-shadow: var(--cg-shadow-nav);
        }

        .cg-site-header .cg-wrap {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 16px;
            min-height: 64px;
            padding-top: 8px;
            padding-bottom: 8px;
        }

        .cg-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--cg-ink);
            min-height: 44px;
        }

        .cg-brand:hover {
            color: var(--cg-ink);
            text-decoration: none;
        }

        .cg-brand img {
            width: 40px;
            height: 40px;
            object-fit: contain;
            display: block;
            flex: none;
        }

        .cg-brand-title {
            display: block;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.2;
            color: var(--cg-ink);
        }

        .cg-brand-sub {
            display: block;
            font-size: 12px;
            color: var(--cg-body);
            line-height: 1.2;
        }

        .cg-nav {
            order: 3;
            width: 100%;
            border-top: 1px solid var(--cg-border-subtle);
            padding-top: 4px;
        }

        .cg-nav ul {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 12px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .cg-nav a {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 6px 8px;
            color: var(--cg-ink);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            border-radius: var(--cg-radius-xs);
        }

        .cg-nav a:hover {
            background-color: var(--cg-surface);
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        /* Hero Banner Sekolah dengan foto penuh + scrim gelap untuk kontras AA */
        .cg-school-hero {
            position: relative;
            background-color: var(--cg-header-bg);
            color: #FFFFFF;
            overflow: hidden;
            border-bottom: 1px solid var(--cg-header-border);
        }

        .cg-hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .cg-hero-scrim {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.76);
        }

        .cg-hero-inner {
            position: relative;
            z-index: 1;
            padding: 56px 0 80px;
        }

        .cg-hero-content {
            max-width: 640px;
        }

        .cg-hero-kicker {
            margin: 0 0 8px;
            font-size: 13px;
            font-weight: 600;
            color: #CBD5E1;
        }

        .cg-hero-content h1 {
            margin: 0 0 12px;
            font-family: var(--cg-font-display);
            font-size: clamp(30px, 1.6rem + 1.8vw, 42px);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.01em;
            color: #FFFFFF;
        }

        .cg-hero-content p.cg-hero-lead {
            margin: 0 0 24px;
            font-size: 16px;
            line-height: 1.5;
            color: #F1F5F9;
        }

        .cg-hero-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .cg-hero-cta .cg-btn-primary {
            background-color: #0969DA;
            color: #FFFFFF;
            border-color: rgba(255, 255, 255, 0.2);
        }

        .cg-hero-cta .cg-btn-primary:hover {
            background-color: #0550AE;
            color: #FFFFFF;
        }

        .cg-hero-cta .cg-btn-outline-hero {
            background-color: rgba(15, 23, 42, 0.6);
            color: #FFFFFF;
            border: 1px solid #CBD5E1;
        }

        .cg-hero-cta .cg-btn-outline-hero:hover {
            background-color: #1E293B;
            color: #FFFFFF;
            border-color: #FFFFFF;
            text-decoration: none;
        }

        /* Pita fitur nyata di bawah hero (mengikuti referensi sekolah, sudut tajam 0px) */
        .cg-feature-band {
            position: relative;
            z-index: 2;
            margin-top: -32px;
            margin-bottom: 48px;
        }

        .cg-feature-strip {
            display: grid;
            grid-template-columns: 1fr;
            background-color: var(--cg-border);
            gap: 1px;
            border: 1px solid var(--cg-border);
            box-shadow: var(--cg-shadow-md);
        }

        .cg-feature-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 20px;
            background-color: var(--cg-canvas);
        }

        .cg-feature-icon {
            width: 32px;
            height: 32px;
            flex: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--cg-surface);
            border: 1px solid var(--cg-border);
            color: var(--cg-ink);
            font-size: 14px;
        }

        .cg-feature-item h2 {
            margin: 0 0 4px;
            font-size: 15px;
            font-weight: 600;
            color: var(--cg-ink);
        }

        .cg-feature-item p {
            margin: 0;
            font-size: 14px;
            color: var(--cg-body);
        }

        /* Seksi Tentang (foto sekolah kiri, teks kanan) */
        .cg-about {
            padding: 16px 0 56px;
            background-color: var(--cg-canvas);
        }

        .cg-about-grid {
            display: grid;
            gap: 24px 36px;
            align-items: center;
        }

        .cg-photo-frame {
            border: 1px solid var(--cg-border);
            background-color: var(--cg-surface);
            padding: 8px;
        }

        .cg-photo-frame img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 3 / 2;
            object-fit: cover;
        }

        .cg-section-kicker {
            margin: 0 0 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--cg-primary);
        }

        .cg-section-title {
            margin: 0 0 12px;
            font-family: var(--cg-font-display);
            font-size: clamp(24px, 1.3rem + 0.8vw, 28px);
            font-weight: 700;
            line-height: 1.25;
            color: var(--cg-ink);
        }

        .cg-about-copy p {
            margin: 0 0 16px;
            font-size: 14px;
            line-height: 1.6;
            color: var(--cg-body);
        }

        /* Seksi Kontak & Peta */
        .cg-contact {
            padding: 48px 0;
            background-color: var(--cg-surface);
            border-top: 1px solid var(--cg-border);
            border-bottom: 1px solid var(--cg-border);
        }

        .cg-contact-grid {
            display: grid;
            gap: 24px 36px;
            align-items: start;
        }

        .cg-contact-list {
            margin: 16px 0 0;
        }

        .cg-contact-list dt {
            font-size: 12px;
            font-weight: 600;
            color: var(--cg-body);
            margin-bottom: 4px;
        }

        .cg-contact-list dd {
            margin: 0 0 16px;
            font-size: 14px;
            color: var(--cg-ink);
        }

        .cg-contact-list dd a {
            color: var(--cg-link);
            font-weight: 500;
            text-decoration: none;
        }

        .cg-contact-list dd a:hover {
            color: var(--cg-link-hover);
            text-decoration: underline;
        }

        .cg-map {
            display: block;
            width: 100%;
            height: 320px;
            border: 1px solid var(--cg-border);
            background-color: var(--cg-canvas);
        }

        /* Footer gelap #191F1B dengan tautan nyata saja */
        .cg-site-footer {
            background-color: var(--cg-header-bg);
            color: var(--cg-header-muted);
            padding: 40px 0 28px;
            font-size: 13px;
        }

        .cg-footer-grid {
            display: grid;
            gap: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--cg-header-border);
        }

        .cg-footer-heading {
            margin: 0 0 10px;
            font-size: 14px;
            font-weight: 600;
            color: #FFFFFF;
        }

        .cg-footer-links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .cg-footer-links a {
            color: #CBD5E1;
            text-decoration: none;
            display: inline-block;
            padding: 2px 0;
        }

        .cg-footer-links a:hover {
            color: #FFFFFF;
            text-decoration: underline;
        }

        .cg-footer-bottom {
            padding-top: 16px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
        }

        .cg-footer-bottom p {
            margin: 0;
        }

        @media (min-width: 768px) {
            .cg-wrap {
                padding: 0 24px;
            }

            .cg-site-header .cg-wrap {
                flex-wrap: nowrap;
            }

            .cg-nav {
                order: 0;
                width: auto;
                border-top: 0;
                padding-top: 0;
                margin-left: auto;
                margin-right: 12px;
            }

            .cg-hero-inner {
                padding: 80px 0 104px;
            }

            .cg-feature-strip {
                grid-template-columns: repeat(3, 1fr);
            }

            .cg-about-grid {
                grid-template-columns: 6fr 6fr;
            }

            .cg-contact-grid {
                grid-template-columns: 5fr 7fr;
            }

            .cg-map {
                height: 360px;
            }

            .cg-footer-grid {
                grid-template-columns: 5fr 3fr 4fr;
            }
        }
    </style>
</head>
<body>

<a class="cg-skip-link" href="#konten-utama">Lewati ke konten utama</a>

<div class="cg-util-bar">
    <div class="cg-wrap">
        <div class="cg-util-items">
            <span><i class="fas fa-phone me-1" aria-hidden="true"></i> <a href="tel:0276324016">0276-324016</a></span>
            <span><i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i> Jl. Lembayung No.4, Boyolali</span>
        </div>
        <div>
            <button type="button" class="cg-btn cg-btn-outline-dark cg-btn-sm" data-theme-toggle aria-pressed="false" aria-label="Aktifkan tema gelap">
                <span data-theme-label>Tema Gelap</span>
            </button>
        </div>
    </div>
</div>

<header class="cg-site-header">
    <div class="cg-wrap">
        <a class="cg-brand" href="{{ url('/') }}">
            <img src="{{ $schoolLogo }}" alt="Logo SMK Muhammadiyah 4 Boyolali" width="40" height="40">
            <span>
                <span class="cg-brand-title">Catatan Guru</span>
                <span class="cg-brand-sub">SMK Muhammadiyah 4 Boyolali</span>
            </span>
        </a>

        <nav class="cg-nav" aria-label="Navigasi utama">
            <ul>
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>

        @auth
            <a class="cg-btn cg-btn-primary" href="{{ route('dashboard') }}">Buka Dashboard</a>
        @else
            <a class="cg-btn cg-btn-primary" href="{{ route('login') }}">Masuk</a>
        @endauth
    </div>
</header>

<main id="konten-utama">
    <section class="cg-school-hero" id="beranda">
        @if ($heroPhoto)
            <img src="{{ $heroPhoto }}"
                 alt="Foto gedung SMK Muhammadiyah 4 Boyolali"
                 class="cg-hero-bg"
                 width="1440" height="720"
                 fetchpriority="high">
            <div class="cg-hero-scrim" aria-hidden="true"></div>
        @endif

        <div class="cg-wrap cg-hero-inner">
            <div class="cg-hero-content">
                <p class="cg-hero-kicker">SMK Muhammadiyah 4 Boyolali</p>
                <h1>Portal Catatan Mengajar dan Absensi Guru</h1>
                <p class="cg-hero-lead">Catat materi pertemuan harian, pantau jadwal mengajar mingguan, dan rekam kehadiran siswa per kelas dalam satu aplikasi internal sekolah.</p>
                <div class="cg-hero-cta">
                    @auth
                        <a class="cg-btn cg-btn-primary cg-btn-lg" href="{{ route('dashboard') }}">Buka Dashboard</a>
                    @else
                        <a class="cg-btn cg-btn-primary cg-btn-lg" href="{{ route('login') }}">Masuk ke Akun Anda</a>
                    @endauth
                    <a class="cg-btn cg-btn-outline-hero cg-btn-lg" href="#kontak">Lihat Kontak Sekolah</a>
                </div>
            </div>
        </div>
    </section>

    <section class="cg-feature-band" aria-label="Fitur utama aplikasi">
        <div class="cg-wrap">
            <div class="cg-feature-strip">
                <div class="cg-feature-item">
                    <span class="cg-feature-icon" aria-hidden="true"><i class="fas fa-book"></i></span>
                    <div>
                        <h2>Catatan Harian Mengajar</h2>
                        <p>Simpan materi pokok, jumlah siswa hadir, keterangan pembelajaran, dan tugas per sesi jadwal.</p>
                    </div>
                </div>
                <div class="cg-feature-item">
                    <span class="cg-feature-icon" aria-hidden="true"><i class="fas fa-clipboard-check"></i></span>
                    <div>
                        <h2>Absensi Per Kelas</h2>
                        <p>Rekam status hadir, izin, sakit, dan alpa siswa langsung dari daftar murid kelas yang diampu.</p>
                    </div>
                </div>
                <div class="cg-feature-item">
                    <span class="cg-feature-icon" aria-hidden="true"><i class="fas fa-calendar-alt"></i></span>
                    <div>
                        <h2>Jadwal Terstruktur</h2>
                        <p>Lihat jadwal mengajar harian dan mingguan yang dikelola langsung oleh admin sekolah.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cg-about" id="tentang">
        <div class="cg-wrap">
            <div class="cg-about-grid">
                <div class="cg-photo-frame">
                    <img src="{{ $aboutPhoto }}"
                         alt="Suasana kegiatan SMK Muhammadiyah 4 Boyolali"
                         width="600" height="400"
                         @if(!$heroPhoto) fetchpriority="high" @endif>
                </div>
                <div class="cg-about-copy">
                    <p class="cg-section-kicker">Tentang Aplikasi</p>
                    <h2 class="cg-section-title">Catatan mengajar yang tersimpan rapi dan pribadi</h2>
                    <p>Catatan Guru digunakan secara internal oleh guru dan administrator SMK Muhammadiyah 4 Boyolali untuk mendokumentasikan kegiatan belajar mengajar harian.</p>
                    <p>Setiap guru hanya mengakses jadwal, catatan harian, dan absensi sesuai akunnya setelah masuk menggunakan email dan password sekolah.</p>
                    @auth
                        <a class="cg-btn cg-btn-primary" href="{{ route('dashboard') }}">Buka Dashboard Anda</a>
                    @else
                        <a class="cg-btn cg-btn-primary" href="{{ route('login') }}">Masuk Sekarang</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <section class="cg-contact" id="kontak">
        <div class="cg-wrap">
            <div class="cg-contact-grid">
                <div>
                    <p class="cg-section-kicker">Informasi Sekolah</p>
                    <h2 class="cg-section-title">Kontak SMK Muhammadiyah 4 Boyolali</h2>
                    <dl class="cg-contact-list">
                        <dt>Alamat</dt>
                        <dd>Jl. Lembayung No.4, Sidoharjo, Pulisen, Boyolali, Jawa Tengah 57316</dd>

                        <dt>Telepon</dt>
                        <dd><a href="tel:0276324016">0276-324016</a></dd>

                        <dt>Instagram</dt>
                        <dd><a href="https://www.instagram.com/smkmuhammadiyah04boyolali/" target="_blank" rel="noopener noreferrer">@smkmuhammadiyah04boyolali</a></dd>
                    </dl>
                </div>
                <iframe class="cg-map"
                        title="Peta lokasi SMK Muhammadiyah 4 Boyolali"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.4066154699835!2d110.5938850740453!3d-7.530551874321053!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a6eb6fddaa7bb%3A0x94f51cc0049817d8!2sSMK%20Muhammadiyah%204%20Boyolali!5e0!3m2!1sid!2sid!4v1751937356294!5m2!1sid!2sid"
                        width="600" height="360"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
</main>

<footer class="cg-site-footer">
    <div class="cg-wrap">
        <div class="cg-footer-grid">
            <div>
                <h2 class="cg-footer-heading">Catatan Guru</h2>
                <p class="mb-0">Portal internal pencatatan harian mengajar dan absensi siswa SMK Muhammadiyah 4 Boyolali.</p>
            </div>
            <div>
                <h2 class="cg-footer-heading">Navigasi</h2>
                <ul class="cg-footer-links">
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#kontak">Kontak Sekolah</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Masuk Akun</a></li>
                    @endauth
                </ul>
            </div>
            <div>
                <h2 class="cg-footer-heading">Kontak</h2>
                <ul class="cg-footer-links">
                    <li>Jl. Lembayung No.4, Pulisen, Boyolali</li>
                    <li><a href="tel:0276324016">Telepon: 0276-324016</a></li>
                    <li><a href="https://www.instagram.com/smkmuhammadiyah04boyolali/" target="_blank" rel="noopener noreferrer">Instagram: @smkmuhammadiyah04boyolali</a></li>
                </ul>
            </div>
        </div>
        <div class="cg-footer-bottom">
            <p>&copy; {{ date('Y') }} Catatan Guru, SMK Muhammadiyah 4 Boyolali.</p>
            <p>Semua hak dilindungi.</p>
        </div>
    </div>
</footer>

</body>
</html>
