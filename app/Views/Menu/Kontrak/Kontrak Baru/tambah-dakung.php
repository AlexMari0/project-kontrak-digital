<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
Tambah Kontrak Baru
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container-fluid">
     <h6 class="text-muted mb-3"><i class="ti-file"></i> Tambah Dokumen Data Pendukung</h6>

     <div class="card">
          <div class="card-body">
               <form action="<?= site_url('/tambah-kontrak/storedakung') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <!-- Form Content -->
                    <div class="row">
                         <div class="col-md-6">
                              <div class="form-group">
                                   <label>Nomor Dakung</label>
                                   <input type="text" class="form-control" name="nomor_dakung"
                                        value="<?= isset($dataPribadi['nomor_dakung']) ? esc($dataPribadi['nomor_dakung']) : '' ?>"
                                        placeholder="Masukkan Nomor Dakung">
                              </div>
                              <div class="form-group">
                                   <label>Bulan</label>
                                   <select class="form-control" name="bulan" required>
                                        <option value="">Pilih Bulan</option>
                                        <?php
                            $months = [
                                '01' => 'Januari',
                                '02' => 'Februari',
                                '03' => 'Maret',
                                '04' => 'April',
                                '05' => 'Mei',
                                '06' => 'Juni',
                                '07' => 'Juli',
                                '08' => 'Agustus',
                                '09' => 'September',
                                '10' => 'Oktober',
                                '11' => 'November',
                                '12' => 'Desember'
                            ];
                            foreach ($months as $num => $name) {
                                echo "<option value=\"$num\">$name</option>";
                            }
                            ?>
                                   </select>
                              </div>
                              <div class="form-group">
                                   <label>Tahun</label>
                                   <select class="form-control" name="tahun" required>
                                        <option value="">Pilih Tahun</option>
                                        <?php
                            $currentYear = date('Y');
                            for ($year = $currentYear; $year >= 2000; $year--) {
                                echo "<option value=\"$year\">$year</option>";
                            }
                            ?>
                                   </select>
                              </div>
                         </div>
                         <div class="col-md-6">
                              <div class="form-group">
                                   <label>PUSLIT</label>
                                   <select class="form-control" name="puslit">
                                        <option value="">Pilih PUSLIT</option>
                                        <?php foreach ($puslit as $puslitt): ?>
                                        <option value="<?= $puslitt['puslit_id']; ?>"><?= $puslitt['nama_puslit']; ?>
                                        </option>
                                        <?php endforeach; ?>
                                   </select>
                              </div>
                              <div class="form-group">
                                   <label>Upload Dokumen (PDF, DOCX, EXCEL, CSV)</label>
                                   <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="dokumen" name="dokumen"
                                             accept=".pdf,.docx,.xlsx,.xls,.csv" required>
                                        <label class="custom-file-label" for="dokumen">Pilih file</label>
                                   </div>
                              </div>
                         </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="float-right mt-5">
                         <button class="btn btn-success ml-2" type="submit" name="submit_action"
                              value="submit">Submit</button>
                    </div>
               </form>
          </div>
     </div>
</div>

<script>
     document.querySelector('.custom-file-input').addEventListener('change', function (e) {
          var fileName = document.getElementById("dokumen").files[0].name;
          var nextSibling = e.target.nextElementSibling
          nextSibling.innerText = fileName
     })
</script>

<?= $this->endSection() ?>