<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table = 'tbl_produk';
    protected $primaryKey = 'id_produk';
    protected $allowedFields = [
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'foto',
        'id_kategori',
        'tanggal_input'
    ];
}
