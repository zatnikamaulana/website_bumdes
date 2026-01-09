<?= $this->extend('layout/v_template_home') ?>



<?= $this->Section('content') ?>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <a href="index.html" class="logo d-flex align-items-center me-auto">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <img src="<?= base_url() ?>front-end/assets/img/logobumdes.png" alt="">
                <h1 class="sitename"><span>BumDes</span>SinKas</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">Beranda</a></li>
                    <li><a href="#about">Tentang</a></li>
                    <li><a href="#services">Layanan</a></li>
                    <li><a href="#produk">Produk</a></li>
                    <li><a href="#team">Team</a></li>
                    <li class="dropdown"><a href="#"><span>Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="#">Dropdown 1</a></li>
                            <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                                <ul>
                                    <li><a href="#">Deep Dropdown 1</a></li>
                                    <li><a href="#">Deep Dropdown 2</a></li>
                                    <li><a href="#">Deep Dropdown 3</a></li>
                                    <li><a href="#">Deep Dropdown 4</a></li>
                                    <li><a href="#">Deep Dropdown 5</a></li>
                                </ul>
                            </li>
                            <li><a href="#">Dropdown 2</a></li>
                            <li><a href="#">Dropdown 3</a></li>
                            <li><a href="#">Dropdown 4</a></li>
                        </ul>
                    </li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <a class="btn-getstarted" href="<?= base_url('auth/login') ?>">Login</a>

        </div>
    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="hero-content" data-aos="fade-up" data-aos-delay="200">
                            <h2>Membangun Ekonomi Desa Secara Mandiri</h2>
                            <p>BUMDes hadir sebagai penggerak usaha desa dengan pengelolaan profesional untuk meningkatkan kesejahteraan masyarakat.</p>
                            <div class="hero-btns">
                                <a href="#contact" class="btn btn-primary">Hubungi Kami</a>
                                <a href="#services" class="btn btn-outline">Layanan Kami</a>
                            </div>
                            <div class="hero-stats">
                                <div class="stat-item">
                                    <h3>
                                        <span data-purecounter-start="0" data-purecounter-end="10" data-purecounter-duration="1" class="purecounter"></span>+
                                    </h3>
                                    <p>Tahun Pengalaman</p>
                                </div>
                                <div class="stat-item">
                                    <h3>
                                        <span data-purecounter-start="0" data-purecounter-end="150" data-purecounter-duration="1" class="purecounter"></span>+
                                    </h3>
                                    <p>Mitra & Pelanggan</p>
                                </div>
                                <div class="stat-item">
                                    <h3>
                                        <span data-purecounter-start="0" data-purecounter-end="95" data-purecounter-duration="1" class="purecounter"></span>%
                                    </h3>
                                    <p>Tingkat Kepuasan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-image" data-aos="zoom-out" data-aos-delay="300">
                            <img src="<?= base_url() ?>front-end/assets/img/logobumdes.png" alt="BUMDes Logo" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /Hero Section -->

        <!-- Clients Section -->
        <section id="clients" class="clients section">

            <div data-aos="fade-up" data-aos-delay="100">

                <div class="clients-slider swiper init-swiper">
                    <script type="application/json" class="swiper-config">
                        {
                            "loop": true,
                            "speed": 6000,
                            "autoplay": {
                                "delay": 1,
                                "disableOnInteraction": false
                            },
                            "centeredSlides": true,
                            "slideToClickedSlide": true,
                            "slidesPerView": "auto",
                            "spaceBetween": 40,
                            "breakpoints": {
                                "320": {
                                    "slidesPerView": 2,
                                    "spaceBetween": 20
                                },
                                "640": {
                                    "slidesPerView": 3,
                                    "spaceBetween": 20
                                },
                                "992": {
                                    "slidesPerView": 4,
                                    "spaceBetween": 30
                                },
                                "1200": {
                                    "slidesPerView": 6,
                                    "spaceBetween": 40
                                }
                            }
                        }
                    </script>

                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-1.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-2.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-3.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-4.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-5.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-6.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-1.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-2.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-3.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-4.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-5.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                        <div class="swiper-slide">
                            <div class="client-logo">
                                <img src="<?= base_url() ?>front-end/assets/img/clients/clients-6.webp" class="img-fluid" alt="">
                            </div>
                        </div><!-- End Client Item -->

                    </div>

                </div>

            </div>

        </section><!-- /Clients Section -->

        <!-- About Section -->
        <section id="about" class="about section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Tentang Kami</h2>
                <p>BUMDes hadir sebagai motor penggerak ekonomi desa melalui pengelolaan potensi lokal secara mandiri dan berkelanjutan.</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4 align-items-center justify-content-between">

                    <div class="col-xl-5" data-aos="fade-up" data-aos-delay="200">
                        <span class="about-meta">PROFIL BUMDES</span>
                        <h2 class="about-title">Mengembangkan Potensi Desa untuk Kesejahteraan Bersama</h2>
                        <p class="about-description">
                            BUMDes dibentuk untuk mengelola potensi desa secara profesional, transparan, dan berorientasi pada peningkatan
                            ekonomi masyarakat. Kami berkomitmen menciptakan usaha produktif yang mampu memberikan manfaat nyata bagi warga desa.
                        </p>

                        <div class="row feature-list-wrapper">
                            <div class="col-md-6">
                                <ul class="feature-list">
                                    <li><i class="bi bi-check-circle-fill"></i> Pengembangan usaha desa</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Pemberdayaan masyarakat</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Tata kelola yang transparan</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="feature-list">
                                    <li><i class="bi bi-check-circle-fill"></i> Inovasi produk lokal</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Kerja sama lintas sektor</li>
                                    <li><i class="bi bi-check-circle-fill"></i> Mendorong ekonomi berkelanjutan</li>
                                </ul>
                            </div>
                        </div>

                        <div class="info-wrapper">
                            <div class="row gy-4">
                                <div class="col-lg-5">
                                    <div class="profile d-flex align-items-center gap-3">
                                        <img src="<?= base_url() ?>front-end/assets/img/person/person-m-2.webp" alt="Direktur BUMDes" class="profile-image">
                                        <div>
                                            <h4 class="profile-name">Muhammad Kamaludin</h4>
                                            <p class="profile-position">Direktur BUMDes</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-7">
                                    <div class="contact-info d-flex align-items-center gap-2">
                                        <i class="bi bi-telephone-fill"></i>
                                        <div>
                                            <p class="contact-label">Hubungi Kami</p>
                                            <p class="contact-number">+62 812-3456-7890</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="image-wrapper">
                            <div class="images position-relative" data-aos="zoom-out" data-aos-delay="400">
                                <img src="<?= base_url() ?>front-end/assets/img/about/about-5.webp" alt="Kegiatan BUMDes" class="img-fluid main-image rounded-4">
                                <img src="<?= base_url() ?>front-end/assets/img/about/about-square-1.webp" alt="Produk Desa" class="img-fluid small-image rounded-4">
                            </div>
                            <div class="experience-badge floating">
                                <h3>10+ <span>Tahun</span></h3>
                                <p>Pengalaman dalam pengelolaan usaha desa</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /About Section -->

        <!-- Stats Section -->
        <section id="stats" class="stats section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="stats-hero row align-items-center mb-5">
                    <div class="col-lg-7 mb-4 mb-lg-0" data-aos="fade-right" data-aos-delay="200">
                        <h3 class="headline mb-3">Mewujudkan Desa Mandiri Melalui Usaha Produktif</h3>
                        <p class="lead">
                            BUMDes berperan sebagai motor penggerak ekonomi desa dengan mengelola potensi lokal secara profesional dan berkelanjutan untuk meningkatkan kesejahteraan masyarakat.
                        </p>
                    </div>
                    <div class="col-lg-5 text-lg-end text-center" data-aos="zoom-in" data-aos-delay="300">
                        <div class="stats-rating d-inline-flex align-items-center py-3 px-4 shadow-sm">
                            <img src="<?= base_url() ?>front-end/assets/img/about/about-1.webp" class="img-fluid stats-rating-img me-3" alt="User Group" width="64" height="48">
                            <div>
                                <div class="rating-score d-flex align-items-center mb-1">
                                    <span class="fs-5 fw-semibold me-2">4.8/5</span>
                                    <span class="stars">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-half"></i>
                                    </span>
                                </div>
                                <div class="user-feedback small">Berdasarkan 70+ ulasan masyarakat desa</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="stats-counters row gy-4 justify-content-center">
                    <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
                        <article class="stats-counter-card">
                            <div class="counter-value mb-1">
                                <span data-purecounter-start="0" data-purecounter-end="120" data-purecounter-duration="1.5" class="purecounter"></span>+
                            </div>
                            <small class="label">UMKM Mitra Binaan</small>
                        </article>
                    </div>

                    <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
                        <article class="stats-counter-card">
                            <div class="counter-value mb-1">
                                <span data-purecounter-start="0" data-purecounter-end="34" data-purecounter-duration="1.5" class="purecounter"></span>+
                            </div>
                            <small class="label">Program Usaha Desa</small>
                        </article>
                    </div>

                    <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
                        <article class="stats-counter-card">
                            <div class="counter-value mb-1">
                                <span data-purecounter-start="0" data-purecounter-end="97" data-purecounter-duration="1.5" class="purecounter"></span>%
                            </div>
                            <small class="label">Keberhasilan Pengembangan Usaha</small>
                        </article>
                    </div>

                    <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
                        <article class="stats-counter-card">
                            <div class="counter-value mb-1">
                                <span data-purecounter-start="0" data-purecounter-end="99.96" data-purecounter-duration="1.5" class="purecounter"></span>%
                            </div>
                            <small class="label">Transparansi & Akuntabilitas</small>
                        </article>
                    </div>
                </div><!-- End stats counters -->

            </div>

        </section><!-- /Stats Section -->

        <!-- Services Section -->
        <section id="services" class="services section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Layanan BUMDes</h2>
                <p>Kami menyediakan berbagai layanan usaha desa untuk mendorong pertumbuhan ekonomi dan kesejahteraan masyarakat.</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4 justify-content-center">

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <article class="service-item">
                            <span class="service-icon rounded-circle">
                                <i class="bi bi-bag-check"></i>
                            </span>
                            <h3>
                                <a href="service-details.html">
                                    Pengembangan <span>UMKM Desa</span>
                                </a>
                            </h3>
                            <p>
                                Mendukung pelaku UMKM lokal melalui pembinaan, pemasaran, dan peningkatan kapasitas untuk memperkuat ekonomi desa.
                            </p>
                            <a href="service-details.html" class="card-action rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </article>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="150">
                        <article class="service-item">
                            <span class="service-icon rounded-circle">
                                <i class="bi bi-house-gear"></i>
                            </span>
                            <h3>
                                <a href="service-details.html">
                                    Pengelolaan <span>Aset Desa</span>
                                </a>
                            </h3>
                            <p>
                                Mengoptimalkan pemanfaatan aset desa seperti pasar, lahan, dan sarana usaha untuk meningkatkan pendapatan asli desa.
                            </p>
                            <a href="service-details.html" class="card-action rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </article>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <article class="service-item">
                            <span class="service-icon rounded-circle">
                                <i class="bi bi-megaphone"></i>
                            </span>
                            <h3>
                                <a href="service-details.html">
                                    Pemasaran <span>Produk Desa</span>
                                </a>
                            </h3>
                            <p>
                                Membantu memasarkan produk unggulan desa melalui marketplace, pameran lokal, dan branding yang lebih kompetitif.
                            </p>
                            <a href="service-details.html" class="card-action rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </article>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="250">
                        <article class="service-item">
                            <span class="service-icon rounded-circle">
                                <i class="bi bi-building-fill-check"></i>
                            </span>
                            <h3>
                                <a href="service-details.html">
                                    Jasa <span>Keuangan Mikro</span>
                                </a>
                            </h3>
                            <p>
                                Menyediakan layanan simpan pinjam bagi masyarakat desa dengan sistem yang aman, transparan, dan terpercaya.
                            </p>
                            <a href="service-details.html" class="card-action rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </article>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <article class="service-item">
                            <span class="service-icon rounded-circle">
                                <i class="bi bi-graph-up-arrow"></i>
                            </span>
                            <h3>
                                <a href="service-details.html">
                                    Pengembangan <span>Wisata Desa</span>
                                </a>
                            </h3>
                            <p>
                                Mengelola potensi wisata desa, mulai dari pengembangan destinasi hingga penyediaan fasilitas pendukung bagi pengunjung.
                            </p>
                            <a href="service-details.html" class="card-action rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </article>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="350">
                        <article class="service-item">
                            <span class="service-icon rounded-circle">
                                <i class="bi bi-truck"></i>
                            </span>
                            <h3>
                                <a href="service-details.html">
                                    Distribusi <span>Bahan Pokok</span>
                                </a>
                            </h3>
                            <p>
                                Menyediakan distribusi kebutuhan pokok dengan harga terjangkau untuk meningkatkan kesejahteraan dan stabilitas ekonomi desa.
                            </p>
                            <a href="service-details.html" class="card-action rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </article>
                    </div>

                </div>

            </div>

        </section><!-- /Services Section -->


        <!-- Alt Services Section -->
        <section id="alt-services" class="alt-services section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row g-4">

                    <div class="col-lg-6 col-xl-3">
                        <div class="service-card" data-aos="zoom-in" data-aos-delay="100">
                            <div class="card-header">
                                <div class="icon-box">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <h4>Pengelolaan Usaha Desa</h4>
                            </div>
                            <div class="card-body">
                                <p>Mendukung pengembangan unit usaha desa melalui manajemen profesional untuk meningkatkan pendapatan asli desa.</p>
                                <div class="feature-image">
                                    <img src="<?= base_url() ?>front-end/assets/img/services/services-1.webp" class="img-fluid">
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="#" class="btn-explore">Explore Service<i class="bi bi-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-xl-3">
                        <div class="service-card featured" data-aos="zoom-in" data-aos-delay="200">
                            <div class="card-header">
                                <div class="icon-box">
                                    <i class="bi bi-cpu"></i>
                                </div>
                                <h4>Digitalisasi dan Sistem Informasi Desa</h4>
                            </div>
                            <div class="card-body">
                                <p>Penerapan teknologi untuk pengelolaan data, layanan administrasi, dan sistem informasi desa yang lebih efisien.</p>
                                <div class="feature-image">
                                    <img src="<?= base_url() ?>front-end/assets/img/services/services-2.webp" class="img-fluid">
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="#" class="btn-explore">Explore Service<i class="bi bi-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-xl-3">
                        <div class="service-card" data-aos="zoom-in" data-aos-delay="300">
                            <div class="card-header">
                                <div class="icon-box">
                                    <i class="bi bi-rocket-takeoff"></i>
                                </div>
                                <h4>Pemberdayaan Ekonomi Masyarakat</h4>
                            </div>
                            <div class="card-body">
                                <p>Program pelatihan dan pendampingan untuk meningkatkan keterampilan dan peluang usaha bagi warga desa.</p>
                                <div class="feature-image">
                                    <img src="<?= base_url() ?>front-end/assets/img/services/services-3.webp" class="img-fluid">
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="#" class="btn-explore">Explore Service<i class="bi bi-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-xl-3">
                        <div class="service-card" data-aos="zoom-in" data-aos-delay="400">
                            <div class="card-header">
                                <div class="icon-box">
                                    <i class="bi bi-puzzle"></i>
                                </div>
                                <h4>Perencanaan & Pengembangan Desa</h4>
                            </div>
                            <div class="card-body">
                                <p>Perencanaan strategis untuk memaksimalkan potensi desa, termasuk pembangunan sarana prasarana dan tata kelola usaha.</p>
                                <div class="feature-image">
                                    <img src="<?= base_url() ?>front-end/assets/img/services/services-4.webp" class="img-fluid">
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="#" class="btn-explore">Explore Service<i class="bi bi-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="features section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Fitur Unggulan BUMDes</h2>
                <p>Berbagai layanan dan keunggulan yang dirancang untuk mendukung pengelolaan dan pembangunan ekonomi desa.</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row align-items-center mb-5">
                    <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                        <div class="features-intro">
                            <h2>Solusi Digital untuk Kemajuan Desa</h2>
                            <p>Menghadirkan teknologi yang membantu BUMDes dalam mengelola unit usaha, administrasi, dan peningkatan pelayanan kepada masyarakat.</p>
                            <div class="highlights-grid">
                                <div class="highlight-item">
                                    <div class="highlight-number">99%</div>
                                    <div class="highlight-text">Keberlanjutan Program</div>
                                </div>
                                <div class="highlight-item">
                                    <div class="highlight-number">24/7</div>
                                    <div class="highlight-text">Pendampingan Profesional</div>
                                </div>
                                <div class="highlight-item">
                                    <div class="highlight-number">150+</div>
                                    <div class="highlight-text">Desa Terbantu</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                        <div class="featured-image-container">
                            <img src="<?= base_url() ?>front-end/assets/img/features/features-3.webp" alt="Digital Solutions" class="img-fluid">
                            <div class="floating-badge">
                                <i class="bi bi-award"></i>
                                <span>Leader Desa Digital</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="features-grid">
                    <div class="row g-4">
                        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                            <div class="feature-box text-center">
                                <div class="feature-icon-wrapper">
                                    <i class="bi bi-lightning-charge"></i>
                                </div>
                                <h4>Kinerja Pengelolaan Cepat</h4>
                                <p>Sistem yang memudahkan BUMDes dalam mengelola unit usaha dengan proses yang lebih cepat dan efisien.</p>
                                <div class="progress-indicator">
                                    <div class="progress-bar" style="width: 95%;"></div>
                                </div>
                                <span class="progress-label">95% Efisiensi</span>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                            <div class="feature-box text-center">
                                <div class="feature-icon-wrapper">
                                    <i class="bi bi-shield-shaded"></i>
                                </div>
                                <h4>Keamanan Data Desa</h4>
                                <p>Data administrasi dan transaksi BUMDes terlindungi menggunakan standar keamanan berlapis.</p>
                                <div class="progress-indicator">
                                    <div class="progress-bar" style="width: 100%;"></div>
                                </div>
                                <span class="progress-label">100% Aman</span>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                            <div class="feature-box text-center">
                                <div class="feature-icon-wrapper">
                                    <i class="bi bi-layers"></i>
                                </div>
                                <h4>Integrasi Layanan Desa</h4>
                                <p>Menghubungkan berbagai layanan BUMDes seperti simpan pinjam, pasar desa, hingga administrasi digital.</p>
                                <div class="progress-indicator">
                                    <div class="progress-bar" style="width: 88%;"></div>
                                </div>
                                <span class="progress-label">88% Integrasi</span>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                            <div class="feature-box text-center">
                                <div class="feature-icon-wrapper">
                                    <i class="bi bi-graph-up"></i>
                                </div>
                                <h4>Analisis Usaha Desa</h4>
                                <p>Penyediaan laporan dan data analitik untuk memantau perkembangan usaha dan membantu pengambilan keputusan.</p>
                                <div class="progress-indicator">
                                    <div class="progress-bar" style="width: 92%;"></div>
                                </div>
                                <span class="progress-label">92% Akurasi</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="advanced-features-section" data-aos="fade-up" data-aos-delay="100">
                    <div class="row">
                        <div class="col-lg-8 mx-auto text-center mb-5" data-aos="fade-up" data-aos-delay="200">
                            <h3>Fitur Lanjutan untuk Penguatan BUMDes</h3>
                            <p>Temukan kemampuan unggulan yang mampu meningkatkan kualitas pengelolaan usaha desa.</p>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-6" data-aos="fade-right" data-aos-delay="300">
                            <div class="advanced-feature-card">
                                <div class="feature-header">
                                    <div class="feature-number">01</div>
                                    <div class="feature-status-badge enterprise">Enterprise</div>
                                </div>
                                <div class="feature-content">
                                    <h5>Sistem Otomasi Administrasi</h5>
                                    <p>Mempermudah proses administrasi seperti pencatatan transaksi, laporan keuangan, dan pengelolaan aset desa.</p>
                                    <ul class="feature-benefits">
                                        <li><i class="bi bi-check-circle"></i> Administrasi Lebih Cepat</li>
                                        <li><i class="bi bi-check-circle"></i> Minim Kesalahan</li>
                                    </ul>
                                </div>
                                <div class="feature-icon-bg">
                                    <i class="bi bi-diagram-3"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6" data-aos="fade-left" data-aos-delay="400">
                            <div class="advanced-feature-card">
                                <div class="feature-header">
                                    <div class="feature-number">02</div>
                                    <div class="feature-status-badge premium">Premium</div>
                                </div>
                                <div class="feature-content">
                                    <h5>Kolaborasi Antar Desa</h5>
                                    <p>Memperkuat kerjasama dan pertukaran informasi antar BUMDes untuk meningkatkan potensi dan inovasi usaha.</p>
                                    <ul class="feature-benefits">
                                        <li><i class="bi bi-check-circle"></i> Informasi Real-time</li>
                                        <li><i class="bi bi-check-circle"></i> Sinergi Pembangunan</li>
                                    </ul>
                                </div>
                                <div class="feature-icon-bg">
                                    <i class="bi bi-people"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6" data-aos="fade-right" data-aos-delay="500">
                            <div class="advanced-feature-card">
                                <div class="feature-header">
                                    <div class="feature-number">03</div>
                                    <div class="feature-status-badge standard">Standard</div>
                                </div>
                                <div class="feature-content">
                                    <h5>Perencanaan Usaha Berbasis Data</h5>
                                    <p>Peramalan kebutuhan dan tren usaha dengan data yang membantu BUMDes menyusun strategi jangka panjang.</p>
                                    <ul class="feature-benefits">
                                        <li><i class="bi bi-check-circle"></i> Analisis Tren Usaha</li>
                                        <li><i class="bi bi-check-circle"></i> Identifikasi Risiko</li>
                                    </ul>
                                </div>
                                <div class="feature-icon-bg">
                                    <i class="bi bi-cpu"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6" data-aos="fade-left" data-aos-delay="600">
                            <div class="advanced-feature-card">
                                <div class="feature-header">
                                    <div class="feature-number">04</div>
                                    <div class="feature-status-badge coming-soon">Coming Soon</div>
                                </div>
                                <div class="feature-content">
                                    <h5>Skalabilitas Layanan Desa</h5>
                                    <p>Mampu menyesuaikan kebutuhan desa yang semakin meningkat dengan tetap menjaga efisiensi biaya.</p>
                                    <ul class="feature-benefits">
                                        <li><i class="bi bi-check-circle"></i> Layanan Bertambah Otomatis</li>
                                        <li><i class="bi bi-check-circle"></i> Efisiensi Anggaran</li>
                                    </ul>
                                </div>
                                <div class="feature-icon-bg">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Features Section -->


        <!-- Why Us Section -->
        <section id="why-us" class="why-us section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Mengapa Memilih Kami</h2>
                <p>Kami berkomitmen menghadirkan pengelolaan Bumdes yang profesional, transparan, dan berorientasi pada kesejahteraan masyarakat desa.</p>
            </div>
            <!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4 align-items-center">
                    <div class="col-lg-7 mb-4 mb-lg-0">
                        <div class="row gy-4">

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                                <div class="card-item">
                                    <div class="card-number">01</div>
                                    <h3>Pengelolaan Profesional</h3>
                                    <p>Bumdes dikelola dengan prinsip transparansi, akuntabilitas, dan manajemen yang modern demi peningkatan ekonomi desa.</p>
                                </div>
                            </div>
                            <!-- End Card Item -->

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                                <div class="card-item">
                                    <div class="card-number">02</div>
                                    <h3>Program Berbasis Kebutuhan Desa</h3>
                                    <p>Setiap program usaha disusun berdasarkan potensi lokal dan kebutuhan nyata masyarakat desa.</p>
                                </div>
                            </div>
                            <!-- End Card Item -->

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                                <div class="card-item">
                                    <div class="card-number">03</div>
                                    <h3>Dampak Ekonomi Nyata</h3>
                                    <p>Kegiatan usaha Bumdes hadir untuk memberikan manfaat langsung seperti lapangan kerja, peningkatan pendapatan, dan layanan bagi warga.</p>
                                </div>
                            </div>
                            <!-- End Card Item -->

                            <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                                <div class="card-item">
                                    <div class="card-number">04</div>
                                    <h3>Bermitra dengan Berbagai Pihak</h3>
                                    <p>Bumdes membuka kolaborasi dengan sektor swasta, pemerintah, dan komunitas guna memperluas peluang usaha desa.</p>
                                </div>
                            </div>
                            <!-- End Card Item -->

                        </div>
                    </div>

                    <div class="col-lg-5" data-aos="zoom-out" data-aos-delay="300">
                        <div class="image-wrapper">
                            <img src="<?= base_url() ?>front-end/assets/img/about/about-portrait-3.webp" alt="Mengapa Memilih Bumdes" class="img-fluid rounded-4">
                        </div>
                    </div>
                </div>

            </div>

        </section>
        <!-- /Why Us Section -->


        <!-- Produk / Portfolio Section -->
        <section id="produk" class="portfolio section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Portofolio Usaha Bumdes</h2>
                <p>Berbagai unit usaha yang telah kami kembangkan untuk mendukung peningkatan ekonomi desa.</p>
            </div>
            <!-- End Section Title -->

            <div class="container">

                <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

                    <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
                        <li data-filter="*" class="filter-active">Semua</li>
                        <li data-filter=".filter-database">Produk Database</li>
                        <li data-filter=".filter-produk">Produk Desa</li>
                        <li data-filter=".filter-jasa">Jasa & Layanan</li>
                        <li data-filter=".filter-umkm">UMKM Binaan</li>
                        <li data-filter=".filter-sarana">Sarana Desa</li>
                    </ul>
                    <!-- End Portfolio Filters -->

                    <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

                        <!-- PRODUK DINAMIS (DATABASE) -->
                        <?php if (!empty($produk) && is_array($produk)): ?>
                            <?php foreach ($produk as $item): ?>
                                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-database">
                                    <div class="portfolio-content h-100">
                                        <a href="<?= base_url('uploads/produk/' . esc($item['foto'])) ?>"
                                            data-gallery="gallery-database"
                                            class="glightbox">
                                            <img src="<?= base_url('uploads/produk/' . esc($item['foto'])) ?>"
                                                class="img-fluid"
                                                alt="<?= esc($item['nama_produk']) ?>"
                                                onerror="this.src='<?= base_url('front-end/assets/img/produk/produk-1.webp') ?>'">
                                        </a>
                                        <div class="portfolio-info">
                                            <h4><?= esc($item['nama_produk']) ?></h4>
                                            <p><?= esc($item['deskripsi']) ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <!-- END PRODUK DINAMIS -->

                        <!-- PRODUK STATIS SESUAI TEMPLATE -->

                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-produk">
                            <div class="portfolio-content h-100">
                                <a href="<?= base_url('front-end/assets/img/produk/produk-1.webp') ?>"
                                    data-gallery="gallery-produk" class="glightbox">
                                    <img src="<?= base_url('front-end/assets/img/produk/produk-1.webp') ?>" class="img-fluid" alt="">
                                </a>
                                <div class="portfolio-info">
                                    <h4>Produk Pertanian Desa</h4>
                                    <p>Hasil panen unggulan desa.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-sarana">
                            <div class="portfolio-content h-100">
                                <a href="<?= base_url('front-end/assets/img/produk/produk-10.webp') ?>"
                                    data-gallery="gallery-sarana" class="glightbox">
                                    <img src="<?= base_url('front-end/assets/img/produk/produk-10.webp') ?>" class="img-fluid" alt="">
                                </a>
                                <div class="portfolio-info">
                                    <h4>Penyewaan Alat Desa</h4>
                                    <p>Layanan penyewaan alat dan perlengkapan desa.</p>
                                </div>
                            </div>
                        </div>

                        <!-- UMKM -->
                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-umkm">
                            <div class="portfolio-content h-100">
                                <a href="<?= base_url('front-end/assets/img/produk/produk-7.webp') ?>"
                                    data-gallery="gallery-umkm" class="glightbox">
                                    <img src="<?= base_url('front-end/assets/img/produk/produk-7.webp') ?>" class="img-fluid" alt="">
                                </a>
                                <div class="portfolio-info">
                                    <h4>UMKM Binaan Bumdes</h4>
                                    <p>Produk UMKM unggulan desa.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Jasa -->
                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-jasa">
                            <div class="portfolio-content h-100">
                                <a href="<?= base_url('front-end/assets/img/produk/produk-4.webp') ?>"
                                    data-gallery="gallery-jasa" class="glightbox">
                                    <img src="<?= base_url('front-end/assets/img/produk/produk-4.webp') ?>" class="img-fluid" alt="">
                                </a>
                                <div class="portfolio-info">
                                    <h4>Jasa Keuangan Mikro</h4>
                                    <p>Layanan simpan pinjam desa.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Tambahan produk lainnya tetap mengikuti format yang sama -->

                    </div>
                    <!-- End Container -->

                </div>

            </div>

        </section>
        <!-- /Produk / Portfolio Section -->


        <!-- Team Section -->
        <section id="team" class="team section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Team</h2>
                <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4 justify-content-center">

                    <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="team-card">
                            <div class="profile-image">
                                <img src="<?= base_url() ?>front-end/assets/img/person/person-f-3.webp" class="img-fluid" alt="" loading="lazy">
                                <div class="role-badge">Senior Developer</div>
                                <div class="social-icons">
                                    <a href="#"><i class="bi bi-linkedin"></i></a>
                                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                                    <a href="#"><i class="bi bi-instagram"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>Olivia Martinez</h4>
                                <p>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                            </div>
                        </div><!-- End Team Card -->
                    </div>

                    <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="250">
                        <div class="team-card">
                            <div class="profile-image">
                                <img src="<?= base_url() ?>front-end/assets/img/person/person-m-9.webp" class="img-fluid" alt="" loading="lazy">
                                <div class="role-badge">Creative Director</div>
                                <div class="social-icons">
                                    <a href="#"><i class="bi bi-linkedin"></i></a>
                                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                                    <a href="#"><i class="bi bi-instagram"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>James Wilson</h4>
                                <p>Lorem ipsum dolor sit amet consectetur adipiscing elit. Pellentesque habitant morbi tristique.</p>
                            </div>
                        </div><!-- End Team Card -->
                    </div>

                    <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="team-card">
                            <div class="profile-image">
                                <img src="<?= base_url() ?>front-end/assets/img/person/person-f-8.webp" class="img-fluid" alt="" loading="lazy">
                                <div class="role-badge">Project Manager</div>
                                <div class="social-icons">
                                    <a href="#"><i class="bi bi-linkedin"></i></a>
                                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                                    <a href="#"><i class="bi bi-instagram"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>Sophia Johnson</h4>
                                <p>Ut enim ad minim veniam quis nostrud exercitation ullamco laboris nisi ut aliquip ex.</p>
                            </div>
                        </div><!-- End Team Card -->
                    </div>

                    <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="350">
                        <div class="team-card">
                            <div class="profile-image">
                                <img src="<?= base_url() ?>front-end/assets/img/person/person-m-12.webp" class="img-fluid" alt="" loading="lazy">
                                <div class="role-badge">Business Analyst</div>
                                <div class="social-icons">
                                    <a href="#"><i class="bi bi-linkedin"></i></a>
                                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                                    <a href="#"><i class="bi bi-instagram"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>Benjamin Davis</h4>
                                <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat.</p>
                            </div>
                        </div><!-- End Team Card -->
                    </div>

                </div>

            </div>

        </section><!-- /Team Section -->

        <!-- Contact Section -->
        <section id="contact" class="contact section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Kontak</h2>
                <p>Kami selalu siap membantu dan menjawab pertanyaan Anda.</p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row g-4 g-lg-5">
                    <div class="col-lg-5">
                        <div class="info-box" data-aos="fade-up" data-aos-delay="200">
                            <h3>Informasi Kontak</h3>
                            <p>Hubungi kami melalui alamat, nomor telepon, atau email di bawah ini. Kami akan dengan senang hati melayani Anda.</p>

                            <div class="info-item" data-aos="fade-up" data-aos-delay="300">
                                <div class="icon-box">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div class="content">
                                    <h4>Lokasi Kami</h4>
                                    <p>A108 Adam Street</p>
                                    <p>New York, NY 535022</p>
                                </div>
                            </div>

                            <div class="info-item" data-aos="fade-up" data-aos-delay="400">
                                <div class="icon-box">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div class="content">
                                    <h4>Nomor Telepon</h4>
                                    <p>+1 5589 55488 55</p>
                                    <p>+1 6678 254445 41</p>
                                </div>
                            </div>

                            <div class="info-item" data-aos="fade-up" data-aos-delay="500">
                                <div class="icon-box">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div class="content">
                                    <h4>Alamat Email</h4>
                                    <p>info@example.com</p>
                                    <p>contact@example.com</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="contact-form" data-aos="fade-up" data-aos-delay="300">
                            <h3>Kirim Pesan</h3>
                            <p>Silakan tinggalkan pesan melalui formulir di bawah ini. Kami akan membalas secepatnya.</p>

                            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
                                <div class="row gy-4">

                                    <div class="col-md-6">
                                        <input type="text" name="name" class="form-control" placeholder="Nama Anda" required="">
                                    </div>

                                    <div class="col-md-6 ">
                                        <input type="email" class="form-control" name="email" placeholder="Email Anda" required="">
                                    </div>

                                    <div class="col-12">
                                        <input type="text" class="form-control" name="subject" placeholder="Subjek Pesan" required="">
                                    </div>

                                    <div class="col-12">
                                        <textarea class="form-control" name="message" rows="6" placeholder="Tulis pesan Anda di sini..." required=""></textarea>
                                    </div>

                                    <div class="col-12 text-center">
                                        <div class="loading">Sedang mengirim...</div>
                                        <div class="error-message"></div>
                                        <div class="sent-message">Pesan Anda berhasil dikirim. Terima kasih!</div>

                                        <button type="submit" class="btn">Kirim Pesan</button>
                                    </div>

                                </div>
                            </form>

                        </div>
                    </div>

                </div>

            </div>

        </section>
        <!-- /Contact Section -->

    </main>
    <?= $this->endSection('') ?>