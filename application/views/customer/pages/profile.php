<?php
$profile = isset($profile) ? $profile : NULL;
$redirect_to = isset($redirect_to) ? $redirect_to : '';
$display_name = $profile && !empty($profile->nama_lengkap) ? $profile->nama_lengkap : ($profile && !empty($profile->username) ? $profile->username : 'Customer');
$is_google_account = $profile && !empty($profile->google_id);
$missing_items = array();

if (!$profile || trim((string) $profile->nama_lengkap) === '') {
    $missing_items[] = 'Nama lengkap';
}

if (!$profile || trim((string) $profile->email) === '') {
    $missing_items[] = 'Email';
}

if (!$profile || trim((string) $profile->alamat) === '') {
    $missing_items[] = 'Alamat';
}

if (!$profile || trim((string) $profile->no_wa) === '') {
    $missing_items[] = 'No WhatsApp';
}
?>

<section class="page-header-card accent">
    <div>
        <span class="section-kicker">Profil Customer</span>
        <h2>Lengkapi data diri sebelum membuat pesanan.</h2>
        <p>Data ini dipakai untuk invoice, riwayat pesanan, dan memudahkan admin menghubungi Anda saat order diproses.</p>
    </div>
    <div class="header-stat-boxes">
        <div>
            <strong><?php echo !empty($profile_complete) ? 'OK' : count($missing_items); ?></strong>
            <span><?php echo !empty($profile_complete) ? 'Profil lengkap' : 'Data kosong'; ?></span>
        </div>
    </div>
</section>

<section class="profile-overview">
    <div class="profile-identity">
        <div class="profile-avatar"><?php echo htmlspecialchars(strtoupper(substr($display_name, 0, 1)), ENT_QUOTES, 'UTF-8'); ?></div>
        <div>
            <span class="section-kicker">Akun Customer</span>
            <h3><?php echo htmlspecialchars($display_name, ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?php echo htmlspecialchars($profile && !empty($profile->email) ? $profile->email : 'Email belum tersedia', ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </div>
    <div class="profile-badges">
        <span class="status-chip"><?php echo $is_google_account ? 'Login Google' : 'Login Manual'; ?></span>
        <span class="status-chip"><?php echo !empty($profile_complete) ? 'Profil lengkap' : 'Perlu dilengkapi'; ?></span>
    </div>
</section>

<section class="content-card profile-card">
    <div class="section-heading">
        <div>
            <span class="section-kicker">Data Diri</span>
            <h3>Informasi untuk transaksi</h3>
        </div>
    </div>

    <?php if (!empty($profile_error)): ?>
        <div class="alert alert-danger customer-inline-alert"><?php echo htmlspecialchars($profile_error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if (!empty($profile_success)): ?>
        <div class="alert alert-success customer-inline-alert"><?php echo htmlspecialchars($profile_success, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if (empty($profile_complete)): ?>
        <div class="profile-warning">
            <strong>Lengkapi dulu:</strong>
            <span><?php echo htmlspecialchars(implode(', ', $missing_items), ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
    <?php endif; ?>

    <form action="<?php echo site_url('user/update_profile'); ?>" method="post" class="profile-form">
        <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
        <input type="hidden" name="redirect_to" value="<?php echo htmlspecialchars($redirect_to, ENT_QUOTES, 'UTF-8'); ?>">

        <div class="profile-grid">
            <div class="customer-field">
                <label>Username</label>
                <input type="text" class="customer-input" value="<?php echo htmlspecialchars($profile && !empty($profile->username) ? $profile->username : '-', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                <small class="profile-field-note">Username akun di sistem.</small>
            </div>

            <div class="customer-field">
                <label for="email">Email <span class="required-mark">*</span> <?php echo $is_google_account ? '<span class="source-label">dari Google</span>' : ''; ?></label>
                <?php if ($is_google_account): ?>
                    <input type="email" id="email" class="customer-input" value="<?php echo htmlspecialchars($profile && !empty($profile->email) ? $profile->email : '-', ENT_QUOTES, 'UTF-8'); ?>" readonly>
                <?php else: ?>
                    <input type="email" name="email" id="email" class="customer-input" value="<?php echo htmlspecialchars($profile && !empty($profile->email) ? $profile->email : '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="nama@email.com" required>
                <?php endif; ?>
                <small class="profile-field-note"><?php echo $is_google_account ? 'Email ditarik otomatis dari akun Google dan tidak perlu diisi manual.' : 'Isi email aktif untuk akun manual.'; ?></small>
            </div>

            <div class="customer-field">
                <label for="nama_lengkap">Nama Lengkap <span class="required-mark">*</span> <?php echo $is_google_account ? '<span class="source-label">dari Google</span>' : ''; ?></label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" class="customer-input" value="<?php echo htmlspecialchars($profile && !empty($profile->nama_lengkap) ? $profile->nama_lengkap : '', ENT_QUOTES, 'UTF-8'); ?>" required>
                <small class="profile-field-note"><?php echo $is_google_account ? 'Nama diisi otomatis dari Google saat pertama login, tetap bisa disesuaikan.' : 'Isi nama sesuai data pemesan.'; ?></small>
            </div>

            <div class="customer-field">
                <label for="no_wa">No WhatsApp <span class="required-mark">*</span></label>
                <input type="text" name="no_wa" id="no_wa" class="customer-input" value="<?php echo htmlspecialchars($profile && !empty($profile->no_wa) ? $profile->no_wa : '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: 08123456789" required>
            </div>

            <div class="customer-field profile-full">
                <label for="alamat">Alamat Lengkap <span class="required-mark">*</span></label>
                <textarea name="alamat" id="alamat" class="customer-input" rows="4" required><?php echo htmlspecialchars($profile && !empty($profile->alamat) ? $profile->alamat : '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
        </div>

        <div class="profile-actions">
            <button type="submit" class="customer-submit-btn">Simpan Profil</button>
            <a href="<?php echo site_url('user/dashboard'); ?>" class="profile-secondary-btn">Kembali</a>
        </div>
    </form>
</section>

