<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
Kontrak Baru
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h6 class="text-muted mb-3"><i class="ti-file"></i> Kontrak / Kontrak Baru</h6>

<div class="stretch-card">
    <div class="card">
        <div class="card-body">
            <form id="contractsForm" action="<?= site_url('/kontrak-baru/setujui') ?>" method="post">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                <?php if ($role_id == 3): ?>
                    <button type="button" class="btn btn-primary float-right ml-2" id="btnKirim">
                        <i class="ti-share"></i> Setujui
                    </button>
                <?php endif; ?>


                <div class="mt-3 d-none" id="actionButtonsTop">
                    <button type="button" class="btn btn-success" id="btnKirimRDLTop">
                        <i class="ti-share"></i> Setujui
                    </button>
                    <button type="button" class="btn btn-secondary" id="btnBatalTop">
                        <i class="ti-close"></i> Batal
                    </button>
                </div>
                <div class="table-responsive pt-3">
                    <h4 class="table-title">List Kontrak</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th class="checkbox-column d-none"><input type="checkbox" id="checkAll"></th>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>NIK</th>
                                <th>Tanggal Mulai Kontrak</th>
                                <th>Tanggal Berakhir Kontrak</th>
                                <th>Status Kontrak</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Menggabungkan semua kontrak dari ketiga status
                            $allContracts = array_merge($direview_oleh_RDL, $direview_oleh_SDM_TI, $revisi_oleh_SDM_TI, $disetujui_SDM_TI, $disetujui_kadiv, $ditandatangani_sevpbs);

                            if (!empty($allContracts)): ?>
                                <?php foreach ($allContracts as $index => $contract): ?>
                                    <tr
                                        class="<?= $contract['status'] == 'direview oleh RDL' ? 'table-success' : ($contract['status'] == 'direview oleh SDM & TI' ? 'table-success' : 'table-success') ?>">
                                        <?php if ($contract['status'] == 'revisi oleh SDM & TI'): ?>
                                            <td class="checkbox-column d-none"><input type="checkbox" class="contract-checkbox"
                                                    name="selectedContracts[]" value="<?= $contract['kontrak_id'] ?>"></td>
                                        <?php else: ?>
                                            <td class="checkbox-column d-none"></td>
                                        <?php endif; ?>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= $contract['nama_lengkap_calon_karyawan'] ?? 'N/A' ?></td>
                                        <td><?= $contract['nomor_ktp'] ?? 'N/A' ?></td>
                                        <td><?= $contract['tanggal_mulai_kontrak'] ?? 'N/A' ?></td>
                                        <td><?= $contract['tanggal_selesai_kontrak'] ?? 'N/A' ?></td>
                                        <td>
                                            <span
                                                class="badge <?= $contract['status'] == 'direview oleh RDL' ? 'badge-success' : ($contract['status'] == 'direview oleh SDM & TI' ? 'badge-success' : 'badge-success') ?>">
                                                <?= $contract['status'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($contract['status'] == 'draft'): ?>
                                                <a href="<?= site_url('/kontrak-baru/edit/' . $contract['kontrak_id']) ?>"
                                                    class="btn btn-warning btn-sm"
                                                    onclick="simpanDraft(<?= htmlspecialchars(json_encode($contract)) ?>)">Edit</a>
                                                <a href="<?= site_url('/kontrak-baru/deleteDraft/' . $contract['kontrak_id']) ?>"
                                                    class="btn btn-danger btn-sm">Delete</a>
                                            <?php endif; ?>
                                            <?php if ($contract['status'] == 'direview oleh SDM & TI' || $contract['status'] == 'direview oleh RDL' || $contract['status'] == 'disetujui SDM & TI' || $contract['status'] == 'direview oleh SDM & TI' || $contract['status'] == 'disetujui kadiv' || $contract['status'] == 'ditandatangani SEVP' || $contract['status'] == 'revisi oleh SDM & TI' || $contract['status'] == 'disetujui kadiv'): ?>
                                                <a href="<?= site_url('/kontrak-baru/edit/' . $contract['kontrak_id']) ?>"
                                                    class="btn btn-warning btn-sm"
                                                    onclick="simpanDraft(<?= htmlspecialchars(json_encode($contract)) ?>)">Edit</a>
                                                <a href="<?= site_url('/kontrak-view/' . $contract['kontrak_id']) ?>"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="ti-eye"></i> Lihat
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($contract['status'] == 'revisi oleh SDM & TI'): ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada kontrak yang tersedia.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                    </table>
                </div>
                <div class="mt-3 d-none" id="actionButtonsBottom">
                    <button type="button" class="btn btn-success" id="btnKirimRDLBottom">
                        <i class="ti-share"></i> Setujui
                    </button>
                    <button type="button" class="btn btn-secondary" id="btnBatalBottom">
                        <i class="ti-close"></i> Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Pop-Up -->
<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationModalLabel">Konfirmasi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menyetujui kontrak yang dipilih ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="ti-close"></i>
                    Batal</button>
                <button type="button" class="btn btn-success" id="confirmKirim"><i class="ti-share"></i> Kirim</button>
            </div>
        </div>
    </div>
</div>

<script>
    function simpanDraft(draftData) {
        sessionStorage.setItem('formData', JSON.stringify(draftData));
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('btnKirim').addEventListener('click', function () {
            document.querySelectorAll('.checkbox-column').forEach(function (col) {
                if (col.querySelector('input[type="checkbox"]')) {
                    col.classList.remove('d-none');
                }
            });
            document.getElementById('actionButtonsTop').classList.remove('d-none');
            document.getElementById('actionButtonsBottom').classList.remove('d-none');
            this.classList.add('d-none');
        });

        document.getElementById('btnBatalTop').addEventListener('click', function () {
            document.querySelectorAll('.checkbox-column').forEach(function (col) {
                col.classList.add('d-none');
            });
            document.getElementById('actionButtonsTop').classList.add('d-none');
            document.getElementById('actionButtonsBottom').classList.add('d-none');
            document.getElementById('btnKirim').classList.remove('d-none');
        });

        document.getElementById('btnBatalBottom').addEventListener('click', function () {
            document.querySelectorAll('.checkbox-column').forEach(function (col) {
                col.classList.add('d-none');
            });
            document.getElementById('actionButtonsTop').classList.add('d-none');
            document.getElementById('actionButtonsBottom').classList.add('d-none');
            document.getElementById('btnKirim').classList.remove('d-none');
        });

        document.getElementById('checkAll').addEventListener('change', function () {
            document.querySelectorAll('.contract-checkbox').forEach(function (checkbox) {
                checkbox.checked = document.getElementById('checkAll').checked;
            });
        });

        document.getElementById('btnKirimRDLTop').addEventListener('click', function () {
            let selectedContracts = [];
            document.querySelectorAll('.contract-checkbox:checked').forEach(function (checkbox) {
                selectedContracts.push(checkbox.value);
            });

            if (selectedContracts.length > 0) {
                $('#confirmationModal').modal('show');
                sessionStorage.setItem('selectedContracts', JSON.stringify(selectedContracts));
            } else {
                alert('Pilih setidaknya satu kontrak untuk dikirim.');
            }
        });

        document.getElementById('btnKirimRDLBottom').addEventListener('click', function () {
            let selectedContracts = [];
            document.querySelectorAll('.contract-checkbox:checked').forEach(function (checkbox) {
                selectedContracts.push(checkbox.value);
            });

            if (selectedContracts.length > 0) {
                $('#confirmationModal').modal('show');
                sessionStorage.setItem('selectedContracts', JSON.stringify(selectedContracts));
            } else {
                alert('Pilih setidaknya satu kontrak untuk dikirim.');
            }
        });

        document.getElementById('confirmKirim').addEventListener('click', function () {
            // Create a hidden input for selected contracts
            let form = document.getElementById('contractsForm');
            let selectedContracts = JSON.parse(sessionStorage.getItem('selectedContracts'));

            selectedContracts.forEach(contractId => {
                let input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'selectedContracts[]';
                input.value = contractId;
                form.appendChild(input);
            });

            // Submit the form
            form.submit();
        });
    });
</script>

<?= $this->endSection() ?>