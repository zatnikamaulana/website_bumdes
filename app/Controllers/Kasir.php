<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\TransaksiModel;
use App\Models\DetailTransaksiModel;

class Kasir extends BaseController
{
    protected $produkModel;
    protected $session;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->produkModel = new ProdukModel();
        $this->session = session();
    }

    public function index()
    {
        $keranjang = $this->session->get('cart') ?? [];

        $data = [
            'title' => 'Kasir',
            'produk' => $this->produkModel->findAll(),
            'keranjang' => $keranjang
        ];

        return view('admin/v_kasir', $data);
    }

    public function addToCart()
    {
        $id = $this->request->getPost('id_produk');
        $nama = $this->request->getPost('name');
        $harga = $this->request->getPost('price');

        // Cek stok produk
        $produk = $this->produkModel->find($id);
        
        if (!$produk) {
            return redirect()->to('/kasir')->with('error', 'Produk tidak ditemukan!');
        }

        $cart = $this->session->get('cart') ?? [];

        // Cek qty yang sudah ada di keranjang
        $qtyDiKeranjang = isset($cart[$id]) ? $cart[$id]['qty'] : 0;

        // Validasi stok
        if ($qtyDiKeranjang + 1 > $produk['stok']) {
            return redirect()->to('/kasir')->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $produk['stok']);
        }

        // Tambah ke keranjang
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
            $cart[$id]['subtotal'] = $cart[$id]['qty'] * $cart[$id]['price'];
        } else {
            $cart[$id] = [
                'id' => $id,
                'name' => $nama,
                'qty' => 1,
                'price' => $harga,
                'subtotal' => $harga
            ];
        }

        $this->session->set('cart', $cart);

        return redirect()->to('/kasir')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function remove($id)
    {
        $cart = $this->session->get('cart') ?? [];
        if (isset($cart[$id])) {
            unset($cart[$id]);
            $this->session->set('cart', $cart);
        }

        return redirect()->to('/kasir')->with('success', 'Produk berhasil dihapus!');
    }

    public function checkout()
    {
        $cart = $this->session->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/kasir')->with('error', 'Keranjang kosong!');
        }

        $total = array_sum(array_column($cart, 'subtotal'));

        // Ambil data pembayaran dari form POST
        $uangPelanggan = $this->request->getPost('uang_pelanggan') ?? 0;
        $kembalian = $this->request->getPost('kembalian') ?? 0;

        // Validasi uang pelanggan
        if ($uangPelanggan < $total) {
            return redirect()->to('/kasir')->with('error', 'Uang pelanggan kurang! Minimal Rp ' . number_format($total, 0, ',', '.'));
        }

        $transaksiModel = new TransaksiModel();
        $detailModel = new DetailTransaksiModel();

        $invoice = 'INV' . date('Ymd-His');

        // Mulai database transaction
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Simpan transaksi dengan data pembayaran
            $transaksiModel->insert([
                'invoice' => $invoice,
                'total' => $total,
                'uang_pelanggan' => $uangPelanggan,
                'kembalian' => $kembalian,
                'tanggal' => date('Y-m-d H:i:s'),
                'metode' => 'cash',
                'status' => 'selesai'
            ]);

            $id_transaksi = $transaksiModel->getInsertID();

            // Simpan detail transaksi & kurangi stok
            foreach ($cart as $item) {
                $detailModel->insert([
                    'id_transaksi' => $id_transaksi,
                    'id_produk' => $item['id'],
                    'qty' => $item['qty'],
                    'harga' => $item['price'],
                    'subtotal' => $item['subtotal']
                ]);

                // Kurangi stok produk
                $produk = $this->produkModel->find($item['id']);
                
                if ($produk) {
                    $stokBaru = $produk['stok'] - $item['qty'];
                    
                    if ($stokBaru < 0) {
                        throw new \Exception('Stok ' . $item['name'] . ' tidak mencukupi!');
                    }

                    $this->produkModel->update($item['id'], [
                        'stok' => $stokBaru
                    ]);
                } else {
                    throw new \Exception('Produk ' . $item['name'] . ' tidak ditemukan!');
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Gagal menyimpan transaksi!');
            }

            // Kosongkan cart
            $this->session->remove('cart');

            return redirect()->to('/kasir/invoice/' . $id_transaksi)->with('success', 'Transaksi berhasil!');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->to('/kasir')->with('error', 'Checkout gagal: ' . $e->getMessage());
        }
    }

    public function invoice($id_transaksi)
    {
        $transaksiModel = new TransaksiModel();
        $detailModel = new DetailTransaksiModel();

        $transaksi = $transaksiModel->find($id_transaksi);

        if (!$transaksi) {
            return redirect()->to('/kasir')->with('error', 'Transaksi tidak ditemukan!');
        }

        // Ambil detail dengan join nama produk
        $details = $detailModel->select('tbl_detail_transaksi.*, tbl_produk.nama_produk')
            ->join('tbl_produk', 'tbl_produk.id_produk = tbl_detail_transaksi.id_produk')
            ->where('id_transaksi', $id_transaksi)
            ->findAll();

        $data = [
            'title' => 'Invoice',
            'transaksi' => $transaksi,
            'details' => $details
        ];

        return view('admin/v_invoice', $data);
    }

    // ===== RIWAYAT TRANSAKSI =====
    public function riwayat()
    {
        $transaksiModel = new TransaksiModel();
        
        // Ambil filter dari query string
        $tanggalDari = $this->request->getGet('dari');
        $tanggalSampai = $this->request->getGet('sampai');
        $status = $this->request->getGet('status');
        
        // Query builder
        $builder = $transaksiModel->orderBy('tanggal', 'DESC');
        
        // Filter berdasarkan tanggal
        if ($tanggalDari && $tanggalSampai) {
            $builder->where('DATE(tanggal) >=', $tanggalDari)
                    ->where('DATE(tanggal) <=', $tanggalSampai);
        }
        
        // Filter berdasarkan status
        if ($status) {
            $builder->where('status', $status);
        }
        
        $transaksi = $builder->findAll();
        
        // Hitung statistik
        $totalTransaksi = $transaksiModel->countAll();
        $totalPendapatan = $transaksiModel->selectSum('total')->first()['total'] ?? 0;
        $transaksiHariIni = $transaksiModel->where('DATE(tanggal)', date('Y-m-d'))->countAllResults();
        
        $data = [
            'title' => 'Riwayat Transaksi',
            'transaksi' => $transaksi,
            'totalTransaksi' => $totalTransaksi,
            'totalPendapatan' => $totalPendapatan,
            'transaksiHariIni' => $transaksiHariIni
        ];
        
        return view('admin/v_riwayat', $data);
    }

    // ===== HAPUS TRANSAKSI =====
    public function hapus($id_transaksi)
    {
        $transaksiModel = new TransaksiModel();
        $detailModel = new DetailTransaksiModel();
        
        $transaksi = $transaksiModel->find($id_transaksi);
        
        if (!$transaksi) {
            return redirect()->to('/kasir/riwayat')->with('error', 'Transaksi tidak ditemukan!');
        }
        
        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            // Ambil detail transaksi untuk mengembalikan stok
            $details = $detailModel->where('id_transaksi', $id_transaksi)->findAll();
            
            // Kembalikan stok produk
            foreach ($details as $item) {
                $produk = $this->produkModel->find($item['id_produk']);
                if ($produk) {
                    $stokBaru = $produk['stok'] + $item['qty'];
                    $this->produkModel->update($item['id_produk'], [
                        'stok' => $stokBaru
                    ]);
                }
            }
            
            // Hapus detail transaksi
            $detailModel->where('id_transaksi', $id_transaksi)->delete();
            
            // Hapus transaksi
            $transaksiModel->delete($id_transaksi);
            
            $db->transComplete();
            
            if ($db->transStatus() === false) {
                throw new \Exception('Gagal menghapus transaksi!');
            }
            
            return redirect()->to('/kasir/riwayat')->with('success', 'Transaksi berhasil dihapus dan stok dikembalikan!');
            
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->to('/kasir/riwayat')->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    // ===== CLEAR CART =====
    public function clearCart()
    {
        $this->session->remove('cart');
        return redirect()->to('/kasir')->with('success', 'Keranjang berhasil dikosongkan!');
    }
}