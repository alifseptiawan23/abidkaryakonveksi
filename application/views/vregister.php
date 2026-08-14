<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PT. Abid Karya Konveksi</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="<?= base_url('assets/css/auth/register.css') ?>" rel="stylesheet">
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
            <div class="error-alert">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <!-- Form Register Horizontal -->
        <form method="post" action="<?= site_url('auth/register_action') ?>">
            <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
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

                <div class="input-group full-width">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="nama@email.com" required autocomplete="email">
                </div>

                <!-- Full Width -->
                <div class="input-group full-width">
                    <label for="alamat">Alamat</label>
                    <input type="text" name="alamat" id="alamat" placeholder="Masukkan alamat lengkap" required autocomplete="on">
                </div>

                <!-- Kolom Kiri -->
                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" placeholder="Buat username" minlength="3" maxlength="50" pattern="[A-Za-z0-9_]+" required autocomplete="username">
                </div>

                <!-- Kolom Kanan -->
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Minimal 8 karakter" minlength="8" required autocomplete="new-password">
                </div>

            </div> <!-- End of Form Grid -->

            <button type="submit" class="btn-register">Daftar</button>
        </form>

        <!-- Link Login -->
        <a href="<?= site_url('auth' . (!empty($redirect_to) ? '?redirect=' . rawurlencode($redirect_to) : '')) ?>" class="login-link">Sudah punya akun? <b>Login</b></a>
    </div>

    

</body>
</html>
