<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
Kontrak Baru
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h6 class="text-muted mb-3"><i class="ti-file"></i> Kontrak / Kontrak Baru</h6>

<div class="stretch-card">
    <div class="card">
        <div class="card-body">
            <form id="contractsForm" action="<?= site_url('/kontrak/list-sevp') ?>" method="post">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                <button type="button" class="btn btn-primary float-right ml-2" id="btnKirim">
                    <i class="ti-share"></i> Tanda Tangani
                </button>
                <div class="mt-3 d-none" id="actionButtonsTop">
                    <button type="button" class="btn btn-success" id="btnKirimRDLTop">
                        <i class="ti-share"></i> Tanda Tangani Kontrak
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
                            $allContracts = array_merge($direview_sevp, $koreksi_sdm);
                            $anyKoreksi = false;

                            if (!empty($allContracts)): ?>
                                <?php foreach ($allContracts as $index => $contract): ?>
                                    <?php if ($contract['status'] == 'Direview Oleh SEVP BS' || $contract['status'] == 'Koreksi Oleh SDM & TI dari SEVP BS') {
                                        $anyKoreksi = true;
                                    } ?>
                                    <tr
                                        class="<?= $contract['status'] == 'Sedang Direview Oleh RDL' ? 'table-success' : 'table-success' ?>">
                                        <?php if ($contract['status'] == 'Koreksi Oleh SDM & TI dari SEVP BS' || $contract['status'] == 'Direview Oleh SEVP BS'): ?>
                                            <td class="checkbox-column d-none"><input type="checkbox" class="contract-checkbox"
                                                    name="selectedContracts[]" value="<?= $contract['kontrak_id'] ?>"></td>
                                        <?php else: ?>
                                            <td class="checkbox-column d-none"></td>
                                        <?php endif; ?>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= $contract['nama_lengkap_calon_karyawan'] ?? 'N/A' ?><br> <a
                                                href="<?= site_url('/kontrak-view/' . $contract['kontrak_id']) ?>">
                                                <span class="badge badge-danger"><i class="fas fa-file"></i></span>
                                            </a></td>
                                        <td><?= $contract['nomor_ktp'] ?? 'N/A' ?></td>
                                        <td><?= $contract['tanggal_mulai_kontrak'] ?? 'N/A' ?></td>
                                        <td><?= $contract['tanggal_selesai_kontrak'] ?? 'N/A' ?></td>
                                        <td>
                                            <span
                                                class="badge <?= $contract['status'] == 'Draft' ? 'badge-success' : 'badge-success' ?>">
                                                <?= $contract['status'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($contract['status'] == 'Draft'): ?>
                                                <a href="<?= site_url('/kontrak-baru/edit/' . $contract['kontrak_id']) ?>"
                                                    class="btn btn-warning btn-sm"
                                                    onclick="simpanDraft(<?= htmlspecialchars(json_encode($contract)) ?>)">Edit</a>
                                                <a href="<?= site_url('/kontrak-baru/deleteDraft/' . $contract['kontrak_id']) ?>"
                                                    class="btn btn-danger btn-sm">Delete</a>
                                            <?php elseif ($contract['status'] == 'Direview Oleh SEVP BS'): ?>
                                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal"
                                                    data-target="#reviewModal" data-kontrak-id="<?= $contract['kontrak_id'] ?>">
                                                    <i class="fas fa-file-upload"></i> Review
                                                </button>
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
                        <i class="ti-share"></i> Tanda Tangani Kontrak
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
                Apakah Anda yakin ingin menanda tangani kontrak yang dipilih ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="ti-close"></i>
                    Batal</button>
                <button type="button" class="btn btn-success" id="confirmKirim"><i class="ti-share"></i> Kirim</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Review -->
<div class="modal fade" id="reviewModal" tabindex="-1" role="dialog" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reviewModalLabel">Review Dokumen</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="contractId">Kontrak ID: </p>
                <form action="/reviewsevp" method="POST" enctype="multipart/form-data">
                    <input type="hidden" id="kontrak_id" name="kontrak_id" value="">
                    <div class="form-group">
                        <label for="document">Upload Dokumen (PDF, max 3MB)</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="document" name="document" accept=".jpg,.jpeg,.png,.pdf" >
                            <label class="custom-file-label" for="document">Pilih file...</label>
                        </div>
                        <small class="form-text text-muted">Ukuran maksimum: 3MB</small>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function simpanDraft(draftData) {
        sessionStorage.setItem('formData', JSON.stringify(draftData));
    }

    document.addEventListener('DOMContentLoaded', function () {
        const btnKirim = document.getElementById('btnKirim');
        const actionButtonsTop = document.getElementById('actionButtonsTop');
        const actionButtonsBottom = document.getElementById('actionButtonsBottom');
        const btnKirimRDLTop = document.getElementById('btnKirimRDLTop');
        const btnKirimRDLBottom = document.getElementById('btnKirimRDLBottom');
        const confirmationModalLabel = document.getElementById('confirmationModalLabel');
        const confirmationModalBody = document.querySelector('#confirmationModal .modal-body');
        const confirmKirim = document.getElementById('confirmKirim');

        // Set the initial state based on PHP variable
        const anyKoreksi = <?= json_encode($anyKoreksi) ?>;
        if (anyKoreksi) {
            btnKirim.textContent = 'Tanda Tangani';
        }

        document.querySelectorAll('[data-toggle="modal"]').forEach(function (button) {
            button.addEventListener('click', function () {
                var contractId = button.getAttribute('data-kontrak-id');
                var contractIdElement = document.getElementById('contractId');
                contractIdElement.innerText = 'Kontrak ID: ' + contractId;
                document.getElementById('kontrak_id').value = contractId;
            });
        });

        document.querySelectorAll('.custom-file-input').forEach(function (fileInput) {
            fileInput.addEventListener('change', function () {
                const fileName = this.files[0].name;
                this.nextElementSibling.textContent = fileName;
            });
        });

        // Handle btnKirim click
        btnKirim.addEventListener('click', function () {
            document.querySelectorAll('.checkbox-column').forEach(function (col) {
                if (col.querySelector('input[type="checkbox"]')) {
                    col.classList.remove('d-none');
                }
            });
            actionButtonsTop.classList.remove('d-none');
            actionButtonsBottom.classList.remove('d-none');
            this.classList.add('d-none');

            if (anyKoreksi) {
                btnKirimRDLTop.textContent = 'Tanda Tangani';
                btnKirimRDLBottom.textContent = 'Tanda Tangani';
            }
        });

        document.getElementById('btnBatalTop').addEventListener('click', function () {
            document.querySelectorAll('.checkbox-column').forEach(function (col) {
                col.classList.add('d-none');
            });
            actionButtonsTop.classList.add('d-none');
            actionButtonsBottom.classList.add('d-none');
            btnKirim.classList.remove('d-none');
        });

        document.getElementById('btnBatalBottom').addEventListener('click', function () {
            document.querySelectorAll('.checkbox-column').forEach(function (col) {
                col.classList.add('d-none');
            });
            actionButtonsTop.classList.add('d-none');
            actionButtonsBottom.classList.add('d-none');
            btnKirim.classList.remove('d-none');
        });

        document.getElementById('checkAll').addEventListener('change', function () {
            document.querySelectorAll('.contract-checkbox').forEach(function (checkbox) {
                checkbox.checked = document.getElementById('checkAll').checked;
            });
        });

        btnKirimRDLTop.addEventListener('click', function () {
            const selectedContracts = document.querySelectorAll('.contract-checkbox:checked');
            if (selectedContracts.length > 0) {
                $('#confirmationModal').modal('show');
                confirmationModalLabel.textContent = 'Konfirmasi Kirim';
                confirmationModalBody.textContent = 'Apakah Anda yakin ingin menanda tangani kontrak yang dipilih ?';
                confirmKirim.onclick = function () {
                    document.getElementById('contractsForm').action = '<?= site_url('/kontrak/list-sevp') ?>';
                    document.getElementById('contractsForm').submit();
                };
            } else {
                alert('Pilih setidaknya satu kontrak untuk dikirim.');
            }
        });

        btnKirimRDLBottom.addEventListener('click', function () {
            const selectedContracts = document.querySelectorAll('.contract-checkbox:checked');
            if (selectedContracts.length > 0) {
                $('#confirmationModal').modal('show');
                confirmationModalLabel.textContent = 'Konfirmasi Kirim';
                confirmationModalBody.textContent = 'Apakah Anda yakin ingin menanda tangani kontrak yang dipilih ?';
                confirmKirim.onclick = function () {
                    document.getElementById('contractsForm').action = '<?= site_url('/kontrak/list-sevp') ?>';
                    document.getElementById('contractsForm').submit();
                };
            } else {
                alert('Pilih setidaknya satu kontrak untuk dikirim.');
            }
        });

        confirmKirim.addEventListener('click', function () {
            const selectedContracts = document.querySelectorAll('.contract-checkbox:checked');
            if (selectedContracts.length > 0) {
                document.getElementById('contractsForm').submit();
            } else {
                alert('Pilih setidaknya satu kontrak untuk dikirim.');
            }
        });
    });
</script>


<?= $this->endSection() ?>
