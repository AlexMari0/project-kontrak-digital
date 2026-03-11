<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
Tambah Kontrak Baru
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="container-fluid">
    <h6 class="text-muted mb-3"><i class="ti-file"></i> Tambah Kontrak Baru</h6>

    <div class="card">
        <div class="card-body">
            <!-- Tab Navigation -->
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#dataPribadi">Data Pribadi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#informasiWaktu">Informasi Kontrak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#informasiPekerjaan">Informasi Kontrak Pekerjaan</a>
                </li>
            </ul>

            <!-- Form Content -->
            <form action="<?= site_url('/perpanjangan/perpanjangan_by_no/' . $contract_id) ?>" method="post">
                <?= csrf_field() ?>
                <!-- Tab Content -->
                <div class="tab-content pt-3">
                    <!-- Tab Pane: Data Pribadi -->
                    <div class="tab-pane fade show active" id="dataPribadi">
                        <h5>Data Pribadi</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" class="form-control" name="nama_lengkap_calon_karyawan"
                                        value="<?= isset($dataPribadi['nama_lengkap_calon_karyawan']) ? esc($dataPribadi['nama_lengkap_calon_karyawan']) : '' ?>"
                                        placeholder="Masukkan Nama Lengkap">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nomor Telepon</label>
                                    <input type="text" class="form-control" name="nomor_telepon"
                                        value="<?= isset($dataPribadi['nomor_telepon']) ? esc($dataPribadi['nomor_telepon']) : '' ?>"
                                        placeholder="Masukkan Nomor Telepon yang Aktif">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nomor KTP</label>
                                    <input type="text"
                                        class="form-control <?= session()->getFlashdata('error') ? 'is-invalid' : '' ?>"
                                        name="nomor_ktp"
                                        value="<?= isset($dataPribadi['nomor_ktp']) ? esc($dataPribadi['nomor_ktp']) : '' ?>"
                                        placeholder="Masukkan Nomor KTP">
                                    <?php if (session()->getFlashdata('error')): ?>
                                        <div class="invalid-feedback">
                                            <?= session()->getFlashdata('error') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tempat Lahir</label>
                                    <input type="text" class="form-control" name="tempat_lahir"
                                        value="<?= isset($dataPribadi['tempat_lahir']) ? esc($dataPribadi['tempat_lahir']) : '' ?>"
                                        placeholder="Masukkan Tempat Lahir">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Lahir</label>
                                    <input type="date" class="form-control" name="tanggal_lahir"
                                        value="<?= isset($dataPribadi['tanggal_lahir']) ? esc($dataPribadi['tanggal_lahir']) : '' ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Alamat Lengkap</label>
                                    <textarea class="form-control" name="alamat_lengkap"
                                        placeholder="Masukkan Alamat Lengkap"><?= isset($dataPribadi['alamat_lengkap']) ? esc($dataPribadi['alamat_lengkap']) : '' ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jenis_kelamin">Jenis Kelamin:</label>
                                    <select class="form-control" name="jenis_kelamin" id="jenis_kelamin">
                                        <option value="Laki-laki" <?= isset($dataPribadi['jenis_kelamin']) && $dataPribadi['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki
                                        </option>
                                        <option value="Perempuan" <?= isset($dataPribadi['jenis_kelamin']) && $dataPribadi['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                            </div>
                            <div class="col-md-6">
                            </div>
                        </div>
                        <h5 class="mt-3">Informasi Rekening Karyawan</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nama Bank</label>
                                    <input type="text" class="form-control" name="nama_bank"
                                        value="<?= isset($detailBank['nama_bank']) ? esc($detailBank['nama_bank']) : '' ?>"
                                        placeholder="Masukkan Nama Bank">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nomor Rekening</label>
                                    <input type="text" class="form-control" name="nomor_rekening"
                                        value="<?= isset($detailBank['nomor_rekening']) ? esc($detailBank['nomor_rekening']) : '' ?>"
                                        placeholder="Masukkan Nomor Rekening">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nama Pemilik Rekening</label>
                                    <input type="text" class="form-control" name="nama_pemilik_rekening"
                                        value="<?= isset($detailBank['nama_pemilik_rekening']) ? esc($detailBank['nama_pemilik_rekening']) : '' ?>"
                                        placeholder="Masukkan Nama Pemilik Rekening">
                                </div>
                            </div>
                        </div>
                        <div class="float-right mt-5">
                            <button class="btn btn-primary" type="button"
                                onclick="nextTab('informasiWaktu')">Selanjutnya</button>
                        </div>
                    </div>

                    <!-- Tab Pane: Informasi Waktu Kontrak -->
                    <div class="tab-pane fade" id="informasiWaktu">
                        <br>
                        <h5>Informasi Kontrak Lama</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nomorKontrak">Nomor Kontrak Lama</label>
                                    <input type="text" class="form-control" name="nomor_kontrak_lama"
                                        value="<?= isset($detailKontrak['nomor_kontrak']) ? esc($detailKontrak['nomor_kontrak']) : '' ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Mulai Kontrak Lama</label>
                                    <input type="date" class="form-control" name="tanggal_mulai_lama"
                                        id="tanggal_mulai_kontrak"
                                        value="<?= isset($detailKontrak['tanggal_mulai_kontrak']) ? esc($detailKontrak['tanggal_mulai_kontrak']) : '' ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Selesai Kontrak Lama</label>
                                    <input type="date" class="form-control" name="tanggal_selesai_lama"
                                        value="<?= isset($detailKontrak['tanggal_selesai_kontrak']) ? esc($detailKontrak['tanggal_selesai_kontrak']) : '' ?>">
                                </div>
                            </div>
                        </div>
                        <br>
                        <h5>Informasi Kontrak</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nomorKontrak">Nomor Kontrak</label>
                                    <input type="text" class="form-control" id="nomorKontrak" name="nomor_kontrak">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nomor_dakung">Dokumen Data Pendukung</label>
                                    <div class="input-group">
                                        <select class="form-control" name="nomor_dakung" id="nomor_dakung">
                                            <option value="">Pilih Dakung</option>
                                            <?php if (isset($dakung) && !empty($dakung)): ?>
                                                <?php foreach ($dakung as $item): ?>
                                                    <option value="<?= $item['dakung_id']; ?>"
                                                        data-url="<?= base_url('uploads/' . $item['dokumen']) ?>">
                                                        <?= $item['nomor_dakung']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" id="view-doc-btn">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <h5>Informasi Waktu Kontrak</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Kontrak Dibuat</label>
                                    <input type="date" class="form-control" name="tanggal_kontrak_dibuat">
                                </div>
                                <div class="form-group">
                                    <label>Nilai Kontrak</label>
                                    <input type="text" class="form-control" name="nilai_kontrak_dalam_angka"
                                        id="nilai_kontrak_dalam_angka"
                                        value="<?= isset($detailKontrak['nilai_kontrak_dalam_angka']) ? number_format($detailKontrak['nilai_kontrak_dalam_angka'], 0, ',', '.') : '' ?>"
                                        placeholder="Masukkan Nilai Kontrak (Rp.xxx.xxx,-)">
                                </div>
                                <div class="form-group">
                                    <label>Setara Tunjangan Golongan/MKG</label>
                                    <input type="text" class="form-control" name="tunjangan_setara_golongan_mkg"
                                        value="<?= isset($detailKontrak['tunjangan_setara_golongan_mkg']) ? esc($detailKontrak['tunjangan_setara_golongan_mkg']) : '' ?>"
                                        placeholder="Masukkan Setara Tunjangan Golongan/MKG">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Mulai Kontrak</label>
                                    <input type="date" class="form-control" name="tanggal_mulai_kontrak"
                                        id="tanggalMulaiKontrak">
                                </div>
                                <div class="form-group">
                                    <label>Tanggal Selesai Kontrak</label>
                                    <input type="date" class="form-control" name="tanggal_selesai_kontrak"
                                        id="tanggalSelesaiKontrak">
                                </div>
                                <div class="form-group">
                                    <label>Jangka Waktu Kontrak (bulan)</label>
                                    <input type="text" class="form-control" name="jangka_kontrak_dalam_angka"
                                        id="jangkaKontrak" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="float-left mt-5">
                            <button class="btn btn-primary" type="button"
                                onclick="prevTab('dataPribadi')">Sebelumnya</button>
                        </div>
                        <div class="float-right mt-5">
                            <button class="btn btn-primary" type="button"
                                onclick="nextTab('informasiPekerjaan')">Selanjutnya</button>
                        </div>
                    </div>

                    <!-- Tab Pane: Informasi Kontrak Pekerjaan -->
                    <div class="tab-pane fade" id="informasiPekerjaan">
                        <h5>Informasi Lokasi Kerja</h5>
                        <hr>
                        <div class="row">
                            <?php $nama_puslit = session()->get('nama_puslit'); ?>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>PUSLIT</label>
                                    <input type="text" class="form-control" name="puslit" value="<?= $nama_puslit; ?>"
                                        readonly>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Divisi / Bagian</label>
                                    <input type="text" class="form-control" name="divisi_bagian"
                                        value="<?= isset($detailKontrak['divisi_bagian']) ? esc($detailKontrak['divisi_bagian']) : '' ?>"
                                        placeholder="Masukkan Divisi / Bagian">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Posisi Kerja</label>
                                    <input type="text" class="form-control" name="posisi_kerja"
                                        value="<?= isset($detailKontrak['posisi_kerja']) ? esc($detailKontrak['posisi_kerja']) : '' ?>">
                                </div>
                            </div>
                        </div>
                        <br>
                        <h5>Informasi Kontrak Pekerjaan</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tugas Umum Karyawan</label>
                                    <textarea class="form-control"
                                        name="tugas_umum_karyawan"><?= isset($detailKontrak['tugas_umum_karyawan']) ? esc($detailKontrak['tugas_umum_karyawan']) : '' ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nomor Nota Dinas</label>
                                    <input type="text" class="form-control" name="nomor_nota_dinas"
                                        value="<?= isset($detailKontrak['nomor_nota_dinas']) ? esc($detailKontrak['nomor_nota_dinas']) : '' ?>">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Nota Dinas</label>
                                    <input type="date" class="form-control" name="tanggal_nota_dinas"
                                        value="<?= isset($detailKontrak['tanggal_nota_dinas']) ? esc($detailKontrak['tanggal_nota_dinas']) : '' ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Perihal Nota Dinas</label>
                                    <input type="text" class="form-control" name="perihal_nomor_dinas"
                                        value="<?= isset($detailKontrak['perihal_nomor_dinas']) ? esc($detailKontrak['perihal_nomor_dinas']) : '' ?>"
                                        placeholder="Masukkan Perihal Nota Dinas">
                                </div>
                            </div>
                        </div>
                        <br>
                        <h5 class="mt-3">Informasi Atasan dan Jam Kerja</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Atasan Langsung Calon Karyawan</label>
                                    <input type="text" class="form-control" name="atasan_langsung_calon_karyawan"
                                        value="<?= isset($detailKontrak['atasan_langsung_calon_karyawan']) ? esc($detailKontrak['atasan_langsung_calon_karyawan']) : '' ?>"
                                        placeholder="Masukkan Atasan Langsung">
                                </div>
                                <div class="form-group">
                                    <label>Jumlah Hari Kerja Per Minggu</label>
                                    <input type="number" class="form-control" name="jumlah_hari_kerja_perminggu"
                                        value="<?= isset($detailKontrak['jumlah_hari_kerja_perminggu']) ? esc($detailKontrak['jumlah_hari_kerja_perminggu']) : '' ?>"
                                        placeholder="Masukkan Jumlah Hari Kerja">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Atasan Evaluator Calon Karyawan</label>
                                    <input type="text" class="form-control" name="atasan_evaluator_calon_karyawan"
                                        value="<?= isset($detailKontrak['atasan_evaluator_calon_karyawan']) ? esc($detailKontrak['atasan_evaluator_calon_karyawan']) : '' ?>"
                                        placeholder="Masukkan Atasan Evaluator">
                                </div>
                                <div class="form-group">
                                    <label>Jumlah Jam Kerja Per Minggu</label>
                                    <input type="number" class="form-control" name="jumlah_jam_kerja_perminggu"
                                        value="<?= isset($detailKontrak['jumlah_jam_kerja_perminggu']) ? esc($detailKontrak['jumlah_jam_kerja_perminggu']) : '' ?>"
                                        placeholder="Masukkan Jumlah Jam Kerja (Minggu)">
                                </div>
                            </div>
                        </div>
                        <h5 class="mt-3">Informasi Lingkup Pekerjaan</h5>
<hr>
<div class="row" id="lingkupPekerjaanContainer">
    <?php if (!empty($lingkupData)): ?>
        <?php foreach ($lingkupData as $index => $lingkup): ?>
            <div class="col-md-6 lingkup-field">
                <div class="form-group">
                    <label>Lingkup Pekerjaan <?= $index + 1 ?></label>
                    <input type="text" class="form-control" name="nama[]" 
                        value="<?= esc($lingkup['nama']) ?>" 
                        placeholder="Masukkan Lingkup Pekerjaan <?= $index + 1 ?>">
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-md-6 lingkup-field">
            <div class="form-group">
                <label>Lingkup Pekerjaan 1</label>
                <input type="text" class="form-control" name="nama[]" 
                    placeholder="Masukkan Lingkup Pekerjaan 1">
            </div>
        </div>
    <?php endif; ?>
</div>
<button type="button" class="btn btn-primary mt-2" id="tambahLingkupPekerjaanBtn">Tambah Lingkup Pekerjaan</button>

                        <h5 class="mt-5">Informasi Fasilitas</h5>
                        <hr>
                        <div class="alert alert-info" role="alert">
                            Pilih fasilitas
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" value="Tunjangan" id="tunjangan"
                                        name="nama_fasilitas[]" <?= in_array('Tunjangan', array_column($fasilitas, 'nama_fasilitas')) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="tunjangan">Tunjangan Hari Raya(THR) sesuai
                                        ketentuan yang berlaku</label>
                                </div>
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" value="Transportasi"
                                        id="transportasi" name="nama_fasilitas[]" <?= in_array('Transportasi', array_column($fasilitas, 'nama_fasilitas')) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="transportasi">Fasilitas Transportasi</label>
                                </div>
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" value="Akomodasi" id="akomodasi"
                                        name="nama_fasilitas[]" <?= in_array('Akomodasi', array_column($fasilitas, 'nama_fasilitas')) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="akomodasi">Fasilitas Akomodasi</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" value="Uang Makan" id="uangMakan"
                                        name="nama_fasilitas[]" <?= in_array('Uang Makan', array_column($fasilitas, 'nama_fasilitas')) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="uangMakan">Uang Makan</label>
                                </div>
                                <div class="form-check ml-4">
                                    <input class="form-check-input" type="checkbox" value="BPJS" id="bpjs"
                                        name="nama_fasilitas[]" <?= in_array('BPJS', array_column($fasilitas, 'nama_fasilitas')) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="bpjs">Program BPJS Ketenagakerjaan, yang
                                        terdiri dari Program Jaminan Kecelakaan Kerja (JKK), Program Jaminan Hari Tua
                                        (JHT)</label>
                                </div>
                            </div>
                        </div>

                        <div class="float-left mt-5">
                            <button class="btn btn-primary" type="button"
                                onclick="prevTab('informasiWaktu')">Sebelumnya</button>
                        </div>
                        <div class="float-right mt-5">
                            <button class="btn btn-secondary ml-2" type="submit" name="submit_action"
                                value="draft">Simpan Draft</button>
                            <button class="btn btn-success ml-2" type="submit" name="submit_action"
                                value="submit">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="docModal" tabindex="-1" role="dialog" aria-labelledby="docModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="docModalLabel">Dokumen</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- The content of the document will be displayed here -->
                <iframe id="docIframe" src="" style="width: 100%; height: 400px;" frameborder="0"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<style>
    .remove-lingkup {
        cursor: pointer;
        color: red;
        font-size: 20px;
        margin-left: 10px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const startDateInput = document.getElementById('tanggal_mulai_kontrak');
        const endDateInput = document.getElementById('tanggal_selesai_kontrak');
        const durationInput = document.getElementById('jangka_kontrak_dalam_angka');
        const viewDocBtn = document.getElementById('view-doc-btn');
        const nomorDakungSelect = document.getElementById('nomor_dakung');
        const docIframe = document.getElementById('docIframe');
        const docModal = new bootstrap.Modal(document.getElementById('docModal'));

        viewDocBtn.addEventListener('click', function () {
            const selectedOption = nomorDakungSelect.options[nomorDakungSelect.selectedIndex];
            const docUrl = selectedOption.getAttribute('data-url');

            if (docUrl) {
                // Set the source of the iframe and show the modal
                docIframe.src = docUrl;
            } else {
                docIframe.src = "";
            }
            docModal.show();
        });

        function calculateContractDuration() {
            const startDate = new Date(startDateInput.value);
            const endDate = new Date(endDateInput.value);

            if (!isNaN(startDate) && !isNaN(endDate)) {
                const durationInMonths = (endDate.getFullYear() - startDate.getFullYear()) * 12 + (endDate.getMonth() - startDate.getMonth());
                durationInput.value = durationInMonths + ' bulan';
            } else {
                durationInput.value = '';
            }
        }

        startDateInput.addEventListener('change', calculateContractDuration);
        endDateInput.addEventListener('change', calculateContractDuration);

        viewDocBtn.addEventListener('click', function () {
            const selectedOption = nomorDakungSelect.options[nomorDakungSelect.selectedIndex];
            const docUrl = selectedOption.getAttribute('data-url');

            if (docUrl) {
                // Set the source of the iframe and show the modal
                docIframe.src = docUrl;
            } else {
                docIframe.src = "";
            }
            docModal.show();
        });
    });

    function calculateContractDuration() {
        const startDate = new Date(document.getElementById('tanggalMulaiKontrak').value);
        const endDate = new Date(document.getElementById('tanggalSelesaiKontrak').value);

        if (startDate && endDate && startDate <= endDate) {
            const diffYears = endDate.getFullYear() - startDate.getFullYear();
            const diffMonths = (diffYears * 12) + (endDate.getMonth() - startDate.getMonth());

            document.getElementById('jangkaKontrak').value = diffMonths + ' bulan';
        } else {
            document.getElementById('jangkaKontrak').value = '';
        }
    }

    document.getElementById('tanggalMulaiKontrak').addEventListener('change', calculateContractDuration);
    document.getElementById('tanggalSelesaiKontrak').addEventListener('change', calculateContractDuration);

    document.addEventListener('DOMContentLoaded', (event) => {
        let lingkupCounter = 1;
        const lingkupContainer = document.getElementById('lingkupPekerjaanContainer');
        const tambahLingkupPekerjaanBtn = document.getElementById('tambahLingkupPekerjaanBtn');

        tambahLingkupPekerjaanBtn.addEventListener('click', () => {
            lingkupCounter++;
            const newLingkupDiv = document.createElement('div');
            newLingkupDiv.className = 'col-md-6';
            newLingkupDiv.innerHTML = `
            <div class="form-group">
                <label>Lingkup Pekerjaan ${lingkupCounter}</label>
                <input type="text" class="form-control" name="nama[]" placeholder="Masukkan Lingkup Pekerjaan ${lingkupCounter}">
            </div>
        `;
            lingkupContainer.appendChild(newLingkupDiv);
        });
    });

    viewDocBtn.addEventListener('click', function () {
        const selectedOption = nomorDakungSelect.options[nomorDakungSelect.selectedIndex];
        const docUrl = selectedOption.getAttribute('data-url');

        console.log("Generated Document URL:", docUrl); // Tambahkan ini untuk debugging

        if (docUrl) {
            // Set the source of the iframe and show the modal
            docIframe.src = docUrl;
        } else {
            docIframe.src = "";
        }
        docModal.show();
    });

    document.addEventListener('DOMContentLoaded', function () {
        const viewDocBtn = document.getElementById('view-doc-btn');
        const nomorDakungSelect = document.querySelector('select[name="puslit"]'); // Update selector if necessary
        const docIframe = document.getElementById('docIframe');

        viewDocBtn.addEventListener('click', function () {
            const selectedOption = nomorDakungSelect.options[nomorDakungSelect.selectedIndex];
            const docUrl = selectedOption.getAttribute('data-url');

            if (docUrl) {
                // Set the source of the iframe and show the modal
                docIframe.src = docUrl;
                $('#docModal').modal('show');
            } else {
                alert('Pilih dokumen terlebih dahulu.');
            }
        });
    });


    document.addEventListener('DOMContentLoaded', function () {
        const viewDocBtn = document.getElementById('view-doc-btn');
        const nomorDakungSelect = document.getElementById('nomor_dakung');

        viewDocBtn.addEventListener('click', function () {
            const selectedOption = nomorDakungSelect.options[nomorDakungSelect.selectedIndex];
            const docUrl = selectedOption.getAttribute('data-url');

            if (docUrl) {
                window.open(docUrl, '_blank'); // Open the document in a new tab
            } else {
                alert('Pilih dokumen terlebih dahulu.');
            }
        });
    });

    document.getElementById('dakung').addEventListener('change', function (event) {
        const fileName = event.target.files[0] ? event.target.files[0].name : 'Pilih file';
        document.querySelector('.custom-file-label').textContent = fileName;
    });


    document.getElementById('nilai_kontrak_dalam_angka').addEventListener('input', function (e) {
        var value = e.target.value.replace(/[^0-9]/g, '');
        if (value) {
            value = parseInt(value, 10).toLocaleString('id-ID');
            e.target.value = value;
        } else {
            e.target.value = '';
        }
    });

    function nextTab(tabId) {
        $('.nav-tabs a[href="#' + tabId + '"]').tab('show');
    }

    function prevTab(tabId) {
        var prevTabId = $('.nav-tabs .active').parent().prev().find('a').attr('href');
        $('.nav-tabs a[href="' + prevTabId + '"]').tab('show');
    }

    function tambahLingkup() {
        var container = document.getElementById('additionalLingkupPekerjaan');
        var index = container.getElementsByTagName('input').length + 1;

        var newInput = document.createElement('div');
        newInput.innerHTML = `<div class="form-group">
                            <label>Lingkup Pekerjaan ${index}</label>
                            <input type="text" class="form-control" name="nama[]" placeholder="Masukkan Lingkup Pekerjaan ${index}">
                          </div>`;

        container.appendChild(newInput);
    }

    function hapusLingkup(element) {
        element.parentElement.remove();
    }

    function hapusLingkup(element) {
        element.parentElement.remove();
    }

    // Fungsi untuk menyimpan data form ke sessionStorage
    function simpanDraft() {
        var formData = $('#formTambahKontrak').serializeArray();
        var dataToStore = {};
        $.each(formData, function (_, kv) {
            dataToStore[kv.name] = kv.value;
        });
        sessionStorage.setItem('formData', JSON.stringify(dataToStore));
    }

    // Fungsi untuk mengisi kembali form dari sessionStorage
    // Function to load form data from sessionStorage
    function isiFormDariStorage() {
        var storedData = sessionStorage.getItem('formData');
        if (storedData) {
            var formData = JSON.parse(storedData);
            $.each(formData, function (name, value) {
                $('[name="' + name + '"]').val(value);
            });
        }
    }

    // Call function to load form data on document ready
    $(document).ready(function () {
        isiFormDariStorage();
    });
</script>

<?= $this->endSection() ?>