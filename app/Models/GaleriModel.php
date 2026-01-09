<?php

namespace App\Models;

use CodeIgniter\Model;

class GaleriModel extends Model
{
    protected $table      = 'tbl_galeri';
    protected $primaryKey = 'id_galeri';

    protected $allowedFields = [
        'judul',
        'foto',
        'tanggal'
    ];
}
