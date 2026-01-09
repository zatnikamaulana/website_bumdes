<?= $this->extend('admin/layout/v_template_admin') ?>



<?= $this->Section('content') ?>
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title">Data Produk</h4>
                <ul class="breadcrumbs">
                    <li class="nav-home">
                        <a href="<?= base_url("admin/dashboard") ?>">
                            <i class="flaticon-home"></i>
                        </a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url("admin/produk") ?>">Data Produk</a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">Daftar Produk</h4>
                                <button class="btn btn-primary btn-round ml-auto" data-toggle="modal" data-target="#addRowModal">
                                    <i class="fa fa-plus"></i> Tambah Produk
                                </button>
                            </div>
                        </div>

                        <div class="card-body">

                            <!-- MODAL TAMBAH -->
                            <div class="modal fade" id="addRowModal" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">

                                        <div class="modal-header no-bd">
                                            <h5 class="modal-title">Tambah Produk</h5>
                                            <button type="button" class="close" data-dismiss="modal">×</button>
                                        </div>

                                        <form action="<?= base_url('/admin/produk/save') ?>" method="POST" enctype="multipart/form-data">
                                            <div class="modal-body">

                                                <div class="form-group">
                                                    <label>Nama Produk</label>
                                                    <input name="nama_produk" class="form-control" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Harga</label>
                                                    <input type="number" name="harga" class="form-control" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Stok</label>
                                                    <input type="number" name="stok" class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label>Kategori</label>
                                                    <input name="id_kategori" class="form-control" placeholder="Masukkan ID kategori">
                                                </div>

                                                <div class="form-group">
                                                    <label>Foto</label>
                                                    <input type="file" name="foto" class="form-control">
                                                </div>

                                                <div class="form-group">
                                                    <label>Deskripsi</label>
                                                    <textarea name="deskripsi" class="form-control" rows="4"></textarea>
                                                </div>

                                            </div>

                                            <div class="modal-footer no-bd">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                            <!-- TABLE -->
                            <div class="table-responsive">
                                <table class="display table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Foto</th>
                                            <th>Nama Produk</th>
                                            <th>Harga</th>
                                            <th>Stok</th>
                                            <th>ID Kategori</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($produk as $p): ?>
                                            <tr>
                                                <td>
                                                    <img src="<?= base_url('uploads/produk/' . ($p['foto'] ?? 'default.png')) ?>" width="60">
                                                </td>
                                                <td><?= $p['nama_produk'] ?></td>
                                                <td><?= number_format($p['harga'], 0, ',', '.') ?></td>
                                                <td><?= $p['stok'] ?></td>
                                                <td><?= $p['id_kategori'] ?></td>
                                                <td>
                                                    <div class="form-button-action">

                                                        <!-- EDIT -->
                                                        <button class="btn btn-link btn-primary btn-lg" data-toggle="modal"
                                                            data-target="#edit<?= $p['id_produk'] ?>">
                                                            <i class="fa fa-edit"></i>
                                                        </button>

                                                        <!-- DELETE -->
                                                        <a onclick="return confirm('Hapus produk ini?')"
                                                            href="<?= base_url('/admin/produk/delete/' . $p['id_produk']) ?>"
                                                            class="btn btn-link btn-danger">
                                                            <i class="fa fa-times"></i>
                                                        </a>

                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- MODAL EDIT -->
                                            <div class="modal fade" id="edit<?= $p['id_produk'] ?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">

                                                        <div class="modal-header no-bd">
                                                            <h5 class="modal-title">Edit Produk</h5>
                                                            <button type="button" class="close" data-dismiss="modal">×</button>
                                                        </div>

                                                        <form action="<?= base_url('/admin/produk/update/' . $p['id_produk']) ?>" method="POST" enctype="multipart/form-data">
                                                            <div class="modal-body">

                                                                <div class="form-group">
                                                                    <label>Nama Produk</label>
                                                                    <input name="nama_produk" class="form-control" value="<?= $p['nama_produk'] ?>">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Harga</label>
                                                                    <input type="number" name="harga" class="form-control" value="<?= $p['harga'] ?>">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Stok</label>
                                                                    <input type="number" name="stok" class="form-control" value="<?= $p['stok'] ?>">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>ID Kategori</label>
                                                                    <input name="id_kategori" class="form-control" value="<?= $p['id_kategori'] ?>">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Foto Baru (opsional)</label>
                                                                    <input type="file" name="foto" class="form-control">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Deskripsi</label>
                                                                    <textarea name="deskripsi" class="form-control" rows="4"><?= $p['deskripsi'] ?></textarea>
                                                                </div>

                                                            </div>

                                                            <div class="modal-footer no-bd">
                                                                <button type="submit" class="btn btn-primary">Update</button>
                                                                <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                                                            </div>

                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
<?= $this->endSection('') ?>