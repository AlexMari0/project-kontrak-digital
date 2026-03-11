<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
DataMaster-Puslit
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h6 class="text-muted mb-3"><i class="ti-file"></i> DataMaster Puslit </h6>

<div class="stretch-card">
    <div class="card">
        <div class="card-body">
            <button id="addPuslitBtn" class="btn btn-primary float-right mb-2">
                <i class="ti-plus"></i> Tambah Puslit
            </button>
            <!-- Modal -->
            <div id="addPuslitModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addPuslitModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addPuslitModalLabel">Tambah Puslit</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="<?= base_url('superadmin/save_puslit') ?>" method="post">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="nama_puslit">Nama Puslit</label>
                                    <input type="text" class="form-control" name="nama_puslit" id="nama_puslit" required>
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
                <h4 class="table-title">List Puslit</h4>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Puslit</th>
                            <th>Tanggal Terbentuk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Di sini bisa ditambahkan perulangan untuk menampilkan daftar puslit -->
                        <?php foreach ($puslit as $index => $p) : ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= $p['nama_puslit'] ?></td>
                                <td><?= date('d-m-Y', strtotime($p['tanggal_terbentuk'])) ?></td>
                                <td>
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.location.href='<?= base_url('/superadmin/edit_puslit/' . $p['puslit_id']) ?>'">
                                        <i class="ti-pencil"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="window.location.href='<?= base_url('/superadmin/delete_puslit/' . $p['puslit_id']) ?>'">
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
    document.getElementById('addPuslitBtn').addEventListener('click', function() {
        $('#addPuslitModal').modal('show');
    });
</script>

<?= $this->endSection() ?>
