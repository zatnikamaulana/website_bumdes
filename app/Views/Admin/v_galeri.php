<?= $this->extend('admin/layout/v_template_admin') ?>



<?= $this->Section('content') ?>
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title">Data Galeri</h4>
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
                        <a href="<?= base_url("admin/galeri") ?>">Data Galeri</a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                </ul>
            </div>
            <div class="card">
                <div class="card-header d-flex">
                    <h4 class="card-title">Galeri Foto</h4>
                    <button class="btn btn-primary btn-round ml-auto" data-toggle="modal" data-target="#addGaleri">
                        <i class="fa fa-plus"></i> Tambah Foto
                    </button>
                </div>

                <div class="card-body">

                    <!-- MODAL TAMBAH -->
                    <div class="modal fade" id="addGaleri">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <form action="<?= base_url('/admin/galeri/save') ?>" method="POST" enctype="multipart/form-data">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Tambah Galeri</h5>
                                        <button class="close" data-dismiss="modal">×</button>
                                    </div>

                                    <div class="modal-body">

                                        <div class="form-group">
                                            <label>Judul</label>
                                            <input name="judul" class="form-control" required>
                                        </div>

                                        <div class="form-group">
                                            <label>Foto</label>
                                            <input type="file" name="foto" class="form-control">
                                        </div>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                        <button class="btn btn-danger" data-dismiss="modal">Batal</button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                    <!-- TABLE -->
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Judul</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($galeri as $g): ?>
                                <tr>
                                    <td><img src="<?= base_url('uploads/galeri/' . $g['foto']) ?>" width="80"></td>
                                    <td><?= $g['judul'] ?></td>
                                    <td><?= $g['tanggal'] ?></td>
                                    <td>

                                        <!-- Edit -->
                                        <button class="btn btn-primary" data-toggle="modal" data-target="#edit<?= $g['id_galeri'] ?>">
                                            <i class="fa fa-edit"></i>
                                        </button>

                                        <!-- Delete -->
                                        <a onclick="return confirm('Yakin hapus foto?')"
                                            class="btn btn-danger"
                                            href="<?= base_url('/admin/galeri/delete/' . $g['id_galeri']) ?>">
                                            <i class="fa fa-trash"></i>
                                        </a>

                                    </td>
                                </tr>


                                <!-- MODAL EDIT -->
                                <div class="modal fade" id="edit<?= $g['id_galeri'] ?>">
                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                            <form action="<?= base_url('/admin/galeri/update/' . $g['id_galeri']) ?>" method="POST" enctype="multipart/form-data">
                                                <div class="modal-header">
                                                    <h5>Edit Galeri</h5>
                                                    <button class="close" data-dismiss="modal">×</button>
                                                </div>

                                                <div class="modal-body">

                                                    <div class="form-group">
                                                        <label>Judul</label>
                                                        <input name="judul" class="form-control" value="<?= $g['judul'] ?>">
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Foto Baru (Opsional)</label>
                                                        <input type="file" name="foto" class="form-control">
                                                    </div>

                                                </div>

                                                <div class="modal-footer">
                                                    <button class="btn btn-primary">Update</button>
                                                    <button class="btn btn-danger" data-dismiss="modal">Tutup</button>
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
            <?= $this->endSection('') ?>