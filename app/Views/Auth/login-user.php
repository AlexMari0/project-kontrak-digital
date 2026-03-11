<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login User | PT RPN</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="<?= base_url('images/favicon.png') ?>" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        body {
            background: url('<?= base_url('images/background.png') ?>') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            color: #fff;
            position: relative;
        }

        .background-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            z-index: 1;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            z-index: 2;
            position: relative;
            color: black;
        }

        .form-label {
            color: #333;
        }

        .absolute-icon {
            left: 10px;
        }

        .header-text {
            font-size: 1.5rem;
        }

        .header-text span {
            font-size: 1.7rem;
            font-weight: bold;
        }

        .header-container {
            text-align: center;
            z-index: 2;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center">
    <div class="background-overlay"></div>
    <div class="flex flex-col items-center z-3 relative">
        <div class="header-container mb-8">
            <img src="https://penilaiankaryawan-qa.rpn.co.id/assets/logo/puslit-glow.png" class="mx-auto mb-2" style="width: 550px;">
            <h4 class="header-text">E-CONTRACT USER<span>PT RPN</span></h4>
        </div>
        <div class="login-container">
            <h5 class="text-gray-300 font-semibold mb-9 text-center form-label">Masukkan Kredensial Anda</h5>
            <form class="pt-3" action="<?= base_url('/auth/login/user') ?>" method="post">
                <div class="mb-4 relative">
                    <label for="nomor_ktp" class="block form-label">Nomor KTP</label>
                    <div class="flex items-center">
                        <span class="absolute left-3 text-gray-400"><i class="fas fa-id-card absolute-icon"></i></span>
                        <input type="text" name="nomor_ktp" id="nomor_ktp" class="w-full pl-10 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Masukkan nomor KTP anda" required>
                    </div>
                </div>
                <div class="mb-6 relative">
                    <label for="token" class="block form-label">Token</label>
                    <div class="flex items-center">
                        <span class="absolute left-3 text-gray-400"><i class="fas fa-key absolute-icon"></i></span>
                        <input type="password" name="token" id="token" class="w-full pl-10 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500" placeholder="Masukkan token anda" required>
                    </div>
                </div>
                <div class="mb-4">
                    <button type="submit" class="w-full py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Login</button>
                </div>
                <div class="my-4 border-t border-dashed border-gray-300"></div>
                <div class="text-center text-gray-700">
                    Lupa kata sandi? <a href="" class="font-bold text-blue-600 hover:underline">Atur ulang</a>
                </div>
            </form>
        </div>
    </div>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        <?php if(session()->getFlashdata('success')): ?>
            toastr.success('<?= session()->getFlashdata('success') ?>');
        <?php endif; ?>

        <?php if(session()->getFlashdata('info')): ?>
            toastr.info('<?= session()->getFlashdata('info') ?>');
        <?php endif; ?>

        <?php if(session()->getFlashdata('warning')): ?>
            toastr.warning('<?= session()->getFlashdata('warning') ?>');
        <?php endif; ?>

        <?php if(session()->getFlashdata('error')): ?>
            toastr.error('<?= session()->getFlashdata('error') ?>');
        <?php endif; ?>
    </script>
</body>

</html>