<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?= $transaksi['invoice'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- PASTIKAN KEDUA SCRIPT INI ADA DI SINI -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <style>
        /* ... (SEMUA STYLE ANDA TETAP SAMA DI SINI) ... */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        /* Header Invoice */
        .invoice-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .invoice-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .invoice-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .invoice-header-content {
            position: relative;
            z-index: 1;
        }

        .company-info {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .company-name h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 5px;
            letter-spacing: -0.5px;
        }

        .company-name p {
            font-size: 14px;
            opacity: 0.9;
        }

        .invoice-badge {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 15px 25px;
            border-radius: 15px;
            text-align: right;
        }

        .invoice-badge .label {
            font-size: 12px;
            opacity: 0.8;
            margin-bottom: 5px;
        }

        .invoice-badge .number {
            font-size: 24px;
            font-weight: 700;
        }

        .invoice-meta {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .meta-item {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 15px;
            border-radius: 12px;
        }

        .meta-item .label {
            font-size: 12px;
            opacity: 0.8;
            margin-bottom: 5px;
        }

        .meta-item .value {
            font-size: 16px;
            font-weight: 600;
        }

        /* Invoice Body */
        .invoice-body {
            padding: 40px;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .status-badge.success {
            background: #d4edda;
            color: #155724;
        }

        .status-badge.pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-badge.failed {
            background: #f8d7da;
            color: #721c24;
        }

        /* Table */
        .invoice-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 30px;
            overflow: hidden;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .invoice-table thead {
            background: #f8fafc;
        }

        .invoice-table th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            color: #2d3748;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .invoice-table th:last-child {
            text-align: right;
        }

        .invoice-table td {
            padding: 18px 20px;
            border-top: 1px solid #e2e8f0;
            color: #4a5568;
        }

        .invoice-table td:last-child {
            text-align: right;
            font-weight: 600;
            color: #2d3748;
        }

        .invoice-table tbody tr {
            transition: all 0.3s;
        }

        .invoice-table tbody tr:hover {
            background: #f8fafc;
        }

        .product-name {
            font-weight: 600;
            color: #2d3748;
        }

        .qty-badge {
            display: inline-block;
            background: #edf2f7;
            color: #4a5568;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }

        /* Summary */
        .invoice-summary {
            background: #f8fafc;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 15px;
            color: #4a5568;
        }

        .summary-row:last-child {
            margin-bottom: 0;
        }

        .summary-row.total {
            font-size: 24px;
            color: #2d3748;
            font-weight: 700;
            padding-top: 20px;
            border-top: 2px solid #cbd5e0;
            margin-top: 10px;
        }

        .summary-row.total .amount {
            color: #667eea;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
            padding: 15px;
            background: white;
            border-radius: 10px;
        }

        .payment-method i {
            font-size: 24px;
            color: #667eea;
        }

        .payment-method .info {
            flex: 1;
        }

        .payment-method .label {
            font-size: 12px;
            color: #718096;
            margin-bottom: 3px;
        }

        .payment-method .value {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
        }

        /* Action Buttons */
        .invoice-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(72, 187, 120, 0.4);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: #4a5568;
        }

        .btn-secondary:hover {
            background: #cbd5e0;
            transform: translateY(-2px);
        }

        /* Footer */
        .invoice-footer {
            text-align: center;
            padding: 30px 40px;
            background: #f8fafc;
            color: #718096;
            font-size: 14px;
            border-top: 1px solid #e2e8f0;
        }

        .invoice-footer p {
            margin-bottom: 10px;
        }

        .invoice-footer .thank-you {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .invoice-container {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
            }

            .invoice-actions {
                display: none;
            }

            .invoice-header::before,
            .invoice-header::after {
                display: none;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .invoice-header {
                padding: 30px 20px;
            }

            .company-info {
                flex-direction: column;
                gap: 20px;
            }

            .invoice-badge {
                text-align: left;
            }

            .company-name h1 {
                font-size: 24px;
            }

            .invoice-meta {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .invoice-body {
                padding: 25px 20px;
            }

            .invoice-table {
                font-size: 13px;
            }

            .invoice-table th,
            .invoice-table td {
                padding: 12px 10px;
            }

            .invoice-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .summary-row.total {
                font-size: 20px;
            }
        }

        /* Animation */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .invoice-container {
            animation: slideUp 0.5s ease-out;
        }

        .company-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 28px;
            font-weight: bold;
        }

        .company-logo {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }
    </style>
</head>

<body>
    <div class="invoice-container" id="invoice-content">
        <div class="invoice-header">
            <div class="invoice-header-content">
                <div class="company-info">
                    <div class="company-name">
                        <h1 class="company-title">
                            <img src="<?= base_url('back-end/assets/img/logobumdes.png') ?>" alt="Logo" class="company-logo">
                            BUMDes SINKAS
                        </h1>
                        <p>Desa Sindang Kasih, Kec. Ranomeeto Barat., Kabupaten Konawe Selatan, Sulawesi Tenggara 93871</p>
                        <p>Telp: (021) 1234-5678 | Email: bumdessindangkasih@gmail.com</p>
                    </div>
                    <div class="invoice-badge">
                        <div class="label">INVOICE</div>
                        <div class="number">#<?= $transaksi['invoice'] ?></div>
                    </div>
                </div>

                <div class="invoice-meta">
                    <div class="meta-item">
                        <div class="label"><i class="far fa-calendar"></i> Tanggal</div>
                        <div class="value"><?= date('d/m/Y', strtotime($transaksi['tanggal'])) ?></div>
                    </div>
                    <div class="meta-item">
                        <div class="label"><i class="far fa-clock"></i> Waktu</div>
                        <div class="value"><?= date('H:i:s', strtotime($transaksi['tanggal'])) ?></div>
                    </div>
                    <div class="meta-item">
                        <div class="label"><i class="fas fa-user"></i> Kasir</div>
                        <div class="value">Admin</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="invoice-body">
            <span class="status-badge <?= $transaksi['status'] == 'success' ? 'success' : ($transaksi['status'] == 'pending' ? 'pending' : 'failed') ?>">
                <i class="fas fa-check-circle"></i> <?= ucfirst($transaksi['status']) ?>
            </span>

            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Harga</th>
                        <th style="text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $item): ?>
                        <tr>
                            <td class="product-name"><?= $item['nama_produk'] ?></td>
                            <td style="text-align: center;">
                                <span class="qty-badge"><?= $item['qty'] ?></span>
                            </td>
                            <td style="text-align: right;">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                            <td style="text-align: right;">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="invoice-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></span>
                </div>
                <div class="summary-row">
                    <span>Pajak (0%):</span>
                    <span>Rp 0</span>
                </div>
                <div class="summary-row">
                    <span>Diskon:</span>
                    <span>Rp 0</span>
                </div>
                <div class="summary-row total">
                    <span>Total Bayar:</span>
                    <span class="amount">Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></span>
                </div>

                <div class="payment-method">
                    <i class="fas fa-<?= $transaksi['metode'] == 'cash' ? 'money-bill-wave' : 'credit-card' ?>"></i>
                    <div class="info">
                        <div class="label">Metode Pembayaran</div>
                        <div class="value"><?= ucfirst($transaksi['metode']) ?></div>
                    </div>
                </div>
            </div>

            <div class="invoice-actions">
                <a href="<?= base_url('/kasir') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Kasir
                </a>
                <button onclick="window.print();" class="btn btn-success">
                    <i class="fas fa-print"></i> Cetak Invoice
                </button>
                <button onclick="downloadPDF()" class="btn btn-primary">
                    <i class="fas fa-download"></i> Download PDF
                </button>
            </div>
        </div>

        <div class="invoice-footer">
            <p class="thank-you">Terima Kasih Atas Pembelian Anda!</p>
            <p>Invoice ini dibuat secara otomatis dan sah tanpa tanda tangan</p>
            <p>Untuk pertanyaan, hubungi customer service kami</p>
        </div>
    </div>

    <script>
        // Fungsi untuk mengunduh PDF
        function downloadPDF() {
            // 1. Berikan umpan balik visual: nonaktifkan tombol dan tampilkan indikator loading
            const downloadBtn = event.target.closest('button'); // Cari tombol induk
            const originalBtnText = downloadBtn.innerHTML;
            downloadBtn.disabled = true;
            downloadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat PDF...';

            // Periksa apakah library yang dibutuhkan sudah terload
            if (typeof html2canvas === 'undefined' || typeof window.jspdf === 'undefined') {
                alert('Library PDF tidak dapat dimuat. Silakan periksa koneksi internet Anda.');
                // Kembalikan tombol ke keadaan semula
                downloadBtn.disabled = false;
                downloadBtn.innerHTML = originalBtnText;
                return;
            }

            const {
                jsPDF
            } = window.jspdf;
            const originalElement = document.getElementById('invoice-content');

            // 2. Buat salinan (clone) elemen invoice untuk di-render. Ini mencegah perubahan pada tampilan asli.
            const clonedElement = originalElement.cloneNode(true);
            clonedElement.id = 'invoice-clone-for-pdf'; // Beri ID unik

            // 3. Terapkan gaya hitam-putih secara paksa ke clone. Ini lebih andal daripada filter CSS.
            const style = document.createElement('style');
            style.innerHTML = `
            #invoice-clone-for-pdf {
                width: ${originalElement.offsetWidth}px; /* Gunakan lebar asli */
            }
            #invoice-clone-for-pdf * {
                background-color: #ffffff !important;
                background: #ffffff !important;
                color: #000000 !important;
                border-color: #cccccc !important;
                box-shadow: none !important;
                text-shadow: none !important;
            }
            #invoice-clone-for-pdf .invoice-header {
                background: #ffffff !important;
                color: #000000 !important;
            }
            #invoice-clone-for-pdf .invoice-header::before,
            #invoice-clone-for-pdf .invoice-header::after {
                display: none !important;
            }
            #invoice-clone-for-pdf .invoice-actions {
                display: none !important; /* Sembunyikan tombol aksi */
            }
            #invoice-clone-for-pdf .company-logo {
                -webkit-filter: grayscale(100%) !important; /* Untuk browser Webkit */
                filter: grayscale(100%) !important; /* Standar */
            }
            #invoice-clone-for-pdf .status-badge.success {
                background: #ffffff !important;
                border: 1px solid #cccccc !important;
                color: #000000 !important;
            }
        `;
            clonedElement.appendChild(style);

            // 4. Posisikan clone di luar layar agar tidak terlihat
            clonedElement.style.position = 'absolute';
            clonedElement.style.left = '-9999px';
            clonedElement.style.top = '0';
            document.body.appendChild(clonedElement);

            // 5. Tangkap gambar dengan html2canvas menggunakan skala tinggi untuk kualitas terbaik
            html2canvas(clonedElement, {
                scale: 3, // Skala tinggi untuk mencegah teks buram
                useCORS: true, // Izinkan gambar dari domain lain (logo)
                backgroundColor: '#ffffff',
                width: clonedElement.scrollWidth,
                height: clonedElement.scrollHeight
            }).then(canvas => {
                // 6. Buat PDF dari gambar yang telah ditangkap
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF('p', 'mm', 'a4');
                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = pdf.internal.pageSize.getHeight();

                const imgWidth = canvas.width;
                const imgHeight = canvas.height;

                // Hitung rasio agar gambar pas dengan lebar PDF
                const ratio = pdfWidth / imgWidth;
                const imgHeightScaled = imgHeight * ratio;

                let heightLeft = imgHeightScaled;


                pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, imgHeightScaled);
                heightLeft -= pdfHeight;


                while (heightLeft > 0) {
                    const position = -heightLeft;
                    pdf.addPage();
                    pdf.addImage(imgData, 'PNG', 0, position, pdfWidth, imgHeightScaled);
                    heightLeft -= pdfHeight;
                }

                pdf.save('Invoice_<?= $transaksi['invoice'] ?>.pdf');

            }).catch(error => {
                console.error('Gagal membuat PDF:', error);
                alert('Terjadi kesalahan saat membuat PDF. Silakan coba lagi.');
            }).finally(() => {
                // 7. Bersihkan: Hapus clone dan kembalikan tombol ke keadaan semula
                document.body.removeChild(clonedElement);
                downloadBtn.disabled = false;
                downloadBtn.innerHTML = originalBtnText;
            });
        }

        // Fungsi untuk optimasi pencetakan
        window.onbeforeprint = function() {
            document.body.style.background = 'white';
        };

        window.onafterprint = function() {
            document.body.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
        };

        // Animasi saat halaman dimuat
        window.addEventListener('load', function() {
            const container = document.querySelector('.invoice-container');
            container.style.opacity = '0';
            setTimeout(function() {
                container.style.transition = 'opacity 0.5s ease-in-out';
                container.style.opacity = '1';
            }, 100);
        });
    </script>
</body>

</html>