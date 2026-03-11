<style>
    .nav-category {
        font-size: 14px;
        color: #6c757d;
        text-transform: uppercase;
        font-weight: bold;
    }

    .separator {
        border-top: 1px dashed #dee2e6;
    }

    .nav-header {
        text-align: center;
    }
</style>
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <div class="nav-header">
            <p id="main-menu-span" class="nav-category">
                <?php
                $session = session();
                $role_id = $session->get('role_id');
                $nama_puslit = $session->get('nama_puslit');
                if ($role_id == 1) {
                    echo 'SuperAdmin';
                } elseif ($role_id == 3) {
                    echo 'SDM & TI';
                } elseif ($role_id == 4) {
                    echo 'Kepala Divisi';
                } elseif ($role_id == 5) {
                    echo 'SEVP BS';
                } elseif ($role_id == 2) {
                    echo 'PUSLIT';
                    if ($nama_puslit) {
                        echo ' - ' . $nama_puslit;
                    }
                }
                ?>
            </p>
            <div class="separator"></div>
        </div>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/dashboard'); ?>">
                <i class="fas fa-tachometer-alt menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>
        <?php $session = session(); ?>
        <?php $role_id = $session->get('role_id'); ?>
        <?php if ($role_id == 1) : ?>
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#data-master" aria-expanded="false" aria-controls="data-master">
                <i class="fas fa-database menu-icon"></i>
                <span style="margin-left: 5px;" class="menu-title">Data Master</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="data-master">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="<?= site_url('/datamaster-admin'); ?>">Admin</a></li>
                    <li class="nav-item"> <a class="nav-link" href="<?= site_url('/datamaster-puslit'); ?>">Puslit</a></li>
                </ul>
            </div>
        </li>
        <?php elseif ($role_id == 2) : ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/kontrak-baru'); ?>">
                <i class="fas fa-file-contract menu-icon"></i>
                <span style="margin-left: 5px;" class="menu-title">Kontrak Baru</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/kontrak-perpanjangan'); ?>">
                <i class="fas fa-file-upload menu-icon"></i>
                <span style="margin-left: 5px;" class="menu-title">Kontrak <br> Perpanjangan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/list-kontrak'); ?>">
                <i class="fas fa-file-upload menu-icon"></i>
                <span style="margin-left: 5px;" class="menu-title">Riwayat</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/kontrak-baru/dakung'); ?>">
                <i class="fas fa-folder-open menu-icon"></i>
                <span class="menu-title">Dokumen <br> Pendukung</span>
            </a>
        </li>

        <?php elseif ($role_id == 3) : ?>
        <p style="margin-left:15px; margin-top: 20px;" id="main-menu-span" class="nav-category">
            Perlu Approval
        </p>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('list-dari-puslit'); ?>">
                <i class="fas fa-file-alt menu-icon"></i>
                <span class="menu-title">Kontrak dari Puslit</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/list-dari-rdl'); ?>">
                <i class="fas fa-file-alt menu-icon"></i>
                <span class="menu-title">Kontrak dari RDL</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/list-disetujui'); ?>">
                <i class="fas fa-file-alt menu-icon"></i>
                <span class="menu-title">Kontrak Disetujui <br> SDM & TI</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/list-ditolak-dari-kadiv'); ?>">
                <i class="fas fa-file-excel menu-icon"></i>
                <span class="menu-title">Kontrak Ditolak <br> Kepala Divisi</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/list-ditolak-dari-sevpbs'); ?>">
                <i class="fas fa-file-excel menu-icon"></i>
                <span class="menu-title">Kontrak Ditolak <br> SEVP BS</span>
            </a>
        </li>
        <p style="margin-left:15px; margin-top: 20px;" id="main-menu-span" class="nav-category">
            Riwayat Approval
        </p>
        <li class="nav-item">
            <a class="nav-link" href="">
                <i class="fas fa-file-excel menu-icon"></i>
                <span class="menu-title">Kontrak Dikirim</span>
            </a>
        </li>

        <?php elseif ($role_id == 4) : ?>
        <p style="margin-left:15px; margin-top: 20px;" id="main-menu-span" class="nav-category">
            Perlu Approval
        </p>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/list-kontrak-kadiv'); ?>">
                <i class="fas fa-file-signature menu-icon"></i>
                <span class="menu-title">List Kontrak</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/list-disetujui-kadiv'); ?>">
                <i class="fas fa-thumbs-up menu-icon"></i>
                <span class="menu-title">List Disetujui</span>
            </a>
        </li>
        <p style="margin-left:15px; margin-top: 20px;" id="main-menu-span" class="nav-category">
            Riwayat
        </p>
        <li class="nav-item">
            <a class="nav-link" href="">
                <i class="fas fa-file-excel menu-icon"></i>
                <span style="margin-left: 5px;" class="menu-title">Kontrak Dikirim</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/list-ditolak-kadiv'); ?>">
                <i class="fas fa-file-excel menu-icon"></i>
                <span style="margin-left: 5px;" class="menu-title">Kontrak Ditolak</span>
            </a>
        </li>

        <?php elseif ($role_id == 5) : ?>
        <p style="margin-left:15px; margin-top: 20px;" id="main-menu-span" class="nav-category">
            Perlu Approval
        </p>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/list-sevp'); ?>">
                <i class="fas fa-file-alt menu-icon"></i>
                <span style="margin-left: 5px;" class="menu-title">List Kontrak</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/list-tanda-tangan'); ?>">
                <i class="fas fa-file-signature menu-icon"></i>
                <span class="menu-title">Kontrak Tertanda <br> Tangan</span>
            </a>
        </li>
        <p style="margin-left:15px; margin-top: 20px;" id="main-menu-span" class="nav-category">
            Riwayat
        </p>
        <li class="nav-item">
            <a class="nav-link" href="">
                <i class="fas fa-file-excel menu-icon"></i>
                <span style="margin-left: 5px;" class="menu-title">Kontrak Dikirim</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('/list-ditolak-sevp'); ?>">
                <i class="fas fa-file-excel menu-icon"></i>
                <span style="margin-left: 5px;" class="menu-title">Kontrak Ditolak</span>
            </a>
        </li>
        <?php endif; ?>
    </ul>
</nav>