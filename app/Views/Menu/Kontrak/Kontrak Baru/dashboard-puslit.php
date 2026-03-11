<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h6 class="text-muted mb-3"><i class="ti-file"></i> Dashboard</h6>

<div class="row">
    <div class="col-md-12 grid-margin">
        <div class="row">
            <!-- Card 1 -->
            <div class="col-lg-2 col-md-6 mb-4 stretch-card">
                <div class="card card-tale">
                    <div class="card-body">
                        <p class="mb-4">SDM Puslit</p>
                        <p class="fs-30 mb-4"><?= $countStatus['SDM Puslit'] ?></p>
                        <p>Jumlah kontrak pada SDM Puslit</p>
                    </div>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="col-lg-2 col-md-6 mb-4 stretch-card">
                <div class="card card-dark-blue">
                    <div class="card-body">
                        <p class="mb-4">SDM&TI</p>
                        <p class="fs-30 mb-4"><?= $countStatus['SDM&TI'] ?></p>
                        <p>Jumlah kontrak pada SDM&TI</p>
                    </div>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="col-lg-2 col-md-6 mb-4 stretch-card">
                <div class="card card-tale">
                    <div class="card-body">
                        <p class="mb-4">RDL</p>
                        <p class="fs-30 mb-4"><?= $countStatus['RDL'] ?></p>
                        <p>Jumlah kontrak pada RDL</p>
                    </div>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="col-lg-2 col-md-6 mb-4 stretch-card">
                <div class="card card-dark-blue">
                    <div class="card-body">
                        <p class="mb-4">KADIV SDM</p>
                        <p class="fs-30 mb-4"><?= $countStatus['KADIV SDM'] ?></p>
                        <p>Jumlah kontrak pada KADIV SDM</p>
                    </div>
                </div>
            </div>
            <!-- Card 5 -->
            <div class="col-lg-2 col-md-6 mb-4 stretch-card">
                <div class="card card-tale">
                    <div class="card-body">
                        <p class="mb-4">SEVP BS</p>
                        <p class="fs-30 mb-4"><?= $countStatus['SEVP BS'] ?></p>
                        <p>Jumlah kontrak pada SEVP BS</p>
                    </div>
                </div>
            </div>
            <!-- Card 6 -->
            <div class="col-lg-2 col-md-6 mb-4 stretch-card">
                <div class="card card-dark-blue">
                    <div class="card-body">
                        <p class="mb-4">Calon Karyawan</p>
                        <p class="fs-30 mb-4"><?= $countStatus['Calon Karyawan'] ?></p>
                        <p>Jumlah kontrak pada Calon Karyawan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="stretch-card">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive pt-3">
                <h4 class="table-title mb-3">List Kontrak</h4>
                <div class="row mb-3">
                    <div class="col-md-12">
                    <span>Convert To : </span>
                        <a href="<?= site_url('export/excel') ?>" class="btn btn-success" title="Export to Excel">
                            <i class="fas fa-file-excel"></i>
                        </a>
                        <a href="<?= site_url('export/pdf') ?>" class="btn btn-danger" title="Export to PDF">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    </div>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>NIK</th>
                            <th>Tanggal Mulai Kontrak</th>
                            <th>Tanggal Berakhir Kontrak</th>
                            <th>Posisi Kontrak</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($allContracts)): ?>
                            <?php foreach ($allContracts as $index => $contract): ?>
                                <tr class="<?= $contract['dashboard_status'] == 'menunggu' ? 'table-info' : 'table-success' ?>">
                                    <td><?= $index + 1 ?></td>
                                    <td><?= $contract['nama_lengkap_calon_karyawan'] ?? 'N/A' ?></td>
                                    <td><?= $contract['nomor_ktp'] ?? 'N/A' ?></td>
                                    <td><?= $contract['tanggal_mulai_kontrak'] ?? 'N/A' ?></td>
                                    <td><?= $contract['tanggal_selesai_kontrak'] ?? 'N/A' ?></td>
                                    <td>
                                        <span
                                            class="badge <?=
                                                $contract['dashboard_status'] == 'menunggu' ? 'badge-info' : 'badge-success' ?>">
                                            <?= $contract['dashboard_status'] ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada kontrak yang tersedia.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>