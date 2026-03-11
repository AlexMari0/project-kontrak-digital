<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
Kontrak Baru
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h6 class="text-muted mb-3"><i class="ti-file"></i> Kontrak / Kontrak Baru</h6>
sdfg
<div class="stretch-card">
    <div class="card">
        <div class="card-body">
            <form id="contractsForm" action="<?= site_url('/setujui-kontrak') ?>" method="post">
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

                <button type="button" class="btn btn-primary float-right ml-2 d-none" id="btnKirim">
                    <i class="ti-share"></i> Kirim
                </button>
                <div class="mt-3 d-none" id="actionButtonsTop">
                    <button type="button" class="btn btn-success" id="btnKirimRDLTop">
                        <i class="ti-share"></i> Kirim ke RDL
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
                            $allContracts = array_merge($ditolak_kadiv);

                            // Add PHP code to determine button status
                            $anyKoreksi = false;
                            $showKirimButton = false;

                            foreach ($allContracts as $contract) {
                                if ($contract['status'] == 'Koreksi Oleh SDM & TI dari RDL') {
                                    $anyKoreksi = true;
                                } elseif ($contract['status'] == 'Sedang Direview Oleh SDM TI') {
                                    $showKirimButton = true;
                                }
                            }
                            ?>

                            <?php if (!empty($allContracts)): ?>
                                <?php foreach ($allContracts as $index => $contract): ?>
                                    <tr
                                        class="<?= $contract['status'] == 'Koreksi Oleh SDM & TI dari RDL ' ? 'table-warning' : 'table-warning' ?>">
                                        <?php if ($contract['status'] == 'Sedang Direview Oleh SDM TI' || $contract['status'] == 'Koreksi Oleh SDM & TI dari RDL'): ?>
                                            <td class="checkbox-column d-none"><input type="checkbox" class="contract-checkbox"
                                                    name="selectedContracts[]" value="<?= $contract['kontrak_id'] ?>"></td>
                                        <?php else: ?>
                                            <td class="checkbox-column d-none"></td>
                                        <?php endif; ?>
                                        <td>
                                            <?= $index + 1 ?>
                                            <?php if ($contract['status'] == 'Sedang Direview Oleh RDL'): ?>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $contract['nama_lengkap_calon_karyawan'] ?? 'N/A' ?> <br> <a
                                                href="<?= site_url('/kontrak-view/' . $contract['kontrak_id']) ?>">
                                                <span class="badge badge-danger"><i class="fas fa-file"></i></span>
                                            </a></td>
                                        <td><?= $contract['nomor_ktp'] ?? 'N/A' ?></td>
                                        <td><?= $contract['tanggal_mulai_kontrak'] ?? 'N/A' ?></td>
                                        <td><?= $contract['tanggal_selesai_kontrak'] ?? 'N/A' ?></td>
                                        <td>
                                            <span
                                                class="badge <?= $contract['status'] == 'Draft' ? 'badge-info' : 'badge-info' ?>">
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
                                            <?php elseif ($contract['status'] == 'Sedang Direview Oleh SDM TI' || $contract['status'] == 'Ditolak Oleh Kadiv'): ?>
                                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                                    data-target="#viewModal" data-id="<?= $contract['kontrak_id'] ?>"
                                                    data-keterangan="<?= htmlspecialchars($contract['keterangan'], ENT_QUOTES) ?>"
                                                    data-pdf-url="<?= base_url('uploads/documents/' . $contract['document']) ?>">
                                                    <i class="ti-eye"></i> Lihat
                                                </button>
                                                <a href="<?= site_url('/sdm/edit/' . $contract['kontrak_id']) ?>"
                                                    class="btn btn-warning btn-sm"
                                                    onclick="simpanDraft(<?= htmlspecialchars(json_encode($contract)) ?>)"><i class="fas fa-edit"></i> Edit</a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php if ($contract['status'] == 'Koreksi Oleh SDM & TI dari RDL'): ?>
                                                    <tr id="comment-<?= $index ?>" class="comment-row d-none">
                                                        <td colspan="8" class="table-success">Komentar
                                            </td>
                                        </tr>
                                    <?php endif; ?>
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
                        <i class="ti-share"></i> Kirim ke RDL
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
                <h5 class="modal-title" id="confirmationModalLabel">Konfirmasi Kirim</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin mengirim kontrak yang dipilih ke RDL?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="ti-close"></i>
                    Batal</button>
                <button type="button" class="btn btn-success" id="confirmKirim"><i class="ti-share"></i> Kirim</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewModalLabel">Lihat Dokumen</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <iframe id="pdfViewer" src="" frameborder="0" width="100%" height="400px"></iframe>
                    </div>
                    <div class="col-md-4">
                        <p id="keteranganContent"></p>
                    </div>
                </div>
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

        // Set the initial state based on PHP variables
        const anyKoreksi = <?= json_encode($anyKoreksi) ?>;
        const showKirimButton = <?= json_encode($showKirimButton) ?>;
    
    if (anyKoreksi) {
        btnKirim.textContent = 'Setujui';
        btnKirim.classList.remove('d-none');
    } else if (showKirimButton) {
        btnKirim.textContent = 'Kirim ke RDL';
        btnKirim.classList.remove('d-none');
    } else {
        btnKirim.classList.add('d-none');
    }
    $('#viewModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var pdfUrl = button.data('pdf-url'); // Extract info from data-* attributes
        var keterangan = button.data('keterangan'); // Extract info from data-* attributes

        var modal = $(this);
        modal.find('#pdfViewer').attr('src', pdfUrl); // Set PDF URL
        modal.find('#keteranganContent').text(keterangan); // Set keterangan
    });


    document.querySelectorAll('[data-toggle="modal"]').forEach(function (button) {
        button.addEventListener('click', function () {
            var kontrakId = button.getAttribute('data-id');
            var modal = $('#viewModal');

            // Ambil data kontrak
            fetch(`<?= site_url('/controller/reviewkadiv') ?>`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    'kontrak_id': kontrakId
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.document_url && data.keterangan) {
                        // Tampilkan dokumen di iframe
                        modal.find('#pdfViewer').attr('src', data.document_url);

                        // Tampilkan keterangan
                        modal.find('#keteranganContent').text(data.keterangan);
                    } else {
                        console.error('Error loading document details:', data.error);
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    });

    document.querySelectorAll('.custom-file-input').forEach(function (fileInput) {
        fileInput.addEventListener('change', function () {
            const fileName = this.files[0].name;
            this.nextElementSibling.textContent = fileName;
        });
    });

    // Handle view modal data population
    $('#viewModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget); // Button that triggered the modal
        const pdfUrl = button.data('pdf-url'); // Extract info from data-* attributes
        const keterangan = button.data('keterangan');

        const modal = $(this);
        modal.find('#pdfViewer').attr('src', pdfUrl);
        modal.find('#keteranganContent').text(keterangan);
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
            btnKirimRDLTop.textContent = 'Setujui';
            btnKirimRDLBottom.textContent = 'Setujui';
            confirmationModalLabel.textContent = 'Konfirmasi Setujui';
            confirmationModalBody.textContent = 'Apakah Anda yakin ingin menyetujui kontrak yang dipilih?';
        } else {
            btnKirimRDLTop.textContent = 'Kirim ke RDL';
            btnKirimRDLBottom.textContent = 'Kirim ke RDL';
            confirmationModalLabel.textContent = 'Konfirmasi Kirim';
            confirmationModalBody.textContent = 'Apakah Anda yakin ingin mengirim kontrak yang dipilih ke RDL?';
        }
    });

    // Handle cancel buttons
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

    // Handle check all checkbox
    document.getElementById('checkAll').addEventListener('change', function () {
        document.querySelectorAll('.contract-checkbox').forEach(function (checkbox) {
            checkbox.checked = document.getElementById('checkAll').checked;
        });
    });

    // Handle send button click
    btnKirimRDLTop.addEventListener('click', function () {
        const selectedContracts = document.querySelectorAll('.contract-checkbox:checked');
        if (selectedContracts.length > 0) {
            $('#confirmationModal').modal('show');
        } else {
            alert('Pilih setidaknya satu kontrak untuk dikirim.');
        }
    });

    btnKirimRDLBottom.addEventListener('click', function () {
        const selectedContracts = document.querySelectorAll('.contract-checkbox:checked');
        if (selectedContracts.length > 0) {
            $('#confirmationModal').modal('show');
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

    // Show or hide the send button based on contracts status
    const contractsStatus = <?= json_encode(array_column($allContracts, 'status')) ?>;
    const showSendButton = contractsStatus.some(status => status === 'Sedang Direview Oleh SDM TI');
    if (showSendButton) {
        btnKirim.classList.remove('d-none');
    }
    });
</script>


<?= $this->endSection() ?>