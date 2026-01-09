<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KASIR BUMDES</title>
    <link rel="icon" href="<?= base_url('back-end/assets/img/logobumdes.png') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

        .pos-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 20px;
            height: calc(100vh - 40px);
        }

        /* Header - DIPERBAIKI */
        .pos-header {
            background: white;
            padding: 20px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            grid-column: 1 / -1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .pos-logo {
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
            margin: 0 0 5px 0;
        }

        .header-title p {
            color: #718096;
            margin: 0;
            font-size: 14px;
        }

        .riwayat-btn {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .riwayat-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(72, 187, 120, 0.4);
        }

        .logout-btn {
            background: linear-gradient(135deg, #cf0f05ff 0%, #cf0f05ff 100%);
            color: white;
            padding: 12px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(213, 7, 7, 0.4);
        }



        /* Products Section */
        .products-section {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .search-box {
            position: relative;
            margin-bottom: 20px;
        }

        .search-box input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            font-size: 15px;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }

        .search-box input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .search-box i {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 15px;
            overflow-y: auto;
            max-height: calc(100vh - 280px);
            padding-right: 10px;
        }

        .products-grid::-webkit-scrollbar {
            width: 6px;
        }

        .products-grid::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .products-grid::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 10px;
        }

        .product-card {
            background: #f8fafc;
            border-radius: 15px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: #667eea;
        }

        .product-card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .product-card h4 {
            font-size: 14px;
            color: #2d3748;
            margin-bottom: 8px;
            font-weight: 600;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-card .price {
            font-size: 16px;
            color: #667eea;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .product-card .stock {
            font-size: 12px;
            color: #718096;
            margin-bottom: 10px;
        }

        .product-card .add-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s;
            width: 100%;
        }

        .product-card .add-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Cart Section */
        .cart-section {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e2e8f0;
        }

        .cart-header h3 {
            font-size: 20px;
            color: #2d3748;
            font-weight: 700;
        }

        .cart-count {
            background: #667eea;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            margin-bottom: 20px;
            max-height: calc(100vh - 450px);
        }

        .cart-items::-webkit-scrollbar {
            width: 6px;
        }

        .cart-items::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .cart-items::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 10px;
        }

        .cart-item {
            background: #f8fafc;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-item-info h5 {
            font-size: 14px;
            color: #2d3748;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .cart-item-info .item-price {
            font-size: 13px;
            color: #667eea;
            font-weight: 600;
        }

        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .qty-badge {
            background: #667eea;
            color: white;
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        .remove-btn {
            background: #fc8181;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .remove-btn:hover {
            background: #f56565;
            transform: scale(1.05);
        }

        .cart-empty {
            text-align: center;
            padding: 40px 20px;
            color: #a0aec0;
        }

        .cart-empty i {
            font-size: 60px;
            margin-bottom: 15px;
            opacity: 0.3;
        }

        .cart-summary {
            border-top: 2px solid #e2e8f0;
            padding-top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 15px;
        }

        .summary-row.total {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid #e2e8f0;
        }

        .summary-row.total .amount {
            color: #667eea;
        }

        .checkout-btn {
            width: 100%;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(72, 187, 120, 0.4);
        }

        .checkout-btn:disabled {
            background: #cbd5e0;
            cursor: not-allowed;
            transform: none;
        }

        /* Payment Input Section */
        .payment-input-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #e2e8f0;
        }

        .payment-input-section label {
            display: block;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .payment-input-section input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
            margin-bottom: 12px;
        }

        .payment-input-section input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .quick-money-buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 20px;
        }

        .quick-btn {
            background: white;
            border: 2px solid #e2e8f0;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            color: #2d3748;
            font-size: 13px;
        }

        .quick-btn:hover {
            border-color: #667eea;
            background: #f8fafc;
            transform: translateY(-2px);
        }

        .payment-summary {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .payment-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 15px;
            color: #2d3748;
        }

        .payment-row:last-child {
            margin-bottom: 0;
        }

        .payment-row.kembalian-row {
            padding-top: 12px;
            border-top: 2px dashed #e2e8f0;
            font-size: 18px;
        }

        .text-blue {
            color: #667eea;
        }

        .text-green {
            color: #48bb78;
        }

        .text-red {
            color: #fc8181;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .pos-container {
                grid-template-columns: 1fr;
                height: auto;
            }

            .cart-section {
                position: sticky;
                bottom: 0;
            }

            .products-grid {
                max-height: 500px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .pos-container {
                gap: 10px;
            }

            .pos-header {
                padding: 15px 20px;
                margin-bottom: 10px;
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }

            .header-left {
                flex-direction: column;
                gap: 10px;
            }

            .header-title h1 {
                font-size: 22px;
            }

            .riwayat-btn {
                width: 100%;
                justify-content: center;
            }

            .products-section,
            .cart-section {
                padding: 20px;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
                gap: 10px;
            }

            .product-card {
                padding: 12px;
            }

            .product-card img {
                height: 100px;
            }

            .quick-money-buttons {
                grid-template-columns: repeat(2, 1fr);
            }

            .payment-row {
                font-size: 14px;
            }

            .payment-row.kembalian-row {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
    <div class="pos-container">
        <!-- Header -->
        <div class="pos-header">
            <div class="header-left">
                <img src="<?= base_url('back-end/assets/img/logobumdes.png') ?>" alt="Logo Bumdes" class="pos-logo">
                <div class="header-title">
                    <h1>KASIR BUMDES</h1>
                    <p>Desa Sindang Kasih</p>
                </div>
            </div>
            <a href="<?= base_url('/kasir/riwayat') ?>" class="riwayat-btn">
                <i class="fas fa-history"></i> Riwayat Transaksi
            </a>

            <a href="<?= base_url('auth/logout') ?>" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>

        </div>

        <!-- Products Section -->
        <div class="products-section">
            <div class="search-box">
                <input type="text" id="searchProduk" placeholder="Cari produk...">
                <i class="fas fa-search"></i>
            </div>

            <div class="products-grid" id="listProduk">
                <?php foreach ($produk as $p): ?>
                    <div class="product-card" data-name="<?= strtolower($p['nama_produk']) ?>">
                        <img src="<?= base_url('uploads/produk/' . $p['foto']) ?>" alt="<?= $p['nama_produk'] ?>">
                        <h4><?= $p['nama_produk'] ?></h4>
                        <div class="price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></div>
                        <div class="stock"><i class="fas fa-box"></i> Stok: <?= $p['stok'] ?></div>
                        <form action="<?= base_url('/kasir/add') ?>" method="POST">
                            <input type="hidden" name="id_produk" value="<?= $p['id_produk'] ?>">
                            <input type="hidden" name="name" value="<?= $p['nama_produk'] ?>">
                            <input type="hidden" name="price" value="<?= $p['harga'] ?>">
                            <button type="submit" class="add-btn">
                                <i class="fas fa-plus"></i> Tambah
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Cart Section -->
        <div class="cart-section">
            <div class="cart-header">
                <h3><i class="fas fa-shopping-cart"></i> Keranjang</h3>
                <span class="cart-count"><?= !empty($keranjang) ? count($keranjang) : 0 ?> Item</span>
            </div>

            <div class="cart-items">
                <?php
                $total = 0;
                if (!empty($keranjang)):
                    foreach ($keranjang as $id => $item):
                        $subtotal = $item['qty'] * $item['price'];
                        $total += $subtotal;
                ?>
                        <div class="cart-item">
                            <div class="cart-item-info">
                                <h5><?= $item['name'] ?></h5>
                                <div class="item-price">Rp <?= number_format($item['price'], 0, ',', '.') ?> × <?= $item['qty'] ?></div>
                            </div>
                            <div class="cart-item-qty">
                                <span class="qty-badge">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                                <a href="<?= base_url('/kasir/remove/' . $id) ?>" class="remove-btn">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php
                    endforeach;
                else:
                    ?>
                    <div class="cart-empty">
                        <i class="fas fa-shopping-basket"></i>
                        <p>Keranjang masih kosong</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="cart-summary">
                <div class="summary-row total">
                    <span>Total Bayar:</span>
                    <span class="amount" id="totalAmount">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>

                <!-- Payment Input Section -->
                <div class="payment-input-section">
                    <label for="customerMoney"><i class="fas fa-money-bill-wave"></i> Uang Pelanggan:</label>
                    <input type="text" id="customerMoney" placeholder="Masukkan jumlah uang..." oninput="calculateChange()">

                    <div class="quick-money-buttons">
                        <button type="button" class="quick-btn" onclick="setQuickAmount(<?= $total ?>)">Pas</button>
                        <button type="button" class="quick-btn" onclick="setQuickAmount(20000)">20K</button>
                        <button type="button" class="quick-btn" onclick="setQuickAmount(50000)">50K</button>
                        <button type="button" class="quick-btn" onclick="setQuickAmount(100000)">100K</button>
                    </div>

                    <div class="payment-summary">
                        <div class="payment-row">
                            <span>Total Belanja:</span>
                            <strong id="displayTotal">Rp <?= number_format($total, 0, ',', '.') ?></strong>
                        </div>
                        <div class="payment-row">
                            <span>Uang Dibayar:</span>
                            <strong id="displayPaid" class="text-blue">Rp 0</strong>
                        </div>
                        <div class="payment-row kembalian-row">
                            <span>Kembalian:</span>
                            <strong id="displayChange" class="text-green">Rp 0</strong>
                        </div>
                    </div>
                </div>

                <form action="<?= base_url('kasir/checkout') ?>" method="POST" id="formCheckout">
                    <input type="hidden" name="uang_pelanggan" id="hiddenCustomerMoney">
                    <input type="hidden" name="kembalian" id="hiddenChange">

                    <button type="submit" class="checkout-btn" id="btnCheckout" <?= empty($keranjang) ? 'disabled' : '' ?>>
                        <i class="fas fa-check-circle"></i> Proses Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const totalBelanja = <?= $total ?>;

        // Search functionality
        document.getElementById('searchProduk').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const products = document.querySelectorAll('.product-card');

            products.forEach(product => {
                const productName = product.getAttribute('data-name');
                if (productName.includes(searchValue)) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        });

        // Add to cart animation
        document.querySelectorAll('.add-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const card = this.closest('.product-card');
                card.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    card.style.transform = 'scale(1)';
                }, 200);
            });
        });

        // Payment Functions
        function formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function setQuickAmount(amount) {
            const input = document.getElementById('customerMoney');
            input.value = formatRupiah(amount);
            calculateChange();
        }

        function calculateChange() {
            const input = document.getElementById('customerMoney');
            let value = input.value.replace(/[^0-9]/g, '');

            // Format input
            if (value) {
                input.value = formatRupiah(parseInt(value));
            }

            const customerMoney = parseInt(value) || 0;
            const change = customerMoney - totalBelanja;

            const displayPaid = document.getElementById('displayPaid');
            const displayChange = document.getElementById('displayChange');
            const btnCheckout = document.getElementById('btnCheckout');

            // Update display uang dibayar
            displayPaid.textContent = formatRupiah(customerMoney);

            if (customerMoney === 0) {
                displayChange.textContent = 'Rp 0';
                displayChange.className = 'text-green';
                btnCheckout.disabled = true;
            } else if (change < 0) {
                displayChange.textContent = formatRupiah(Math.abs(change)) + ' (Kurang)';
                displayChange.className = 'text-red';
                btnCheckout.disabled = true;
            } else {
                displayChange.textContent = formatRupiah(change);
                displayChange.className = 'text-green';
                btnCheckout.disabled = false;

                // Set hidden inputs
                document.getElementById('hiddenCustomerMoney').value = customerMoney;
                document.getElementById('hiddenChange').value = change;
            }
        }

        // Disable checkout if cart is empty
        <?php if (empty($keranjang)): ?>
            document.getElementById('btnCheckout').disabled = true;
        <?php endif; ?>
    </script>
</body>

</html>