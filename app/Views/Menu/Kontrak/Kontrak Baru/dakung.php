<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
Data Pendukung
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h6 class="text-muted mb-3"><i class="ti-file"></i> Data Pendukung</h6>
<div class="stretch-card">
  <div class="card">
    <div class="card-body">
      <div class="table-responsive pt-3">
        <h4 class="table-title mb-3">Dokumen Data Pendukung</h4>
        <br>
        <button type="button" class="btn btn-primary float-right"
                onclick="window.location.href='<?= site_url('/kontrak-baru/tambahdakung') ?>';" id="btnTambah">
                <i class="ti-plus"></i> Tambah
        </button>
        <br><br><br>
        <table class="table table-hover table-striped table-bordered">
          <thead class="thead-dark">
            <tr>
              <th>Id</th>
              <th>Nomor Dakung</th>
              <th>PUSLIT</th>
              <th>Bulan</th>
              <th>Tahun</th>
              <th class="dokumen-column">Dokumen</th>
            </tr>
          </thead>
          <tbody>
              <?php if (!empty($allDetailDakung) && is_array($allDetailDakung)) : ?>
                  <?php 
                  function getMonthName($monthNumber) {
                    $dateObj = DateTime::createFromFormat('!m', $monthNumber);
                    $formatter = new IntlDateFormatter('id_ID', IntlDateFormatter::FULL, IntlDateFormatter::NONE, null, null, 'MMMM');
                    return $formatter->format($dateObj);
                  }
                  foreach ($allDetailDakung as $index => $dakung) : ?>
                      <tr>
                          <td><?= $index + 1 ?></td>
                          <td><?= esc($dakung['nomor_dakung']) ?></td>
                          <td><?= esc($dakung['nama_puslit']) ?></td>
                          <td><?= esc(getMonthName($dakung['bulan'])) ?></td>
                          <td><?= esc($dakung['tahun']) ?></td>
                          <td class="dokumen-column">
                              <button class="btn btn-info btn-sm" onclick="viewDocument('<?= base_url('uploads/' . $dakung['dokumen']) ?>')">
                                  <i class="fas fa-file-alt"></i> Lihat <br> Dokumen
                              </button>
                          </td>
                      </tr>
                  <?php endforeach; ?>
              <?php else : ?>
                  <tr>
                      <td colspan="5" class="text-center">Tidak ada data pendukung yang tersedia.</td>
                  </tr>
              <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal for Viewing Document -->
<div class="modal fade" id="documentModal" tabindex="-1" role="dialog" aria-labelledby="documentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="documentModalLabel">Dokumen</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <iframe id="documentFrame" src="" width="100%" height="500px"></iframe>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
function viewDocument(url) {
    document.getElementById('documentFrame').src = url;
    $('#documentModal').modal('show');
}
</script>

<style>
.dokumen-column {
    width: 15%;
    text-align: center;
}

.table-title {
    font-weight: bold;
    color: #2c3e50;
}

.table-hover tbody tr:hover {
    background-color: #f1f1f1;
}

.table th, .table td {
    vertical-align: middle;
}

.thead-dark th {
    background-color: #343a40;
    color: #fff;
}

.btn-info {
    background-color: #17a2b8;
    border-color: #17a2b8;
}

.btn-info:hover {
    background-color: #138496;
    border-color: #117a8b;
}
</style>

<?= $this->endSection() ?>
