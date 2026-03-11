<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
DataMaster-Admin
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h6 class="text-muted mb-3"><i class="ti-file"></i> DataMaster Admin </h6>

<div class="stretch-card">
    <div class="card">
        <div class="card-body">
            <button id="addAdminBtn" class="btn btn-primary float-right mb-2">
                <i class="ti-plus"></i> Tambah Admin
            </button>

            <!-- Modal -->
            <div id="addAdminModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="addAdminModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addAdminModalLabel">Tambah Admin</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="<?= base_url('superadmin/save_admin') ?>" method="post">
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="username">Username</label>
                                            <input type="text" class="form-control" name="username" id="username" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="password">Password</label>
                                            <input type="password" class="form-control" name="password" id="password" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="notelp">No Telepon</label>
                                            <input type="text" class="form-control" name="notelp" id="notelp" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nama_puslit">Puslit</label>
                                            <select name="nama_puslit" id="nama_puslit" class="form-control" required>
                                                <?php foreach ($puslit as $p) : ?>
                                                    <option value="<?= $p['nama_puslit'] ?>"><?= $p['nama_puslit'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input type="email" class="form-control" name="email" id="email" required>
                                        </div>
                                    </div>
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
                <h4 class="table-title">List Admin</h4>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Puslit</th>
                            <th>Email</th>
                            <th>No Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $index => $user) : ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= $user['username'] ?></td>
                                <td><?= $user['nama_puslit'] ?></td>
                                <td><?= $user['email'] ?></td>
                                <td><?= $user['notelp'] ?></td>
                                <td>
                                    <button type="button" class="btn btn-outline-primary btn-sm">
                                        <i class="ti-pencil"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm">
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
    document.getElementById('addAdminBtn').addEventListener('click', function () {
        $('#addAdminModal').modal('show');
    });
</script>

<?= $this->endSection() ?>
