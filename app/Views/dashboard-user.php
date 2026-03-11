<?= $this->extend('layouts/app-user') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h6 class="text-muted mb-3"><i class="ti-file"></i> Dashboard User</h6>
<div class="stretch-card">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive pt-3">
                <h4 class="table-title mb-3">List Kontrak</h4>
                <?php foreach ($relatedData as $index => $contract) : ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Tanggal Mulai Kontrak</th>
                            <th>Tanggal Berakhir Kontrak</th>
                            <th>Status Kontrak</th>
                            <?php if ($contract['status'] === 'Menunggu Persetujuan Calon Karyawan') : ?>
                            <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <?= esc($contract['nama_lengkap_calon_karyawan']) ?>
                                    <br> <a href="<?= site_url('/kontrak-view/' . $contract['kontrak_id']) ?>">
                                        <span class="badge badge-danger"><i class="fas fa-file"></i></span>
                                    </a>
                                </td>
                                <td><?= esc($contract['tanggal_mulai_kontrak']) ?></td>
                                <td><?= esc($contract['tanggal_selesai_kontrak']) ?></td>
                                <td>
                                    <?php if ($contract['status'] === 'Ditandatangani Oleh Calon Karyawan') : ?>
                                        <span class="badge badge-success">Disetujui</span>
                                    <?php elseif ($contract['status'] === 'Menunggu Persetujuan Calon Karyawan') : ?>
                                        <span class="badge badge-warning">Menunggu</span>
                                    <?php else : ?>
                                        <span class="badge badge-secondary"><?= esc($contract['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($contract['status'] === 'Menunggu Persetujuan Calon Karyawan') : ?>
                                <td>
                                        <button type="button" class="btn btn-success btn-setujui" data-kontrak-id="<?= $contract['kontrak_id'] ?>" data-toggle="modal" data-target="#konfirmasiModal">
                                            <i class="ti-check"></i> Setujui
                                        </button>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        </tbody>
                    </table>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="konfirmasiModal" tabindex="-1" role="dialog" aria-labelledby="konfirmasiModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="konfirmasiModalLabel">Konfirmasi Persetujuan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menyetujui kontrak ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form id="setujuiForm" action="" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-success">Setujui</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', (event) => {
        const konfirmasiModal = $('#konfirmasiModal');
        const setujuiForm = $('#setujuiForm');

        $('.btn-setujui').on('click', function() {
            const kontrakId = $(this).data('kontrak-id');
            setujuiForm.attr('action', '/kontrak-setujui/' + kontrakId);
        });
    });
</script>

<?= $this->endSection() ?>