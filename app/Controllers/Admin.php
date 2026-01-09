<?php

namespace App\Controllers;

use App\Models\BeritaModel;
use App\Models\ProdukModel;
use App\Models\GaleriModel;

class Admin extends BaseController
{
    protected $beritaModel, $produkModel;

    public function __construct()
    {
        $this->beritaModel = new BeritaModel();
        $this->produkModel = new ProdukModel();
        $this->galeriModel = new GaleriModel();
    }


    public function index()
    {
        $beritaModel = new BeritaModel();
        $produkModel = new ProdukModel();
        $galeriModel = new GaleriModel();

        $data = [
            'title2' => 'Admin | BumDes',
            'total_berita' => $beritaModel->countAll(),
            'total_produk' => $produkModel->countAll(),
            'total_galeri' => $galeriModel->countAll(),
        ];

        return view('admin/v_dashboard', $data);
    }



    public function berita()
    {
        return view('admin/v_berita', [
            'title'  => 'Data Berita',
            'title2'  => 'Admin | BumDes',
            'berita' => $this->beritaModel->findAll()
        ]);
    }

    public function save()
    {
        $fileFoto = $this->request->getFile('foto');
        $namaFile = $fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()
            ? $fileFoto->getRandomName()
            : 'default.png';

        if ($namaFile !== 'default.png') {
            $fileFoto->move('uploads/berita', $namaFile);
        }

        $slug = url_title($this->request->getPost('judul'), '-', true);

        $this->beritaModel->save([
            'judul'        => $this->request->getPost('judul'),
            'slug'         => $slug,
            'isi'          => $this->request->getPost('isi'),
            'foto'         => $namaFile,
            'tanggal'      => date('Y-m-d'),
            'penulis'      => session()->get('username') ?? 'Admin',
            'id_kategori'  => $this->request->getPost('id_kategori'),
        ]);

        return redirect()->to('/admin/berita')->with('success', 'Berita berhasil ditambahkan!');
    }

    public function update($id)
    {
        $fileFoto = $this->request->getFile('foto');
        $slug = url_title($this->request->getPost('judul'), '-', true);

        $data = [
            'judul'        => $this->request->getPost('judul'),
            'slug'         => $slug,
            'isi'          => $this->request->getPost('isi'),
            'tanggal'      => date('Y-m-d'),
            'penulis'      => session()->get('username') ?? 'Admin',
            'id_kategori'  => $this->request->getPost('id_kategori'),
        ];

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFile = $fileFoto->getRandomName();
            $fileFoto->move('uploads/berita', $namaFile);
            $data['foto'] = $namaFile;
        }

        $this->beritaModel->update($id, $data);

        return redirect()->to('/admin/berita')->with('success', 'Berita berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->beritaModel->delete($id);
        return redirect()->to('/admin/berita')->with('success', 'Berita berhasil dihapus!');
    }


    /* =============================
   PRODUK CRUD
============================== */

    public function produk()
    {
        return view('admin/v_produk', [
            'title'  => 'Data Produk',
            'title2'  => 'Admin | BumDes',
            'produk' => $this->produkModel->findAll()
        ]);
    }

    public function produkSave()
    {
        $fileFoto = $this->request->getFile('foto');
        $namaFile = $fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()
            ? $fileFoto->getRandomName()
            : 'default.png';

        if ($namaFile !== 'default.png') {
            $fileFoto->move('uploads/produk', $namaFile);
        }

        $this->produkModel->save([
            'nama_produk'   => $this->request->getPost('nama_produk'),
            'harga'         => $this->request->getPost('harga'),
            'stok'          => $this->request->getPost('stok'),
            'id_kategori'   => $this->request->getPost('id_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'foto'          => $namaFile,
            // 'tanggal_input' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/admin/produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function produkUpdate($id)
    {
        $fileFoto = $this->request->getFile('foto');

        $data = [
            'nama_produk'  => $this->request->getPost('nama_produk'),
            'harga'        => $this->request->getPost('harga'),
            'stok'         => $this->request->getPost('stok'),
            'id_kategori'  => $this->request->getPost('id_kategori'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
        ];

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFile = $fileFoto->getRandomName();
            $fileFoto->move('uploads/produk', $namaFile);
            $data['foto'] = $namaFile;
        }

        $this->produkModel->update($id, $data);

        return redirect()->to('/admin/produk')->with('success', 'Produk berhasil diperbarui!');
    }

    public function produkDelete($id)
    {
        $this->produkModel->delete($id);
        return redirect()->to('/admin/produk')->with('success', 'Produk berhasil dihapus!');
    }




    /* =============================
     GALERI CRUD
===============================*/

    public function galeri()
    {
        return view('admin/v_galeri', [
            'title'  => 'Data Galeri',
            'galeri' => $this->galeriModel->findAll()
        ]);
    }

    public function galeriSave()
    {
        $fileFoto = $this->request->getFile('foto');
        $namaFile = 'default.png';

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFile = $fileFoto->getRandomName();
            $fileFoto->move('uploads/galeri', $namaFile);
        }

        $this->galeriModel->save([
            'judul'   => $this->request->getPost('judul'),
            'foto'    => $namaFile,
            'tanggal' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/admin/galeri')->with('success', 'Galeri berhasil ditambahkan!');
    }

    public function galeriUpdate($id)
    {
        $fileFoto = $this->request->getFile('foto');

        $data = [
            'judul' => $this->request->getPost('judul')
        ];

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFile = $fileFoto->getRandomName();
            $fileFoto->move('uploads/galeri', $namaFile);
            $data['foto'] = $namaFile;
        }

        $this->galeriModel->update($id, $data);

        return redirect()->to('/admin/galeri')->with('success', 'Galeri berhasil diperbarui!');
    }

    public function galeriDelete($id)
    {
        $this->galeriModel->delete($id);
        return redirect()->to('/admin/galeri')->with('success', 'Galeri berhasil dihapus!');
    }
}
