<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Home extends BaseController
{
    public function index()
    {
        $produkModel = new ProdukModel();

        $data = [
            'tittle' => 'BumDes | SindangKasih',
            'produk' => $produkModel->orderBy('id_produk', 'DESC')->findAll()
        ];

        return view('v_home', $data);
    }
}
