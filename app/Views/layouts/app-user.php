<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $this->renderSection('title') ?></title>
    <link rel="stylesheet" href="<?= base_url('vendors/feather/feather.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('vendors/ti-icons/css/themify-icons.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('vendors/css/vendor.bundle.base.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('vendors/datatables.net-bs4/dataTables.bootstrap4.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('js/select.dataTables.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('css/vertical-layout-light/style.css'); ?>">
    <link rel="shortcut icon" href="<?= base_url('images/favicon.png'); ?>" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .nav-category {
            margin-top: 20px;
            font-size: 14px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: bold;
            padding: 10px 15px;
        }

        .separator {
            border-top: 1px dashed #dee2e6;
            margin-bottom: 15px;
        }

        .nav-header {
            text-align: center;
        }

        .sidebar,
    .nav-category {
        transition: all 0.3s ease;
    }
    </style>
</head>

<body>
    <div class="container-scroller">
        <?= $this->include('partials/topbar-user') ?>
        <div class="container-fluid page-body-wrapper">
            <?= $this->include('partials/sidebar-user') ?>
            <div class="main-panel">
                <div class="content-wrapper">
                    <?= $this->renderSection('content') ?>
                </div>
                <!-- Footer -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">© 2024 PT. Riset Perkebunan Nusantara </span>
                        <span class="text-muted text-center text-sm-right d-block d-sm-inline-block">© 2024 Institut Teknologi Del </span>
                    </div>
                </footer>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script src="<?= base_url('vendors/js/vendor.bundle.base.js'); ?>"></script>
    <script src="<?= base_url('vendors/chart.js/Chart.min.js'); ?>"></script>
    <script src="<?= base_url('vendors/datatables.net/jquery.dataTables.js'); ?>"></script>
    <script src="<?= base_url('vendors/datatables.net-bs4/dataTables.bootstrap4.js'); ?>"></script>
    <script src="<?= base_url('js/dataTables.select.min.js'); ?>"></script>
    <script src="<?= base_url('js/off-canvas.js'); ?>"></script>
    <script src="<?= base_url('js/hoverable-collapse.js'); ?>"></script>
    <script src="<?= base_url('js/template.js'); ?>"></script>
    <script src="<?= base_url('js/settings.js'); ?>"></script>
    <script src="<?= base_url('js/todolist.js'); ?>"></script>
    <script src="<?= base_url('js/dashboard.js'); ?>"></script>
    <script src="<?= base_url('js/Chart.roundedBarCharts.js'); ?>"></script>

    <script>
        $(document).ready(function() {
            $('.table').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "pageLength": 10,
                "lengthMenu": [5, 10, 25, 50, 75, 100]
            });
        });

        <?php if (session()->getFlashdata('success')) : ?>
            toastr.success('<?= session()->getFlashdata('success') ?>');
        <?php endif; ?>

        <?php if (session()->getFlashdata('info')) : ?>
            toastr.info('<?= session()->getFlashdata('info') ?>');
        <?php endif; ?>

        <?php if (session()->getFlashdata('warning')) : ?>
            toastr.warning('<?= session()->getFlashdata('warning') ?>');
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            toastr.error('<?= session()->getFlashdata('error') ?>');
        <?php endif; ?>

        document.getElementById('confirmKirim').addEventListener('click', function() {
            const selectedContracts = document.querySelectorAll('.contract-checkbox:checked');
            if (selectedContracts.length > 0) {
                const anyKoreksi = Array.from(selectedContracts).some(checkbox => {
                    const contractRow = checkbox.closest('tr');
                    return contractRow.querySelector('.badge').textContent === 'Koreksi Oleh SDM & TI dari RDL';
                });
                if (anyKoreksi) {
                    document.getElementById('contractsForm').action = '<?= site_url('/list-disetujui') ?>';
                }
                document.getElementById('contractsForm').submit();
            } else {
                alert('Pilih setidaknya satu kontrak untuk dikirim.');
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const minimizeButton = document.querySelector('.navbar-toggler');
            const sidebar = document.querySelector('.sidebar');

            minimizeButton.addEventListener('click', function() {
                sidebar.classList.toggle('minimized');
            });
        });
    </script>
<script>
    $(document).ready(function() {
        const mainMenuSpan = document.getElementById('main-menu-span');
        const navbarToggler = document.querySelector('.navbar-toggler');
        let sidebarMinimized = document.body.classList.contains('sidebar-icon-only');

        function toggleMainMenu() {
            if (sidebarMinimized) {
                mainMenuSpan.style.opacity = '0';
                setTimeout(() => {
                    mainMenuSpan.style.display = 'none';
                }, 0);
            } else {
                mainMenuSpan.style.display = 'block';
                setTimeout(() => {
                    mainMenuSpan.style.opacity = '1';
                }, 0);
            }
        }

        function toggleSidebar() {
            if (sidebarMinimized) {
                document.body.classList.remove('sidebar-icon-only');
                sidebarMinimized = false;
                mainMenuSpan.style.display = 'block';
                setTimeout(() => {
                    mainMenuSpan.style.opacity = '1';
                }, -100);
            } else {
                document.body.classList.add('sidebar-icon-only');
                sidebarMinimized = true;
                mainMenuSpan.style.opacity = '0';
                setTimeout(() => {
                    mainMenuSpan.style.display = 'none';
                }, 0);
            }
        }

        navbarToggler.addEventListener('click', function() {
            sidebarMinimized = !sidebarMinimized;
            toggleMainMenu();
        });

        mainMenuSpan.addEventListener('dblclick', function() {
            toggleSidebar();
        });

        // Initial check
        toggleMainMenu();
    });
</script>

</body>

</html>