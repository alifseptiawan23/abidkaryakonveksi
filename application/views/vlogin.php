<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PT. Abid Karya Konveksi</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #080710; /* Latar belakang gelap */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden; /* Mencegah scroll karena blurry shapes */
        }

        /* Blurry Shapes Background */
        .background {
            width: 430px;
            height: 520px;
            position: absolute;
            transform: translate(-50%, -50%);
            left: 50%;
            top: 50%;
            z-index: 0;
        }

        .shape {
            height: 200px;
            width: 200px;
            position: absolute;
            border-radius: 50%;
            filter: blur(80px); /* Efek blur pada shape */
        }

        .shape:first-child {
            background: linear-gradient(#1845ad, #23a2f6);
            left: -80px;
            top: -80px;
        }

        .shape:last-child {
            background: linear-gradient(to right, #ff512f, #f09819);
            right: -30px;
            bottom: -80px;
        }

        /* Glassmorphism Form Container */
        .glass-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 40px rgba(8, 7, 16, 0.6);
            border-radius: 20px;
            padding: 50px 35px;
            width: 400px;
            max-width: 90%;
            position: relative;
            z-index: 1;
        }

        .brand-logo-wrap {
            display: flex;
            justify-content: center;
            margin-bottom: 14px;
        }

        .brand-logo {
            width: 110px;
            height: auto;
            display: block;
            object-fit: contain;
        }

        /* Nama Perusahaan Styling */
        .brand-name {
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .glass-card h2 {
            font-size: 32px;
            font-weight: 600;
            text-align: center;
            color: #ffffff;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        /* Error Message Styling */
        .error-alert {
            background: rgba(255, 77, 77, 0.15);
            border: 1px solid rgba(255, 77, 77, 0.3);
            color: #ff6b6b;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            text-align: center;
            margin-bottom: 25px;
        }

        /* Form Elements */
        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            color: #e5e5e5;
            font-size: 14px;
            font-weight: 400;
            margin-bottom: 8px;
        }

        .input-group input {
            width: 100%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 14px 15px;
            border-radius: 8px;
            color: #ffffff;
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            border-color: #23a2f6;
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 0 10px rgba(35, 162, 246, 0.3);
        }

        /* Button Styling */
        .btn-login {
            width: 100%;
            background: #ffffff;
            color: #080710;
            padding: 14px 0;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: #e5e5e5;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 255, 255, 0.2);
        }

        .btn-google {
            width: 100%;
            display: block;
            text-align: center;
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            padding: 13px 0;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            cursor: pointer;
            margin-top: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-google:hover {
            background: rgba(255, 255, 255, 0.14);
            transform: translateY(-2px);
        }

        /* Register Link */
        .register-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #c0c0c0;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }

        .register-link:hover {
            color: #ffffff;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- Shape Blurry di Belakang -->
    <div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <!-- Container Form Glassmorphism -->
    <div class="glass-card">
        <div class="brand-logo-wrap">
            <img src="<?= base_url('assets/img/brand/logo-abid-karya-warna-2.png') ?>" alt="Logo Abid Karya" class="brand-logo">
        </div>
        
        <!-- Nama Perusahaan -->
        <div class="brand-name">PT. Abid Karya Konveksi</div>
        <h2>Login</h2>

        <!-- Notifikasi Error CodeIgniter -->
        <?php if($this->session->flashdata('error')): ?>
            <div class="error-alert">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form method="post" action="<?= site_url('auth/login_action') ?>">
            <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
            <input type="hidden" name="redirect_to" value="<?= isset($redirect_to) ? htmlspecialchars($redirect_to, ENT_QUOTES, 'UTF-8') : '' ?>">
            
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Masukkan username" required autocomplete="off">
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <a href="<?= site_url('auth/google' . (!empty($redirect_to) ? '?redirect=' . rawurlencode($redirect_to) : '')) ?>" class="btn-google">Login dengan Google</a>

        <!-- Link Daftar -->
        <a href="<?= site_url('auth/register' . (!empty($redirect_to) ? '?redirect=' . rawurlencode($redirect_to) : '')) ?>" class="register-link">Belum punya akun? <b>Daftar</b></a>
    </div>

</body>
</html>
