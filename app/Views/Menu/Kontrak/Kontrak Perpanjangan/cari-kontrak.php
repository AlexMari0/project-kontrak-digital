<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
Tambah Kontrak Perpanjangan
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="col-lg-12 stretch-card mb-3">
    <div class="card">
        <div class="card-body">
            <h6>Kontrak Perpanjangan / Cari Kontrak</h6>
        </div>
    </div>
</div>

<div class="col-lg-12 stretch-card mb-3">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?= base_url('kontrak/search') ?>">
                <div class="form-group">
                    <label for="nomor_kontrak">Nomor Kontrak</label>
                    <input type="text" class="form-control" id="nomor_kontrak" name="nomor_kontrak" placeholder="Masukkan Nomor Kontrak" required>
                </div>
                <div class="form-group">
                    <label for="tanggal_kontrak_dibuat">Tanggal Kontrak Dibuat</label>
                    <input type="date" class="form-control" id="tanggal_kontrak_dibuat" name="tanggal_kontrak_dibuat" required>
                </div>
                <button type="submit" class="btn btn-primary">Cari Kontrak</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
