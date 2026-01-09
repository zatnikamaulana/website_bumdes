<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>BumDes | SindangKasih</title>
    <meta name="description" content="">
    <meta name="keywords" content="">


    <!-- Favicons -->
    <link href="<?= base_url() ?>front-end/assets/img/logoBumdesKecil.png" rel="icon">
    <link href="<?= base_url() ?>front-end/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="<?= base_url() ?>front-end/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>front-end/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url() ?>front-end/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="<?= base_url() ?>front-end/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link href="<?= base_url() ?>front-end/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="<?= base_url() ?>front-end/assets/css/main.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: eBusiness
  * Template URL: https://bootstrapmade.com/ebusiness-bootstrap-corporate-template/
  * Updated: Jun 23 2025 with Bootstrap v5.3.6
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>



<?= $this->renderSection('content') ?>





<footer id="footer" class="footer dark-background">

    <div class="footer-newsletter">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-6">
                    <h4>Bergabung dengan Newsletter Kami</h4>
                    <p>Dapatkan informasi terbaru seputar layanan dan kegiatan BUMDes langsung melalui email Anda.</p>
                    <form action="forms/newsletter.php" method="post" class="php-email-form">
                        <div class="newsletter-form">
                            <input type="email" name="email" placeholder="Masukkan email Anda">
                            <input type="submit" value="Berlangganan">
                        </div>
                        <div class="loading">Memproses...</div>
                        <div class="error-message"></div>
                        <div class="sent-message">Permintaan berlangganan berhasil dikirim. Terima kasih!</div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container footer-top">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6 footer-about">
                <a href="index.html" class="d-flex align-items-center">
                    <span class="sitename">eBumDes</span>
                </a>
                <div class="footer-contact pt-3">
                    <p>Jl. Contoh Alamat Desa</p>
                    <p>Kabupaten / Kota, Provinsi</p>
                    <p class="mt-3"><strong>Telepon:</strong> <span>0812-3456-7890</span></p>
                    <p><strong>Email:</strong> <span>bumdes@example.com</span></p>
                </div>
            </div>

            <div class="col-lg-2 col-md-3 footer-links">
                <h4>Tautan Penting</h4>
                <ul>
                    <li><i class="bi bi-chevron-right"></i> <a href="#">Beranda</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="#">Tentang Kami</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="#">Layanan</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="#">Kebijakan Layanan</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-3 footer-links">
                <h4>Layanan Kami</h4>
                <ul>
                    <li><i class="bi bi-chevron-right"></i> <a href="#">Pengelolaan Usaha</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="#">Pengembangan Produk</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="#">Layanan Masyarakat</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="#">Kemitraan</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12">
                <h4>Ikuti Kami</h4>
                <p>Dapatkan update terbaru tentang program dan aktivitas BUMDes melalui media sosial kami.</p>
                <div class="social-links d-flex">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

        </div>
    </div>


    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">eBumDes</strong> <span> Sindang Kasih</span></p>
        <div class="credits">
        </div>
    </div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="<?= base_url() ?>front-end/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url() ?>front-end/assets/vendor/php-email-form/validate.js"></script>
<script src="<?= base_url() ?>front-end/assets/vendor/aos/aos.js"></script>
<script src="<?= base_url() ?>front-end/assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="<?= base_url() ?>front-end/assets/vendor/swiper/swiper-bundle.min.js"></script>
<script src="<?= base_url() ?>front-end/assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="<?= base_url() ?>front-end/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="<?= base_url() ?>front-end/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

<!-- Main JS File -->
<script src="<?= base_url() ?>front-end/assets/js/main.js"></script>

</body>

</html>