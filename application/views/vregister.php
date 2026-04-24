<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PT. Abid Karya Konveksi</title>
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
            background-color: #080710;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            padding: 40px 20px; 
        }

        /* Blurry Shapes Background */
        .background {
            width: 500px;
            height: 500px;
            position: fixed;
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
            filter: blur(80px);
        }

        .shape:first-child {
            background: linear-gradient(#1845ad, #23a2f6);
            left: -150px;
            top: -100px;
        }

        .shape:last-child {
            background: linear-gradient(to right, #ff512f, #f09819);
            right: -100px;
            bottom: -100px;
        }

        /* Glassmorphism Form Container - Dibuat lebih lebar */
        .glass-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 40px rgba(8, 7, 16, 0.6);
            border-radius: 20px;
            padding: 40px 45px;
            width: 650px; /* Diperlebar untuk 2 kolom */
            max-width: 100%;
            position: relative;
            z-index: 1;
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
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        /* Success Message Styling */
        .success-alert {
            background: rgba(46, 204, 113, 0.15);
            border: 1px solid rgba(46, 204, 113, 0.3);
            color: #2ecc71;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            text-align: center;
            margin-bottom: 25px;
        }

        /* Layout Horizontal (CSS Grid) */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr; /* Membagi jadi 2 kolom sama besar */
            column-gap: 20px; /* Jarak antar kolom kiri-kanan */
            row-gap: 15px; /* Jarak antar baris atas-bawah */
        }

        /* Alamat dibuat full width */
        .full-width {
            grid-column: span 2;
        }

        /* Form Elements */
        .input-group label {
            display: block;
            color: #e5e5e5;
            font-size: 13px;
            font-weight: 400;
            margin-bottom: 6px;
        }

        .input-group input {
            width: 100%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px 15px;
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
        .btn-register {
            width: 100%;
            background: #ffffff;
            color: #080710;
            padding: 14px 0;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            margin-top: 25px;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            background: #e5e5e5;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 255, 255, 0.2);
        }

        /* Login Link */
        .login-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #c0c0c0;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }

        .login-link:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        /* Responsive UI untuk Mobile */
        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr; /* Berubah jadi 1 kolom di layar HP */
            }
            .full-width {
                grid-column: span 1;
            }
            .glass-card {
                padding: 30px 25px;
            }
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
        
        <!-- Nama Perusahaan -->
        <div class="brand-name">PT. Abid Karya Konveksi</div>
        <h2>Register</h2>

        <!-- Notifikasi Success -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="success-alert">
                <?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <!-- Notifikasi Error (Username Duplikat) -->
        <?php if($this->session->flashdata('error')): ?>
            <div style="background: rgba(255, 77, 77, 0.15); border: 1px solid rgba(255, 77, 77, 0.3); color: #ff6b6b; padding: 12px; border-radius: 8px; font-size: 13px; text-align: center; margin-bottom: 25px;">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <!-- Form Register Horizontal -->
        <form method="post" action="<?= site_url('auth/register_action') ?>">
            <input type="hidden" name="redirect_to" value="<?= isset($redirect_to) ? htmlspecialchars($redirect_to, ENT_QUOTES, 'UTF-8') : '' ?>">
            
            <div class="form-grid">
                
                <!-- Kolom Kiri -->
                <div class="input-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" placeholder="Masukkan nama" required autocomplete="off">
                </div>

                <!-- Kolom Kanan -->
                <div class="input-group">
                    <label for="no_hp">No HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="no_hp" placeholder="Contoh: 08123456789" required autocomplete="on">
                </div>

                <!-- Full Width -->
                <div class="input-group full-width">
                    <label for="alamat">Alamat</label>
                    <input type="text" name="alamat" id="alamat" placeholder="Masukkan alamat lengkap" required autocomplete="on">
                </div>

                <!-- Kolom Kiri -->
                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" placeholder="Buat username" required autocomplete="off">
                </div>

                <!-- Kolom Kanan -->
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Buat password" required>
                </div>

            </div> <!-- End of Form Grid -->

            <button type="submit" class="btn-register">Daftar</button>
        </form>

        <!-- Link Login -->
        <a href="<?= site_url('auth' . (!empty($redirect_to) ? '?redirect=' . rawurlencode($redirect_to) : '')) ?>" class="login-link">Sudah punya akun? <b>Login</b></a>
    </div>

    

</body>
</html>
