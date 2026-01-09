<?= $this->extend('admin/layout/v_template_admin') ?>

<?= $this->section('content') ?>
<style>
    /* Modern Dashboard Styles */
    .main-panel {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e9f2 100%);
        min-height: 100vh;
    }

    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        animation: slideDown 0.5s ease-out;
    }

    .page-header h4 {
        color: white;
        font-weight: 700;
        font-size: 32px;
        margin: 0;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    }

    .breadcrumbs {
        background: rgba(255, 255, 255, 0.2);
        padding: 10px 20px;
        border-radius: 50px;
        backdrop-filter: blur(10px);
        margin-top: 15px;
    }

    .breadcrumbs li {
        color: white;
    }

    .breadcrumbs a {
        color: white;
        opacity: 0.9;
    }

    /* Modern Card Styles */
    .card-stats {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        background: white;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        animation: fadeInUp 0.6s ease-out;
        animation-fill-mode: both;
    }

    .card-stats:nth-child(1) {
        animation-delay: 0.1s;
    }

    .card-stats:nth-child(2) {
        animation-delay: 0.2s;
    }

    .card-stats:nth-child(3) {
        animation-delay: 0.3s;
    }

    .card-stats::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .card-stats:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .card-stats:hover::before {
        opacity: 1;
    }

    .card-stats .card-body {
        padding: 30px;
        position: relative;
        z-index: 1;
    }

    /* Icon Styles */
    .col-icon {
        position: relative;
    }

    .icon-big {
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        position: relative;
        transition: all 0.4s ease;
    }

    .card-stats:hover .icon-big {
        transform: rotate(360deg) scale(1.1);
    }

    .icon-big i {
        font-size: 40px;
        position: relative;
        z-index: 2;
    }

    /* Primary Icon - Berita */
    .text-primary-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .icon-big.bg-primary-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
    }

    .icon-big.bg-primary-gradient i {
        color: white;
    }

    /* Success Icon - Produk */
    .icon-big.bg-success-gradient {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        box-shadow: 0 10px 25px rgba(17, 153, 142, 0.4);
    }

    .icon-big.bg-success-gradient i {
        color: white;
    }

    /* Danger Icon - Galeri */
    .icon-big.bg-danger-gradient {
        background: linear-gradient(135deg, #ee0979 0%, #ff6a00 100%);
        box-shadow: 0 10px 25px rgba(238, 9, 121, 0.4);
    }

    .icon-big.bg-danger-gradient i {
        color: white;
    }

    /* Text Styles */
    .card-category {
        font-size: 14px;
        color: #8898aa;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }

    .card-title {
        font-size: 36px;
        font-weight: 800;
        color: #32325d;
        margin: 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header h4 {
            font-size: 24px;
        }

        .card-title {
            font-size: 28px;
        }

        .icon-big {
            width: 60px;
            height: 60px;
        }

        .icon-big i {
            font-size: 30px;
        }
    }

    /* Additional Stats Badge */
    .stats-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 10px rgba(102, 126, 234, 0.3);
    }
</style>

<div class="main-panel">
    <div class="content">
        <div class="page-inner">

            <div class="page-header">
                <h4 class="page-title">📊 Dashboard</h4>
                <ul class="breadcrumbs">
                    <li class="nav-home">
                        <a href="#">
                            <i class="flaticon-home"></i>
                        </a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Dashboard</a>
                    </li>
                </ul>
            </div>

            <div class="row">

                <!-- TOTAL BERITA -->
                <div class="col-md-4">
                    <div class="card card-stats card-round">
                        <span class="stats-badge">Active</span>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center bg-primary-gradient">
                                        <i class="flaticon-shapes-1"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ml-3">
                                    <div class="numbers">
                                        <p class="card-category">Total Berita</p>
                                        <h4 class="card-title"><?= $total_berita ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TOTAL PRODUK -->
                <div class="col-md-4">
                    <div class="card card-stats card-round">
                        <span class="stats-badge">Active</span>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center bg-success-gradient">
                                        <i class="flaticon-box"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ml-3">
                                    <div class="numbers">
                                        <p class="card-category">Total Produk</p>
                                        <h4 class="card-title"><?= $total_produk ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TOTAL GALERI -->
                <div class="col-md-4">
                    <div class="card card-stats card-round">
                        <span class="stats-badge">Active</span>
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-icon">
                                    <div class="icon-big text-center bg-danger-gradient">
                                        <i class="flaticon-picture"></i>
                                    </div>
                                </div>
                                <div class="col col-stats ml-3">
                                    <div class="numbers">
                                        <p class="card-category">Total Galeri</p>
                                        <h4 class="card-title"><?= $total_galeri ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- row -->

        </div>
    </div>
</div>
<?= $this->endSection() ?>