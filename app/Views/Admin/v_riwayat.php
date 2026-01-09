<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - KASIR BUMDES</title>
    <link rel="icon" href="<?= base_url('back-end/assets/img/logobumdes.png') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header */
        .page-header {
            background: white;
            padding: 25px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
        }

        .header-title h1 {
            font-size: 28px;
            color: #2d3748;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .header-title p {
            color: #718096;
            font-size: 14px;
        }

        .back-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        /* Filters */
        .filters {
            background: white;
            padding: 20px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-item {
            flex: 1;
            min-width: 200px;
        }

        .filter-item label {
            display: block;
            font-size: 13px;
            color: #718096;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .filter-item input,
        .filter-item select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: all 0.3s;
        }

        .filter-item input:focus,
        .filter-item select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .filter-btn {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 23px;
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(72, 187, 120, 0.4);
        }

        /* Statistics Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .stat-card.blue::before {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-card.green::before {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        }

        .stat-card.orange::before {
            background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .stat-card.blue .stat-icon {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .stat-card.green .stat-icon {
            background: rgba(72, 187, 120, 0.1);
            color: #48bb78;
        }

        .stat-card.orange .stat-icon {
            background: rgba(237, 137, 54, 0.1);
            color: #ed8936;
        }

        .stat-label {
            font-size: 13px;
            color: #718096;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .stat-value {
            font-size: 28px;
            color: #2d3748;
            font-weight: 700;
        }

        /* Transaction Table */
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .table-header h2 {
            font-size: 22px;
            color: #2d3748;
            font-weight: 700;
        }

        .table-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 10px 20px;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            color: #4a5568;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .action-btn:hover {
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-2px);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        thead {
            background: #f8fafc;
        }

        th {
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            color: #2d3748;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 18px 20px;
            border-bottom: 1px solid #e2e8f0;
            color: #4a5568;
            font-size: 14px;
        }

        tbody tr {
            transition: all 0.3s;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .invoice-number {
            font-weight: 600;
            color: #667eea;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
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

        .action-icons {
            display: flex;
            gap: 10px;
        }

        .icon-btn {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            text-decoration: none;
        }

        .icon-btn.view {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .icon-btn.print {
            background: rgba(72, 187, 120, 0.1);
            color: #48bb78;
        }

        .icon-btn.delete {
            background: rgba(252, 129, 129, 0.1);
            color: #fc8181;
        }

        .icon-btn:hover {
            transform: scale(1.1);
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
        }

        .page-btn {
            padding: 10px 18px;
            border: 2px solid #e2e8f0;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            color: #4a5568;
            transition: all 0.3s;
        }

        .page-btn:hover {
            border-color: #667eea;
            color: #667eea;
        }

        .page-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #a0aec0;
        }

        .empty-state i {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #4a5568;
        }

        .empty-state p {
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .page-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .header-left {
                flex-direction: column;
            }

            .filters {
                flex-direction: column;
            }

            .filter-item {
                width: 100%;
            }

            .filter-btn {
                width: 100%;
                margin-top: 10px;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .table-container {
                overflow-x: auto;
                padding: 20px 15px;
            }

            table {
                min-width: 800px;
            }

            .table-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .table-actions {
                width: 100%;
            }

            .action-btn {
                flex: 1;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <div class="header-left">
                <img src="<?= base_url('back-end/assets/img/logobumdes.png') ?>" alt="Logo Bumdes" class="logo">
                <div class="header-title">
                    <h1><i class="fas fa-history"></i> Riwayat Transaksi</h1>
                    <p>Daftar semua transaksi penjualan</p>
                </div>
            </div>
            <a href="<?= base_url('/kasir') ?>" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Kasir
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-container">
            <div class="stat-card blue">
                <div class="stat-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-value"><?= $totalTransaksi ?></div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-label">Total Pendapatan</div>
                <div class="stat-value">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
            </div>
            <div class="stat-card orange">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="stat-label">Transaksi Hari Ini</div>
                <div class="stat-value"><?= $transaksiHariIni ?></div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters">
            <div class="filter-item">
                <label><i class="fas fa-calendar"></i> Dari Tanggal</label>
                <input type="date" id="tanggalDari" name="tanggal_dari">
            </div>
            <div class="filter-item">
                <label><i class="fas fa-calendar"></i> Sampai Tanggal</label>
                <input type="date" id="tanggalSampai" name="tanggal_sampai">
            </div>
            <div class="filter-item">
                <label><i class="fas fa-filter"></i> Status</label>
                <select id="filterStatus" name="status">
                    <option value="">Semua Status</option>
                    <option value="selesai">Selesai</option>
                    <option value="pending">Pending</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>
            <button class="filter-btn" onclick="filterTransaksi()">
                <i class="fas fa-search"></i> Filter
            </button>
        </div>

        <!-- Transaction Table -->
        <div class="table-container">
            <div class="table-header">
                <h2>Daftar Transaksi</h2>
                <div class="table-actions">
                    <button class="action-btn" onclick="exportExcel()">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </button>
                    <button class="action-btn" onclick="printReport()">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>
                </div>
            </div>

            <?php if (!empty($transaksi)): ?>
                <table id="transaksiTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($transaksi as $t):
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="invoice-number"><?= $t['invoice'] ?></span></td>
                                <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?></td>
                                <td><strong>Rp <?= number_format($t['total'], 0, ',', '.') ?></strong></td>
                                <td><?= ucfirst($t['metode']) ?></td>
                                <td>
                                    <span class="status-badge <?= $t['status'] == 'selesai' ? 'success' : ($t['status'] == 'pending' ? 'pending' : 'failed') ?>">
                                        <?= ucfirst($t['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-icons">
                                        <a href="<?= base_url('/kasir/invoice/' . $t['id_transaksi']) ?>" class="icon-btn view" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button class="icon-btn print" onclick="printInvoice(<?= $t['id_transaksi'] ?>)" title="Cetak">
                                            <i class="fas fa-print"></i>
                                        </button>
                                        <button class="icon-btn delete" onclick="hapusTransaksi(<?= $t['id_transaksi'] ?>)" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="pagination">
                    <button class="page-btn"><i class="fas fa-chevron-left"></i></button>
                    <button class="page-btn active">1</button>
                    <button class="page-btn">2</button>
                    <button class="page-btn">3</button>
                    <button class="page-btn"><i class="fas fa-chevron-right"></i></button>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>Belum Ada Transaksi</h3>
                    <p>Transaksi akan muncul di sini setelah proses checkout</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Filter Transaksi
        function filterTransaksi() {
            const tanggalDari = document.getElementById('tanggalDari').value;
            const tanggalSampai = document.getElementById('tanggalSampai').value;
            const status = document.getElementById('filterStatus').value;

            let url = '<?= base_url('/kasir/riwayat') ?>?';

            if (tanggalDari) url += 'dari=' + tanggalDari + '&';
            if (tanggalSampai) url += 'sampai=' + tanggalSampai + '&';
            if (status) url += 'status=' + status;

            window.location.href = url;
        }

        // Print Invoice
        function printInvoice(id) {
            window.open('<?= base_url('/kasir/invoice/') ?>' + id, '_blank');
        }

        // Hapus Transaksi
        function hapusTransaksi(id) {
            if (confirm('Yakin ingin menghapus transaksi ini?')) {
                window.location.href = '<?= base_url('/kasir/hapus/') ?>' + id;
            }
        }

        // Export Excel
        function exportExcel() {
            alert('Fitur export Excel akan segera tersedia!');
        }

        // Print Report
        function printReport() {
            window.print();
        }

        // Set default date to today
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggalSampai').value = today;
        });
    </script>
</body>

</html>