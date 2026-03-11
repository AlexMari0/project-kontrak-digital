<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
DataMaster-Lokasi
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h6 class="text-muted mb-3"><i class="ti-file"></i> DataMaster Lokasi </h6>

<div class="stretch-card">
    <div class="card">
        <div class="card-body">
            <button id="addLokasiBtn" class="btn btn-primary float-right mb-2">
                <i class="ti-plus"></i> Tambah Lokasi
            </button>
            <!-- Modal -->
            <div id="addLokasiModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addLokasiModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addLokasiModalLabel">Tambah Lokasi</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="<?= base_url('superadmin/save_lokasi') ?>" method="post">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="puslit_id">Puslit</label>
                                    <select name="puslit_id" id="puslit_id" class="form-control" required>
                                        <?php foreach ($puslit as $p) : ?>
                                            <option value="<?= $p['puslit_id'] ?>"><?= $p['nama_puslit'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="nama_lokasi">Nama Lokasi</label>
                                    <input type="text" class="form-control" name="nama_lokasi" id="nama_lokasi" required>
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_terbentuk">Tanggal Terbentuk</label>
                                    <input type="date" class="form-control" name="tanggal_terbentuk" id="tanggal_terbentuk" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="table-responsive pt-3">
                <h4 class="table-title">List Lokasi</h4>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lokasi</th>
                            <th>Tanggal Terbentuk</th>
                            <th>Puslit</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Di sini bisa ditambahkan perulangan untuk menampilkan daftar lokasi -->
                        <?php foreach ($lokasi as $index => $l) : ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= $l['nama_lokasi'] ?></td>
                                <td><?= date('d-m-Y', strtotime($l['tanggal_terbentuk'])) ?></td>
                                <td><?= $l['nama_puslit'] ?></td>
                                <td>
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.location.href='<?= base_url('/superadmin/edit_lokasi/' . $l['lokasi_id']) ?>'">
                                        <i class="ti-pencil"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="window.location.href='<?= base_url('/superadmin/delete_lokasi/' . $l['lokasi_id']) ?>'">
                                        <i class="ti-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('addLokasiBtn').addEventListener('click', function() {
        $('#addLokasiModal').modal('show');
    });
</script>

<?= $this->endSection() ?>
