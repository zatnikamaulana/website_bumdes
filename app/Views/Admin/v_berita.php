<?= $this->extend('admin/layout/v_template_admin') ?>



<?= $this->Section('content') ?>
<div class="main-panel">
    <div class="content">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title">Data Berita</h4>
                <ul class="breadcrumbs">
                    <li class="nav-home">
                        <a href="<?= base_url('admin/dashboard') ?>">
                            <i class="flaticon-home"></i>
                        </a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('admin/berita') ?>">Data Berita</a>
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
                                <h4 class="card-title">Data Berita</h4>
                                <button class="btn btn-primary btn-round ml-auto" data-toggle="modal" data-target="#addRowModal">
                                    <i class="fa fa-plus"></i> Tambah
                                </button>
                            </div>
                        </div>
                        <div class="card-body">

                            <!-- MODAL TAMBAH -->
                            <div class="modal fade" id="addRowModal">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header no-bd">
                                            <h5 class="modal-title">Tambah Berita</h5>
                                            <button type="button" class="close" data-dismiss="modal">×</button>
                                        </div>

                                        <form action="<?= base_url('/admin/berita/save') ?>" method="POST" enctype="multipart/form-data">
                                            <div class="modal-body">

                                                <div class="form-group">
                                                    <label>Judul</label>
                                                    <input name="judul" class="form-control" required>
                                                </div>

                                                <div class="form-group">
                                                    <label>Kategori</label>
                                                    <select name="id_kategori" class="form-control" required>
                                                        <option value="">-- Pilih Kategori --</option>
                                                        <option value="1">Umum</option>
                                                        <option value="2">Pengumuman</option>
                                                        <option value="3">Kegiatan</option>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label>Isi Berita</label>
                                                    <textarea name="isi" class="form-control" rows="4" required></textarea>
                                                </div>

                                                <div class="form-group">
                                                    <label>Foto</label>
                                                    <input type="file" name="foto" class="form-control">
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
                                            <th>Judul</th>
                                            <th>Kategori</th>
                                            <th>Penulis</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($berita as $b): ?>
                                            <tr>
                                                <td>
                                                    <img src="<?= base_url('uploads/berita/' . $b['foto']) ?>" width="60" style="border-radius:5px;">
                                                </td>
                                                <td><?= $b['judul'] ?></td>
                                                <td><?= $b['id_kategori'] ?></td>
                                                <td><?= $b['penulis'] ?></td>

                                                <td>
                                                    <div class="form-button-action">

                                                        <!-- EDIT -->
                                                        <button class="btn btn-link btn-primary btn-lg" data-toggle="modal"
                                                            data-target="#edit<?= $b['id_berita'] ?>">
                                                            <i class="fa fa-edit"></i>
                                                        </button>

                                                        <!-- DELETE -->
                                                        <a onclick="return confirm('Hapus berita ini?')"
                                                            href="<?= base_url('/admin/berita/delete/' . $b['id_berita']) ?>"
                                                            class="btn btn-link btn-danger">
                                                            <i class="fa fa-times"></i>
                                                        </a>

                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- MODAL EDIT -->
                                            <div class="modal fade" id="edit<?= $b['id_berita'] ?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header no-bd">
                                                            <h5 class="modal-title">Edit Berita</h5>
                                                            <button type="button" class="close" data-dismiss="modal">×</button>
                                                        </div>

                                                        <form action="<?= base_url('/admin/berita/update/' . $b['id_berita']) ?>" method="POST" enctype="multipart/form-data">
                                                            <div class="modal-body">

                                                                <div class="form-group">
                                                                    <label>Judul</label>
                                                                    <input name="judul" value="<?= $b['judul'] ?>" class="form-control">
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Kategori</label>
                                                                    <select name="id_kategori" class="form-control">
                                                                        <option value="1" <?= $b['id_kategori'] == 1 ? 'selected' : '' ?>>Umum</option>
                                                                        <option value="2" <?= $b['id_kategori'] == 2 ? 'selected' : '' ?>>Pengumuman</option>
                                                                        <option value="3" <?= $b['id_kategori'] == 3 ? 'selected' : '' ?>>Kegiatan</option>
                                                                    </select>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Isi Berita</label>
                                                                    <textarea name="isi" class="form-control" rows="4"><?= $b['isi'] ?></textarea>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label>Foto Baru</label>
                                                                    <input type="file" name="foto" class="form-control">
                                                                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti.</small>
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