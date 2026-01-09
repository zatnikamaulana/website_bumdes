<?php

namespace App\Models;

use CodeIgniter\Model;

class BeritaModel extends Model
{
    protected $table = 'tbl_berita';
    protected $primaryKey = 'id_berita';

    protected $allowedFields = [
        'judul',
        'slug',
        'isi',
        'foto',
        'tanggal',
        'penulis',
        'id_kategori'
    ];

    protected $useTimestamps = false;
}
