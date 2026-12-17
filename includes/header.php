<?php
require_once __DIR__ . '/auth.php';
$base_path = $base_path ?? '';
$active_page = $active_page ?? '';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'PelatihanKu') ?></title>
    <link rel="stylesheet" href="<?= $base_path ?>assets/style.css">
</head>
<body>
<header class="navbar">
    <div class="container nav-inner">
        <a href="<?= $base_path ?>index.php" class="brand" style="display: flex; align-items: center; gap: 10px;">
            <img src="<?= $base_path ?>assets/img/logo-pelatihanku.png" alt="Logo PelatihanKu" style="height: 38px; width: auto;">
            <span><span class="brand-green">Pelatihan</span><span class="brand-dark">Ku</span></span>
        </a>
        <nav class="nav-links">
            <a href="<?= $base_path ?>index.php" class="<?= $active_page === 'beranda' ? 'active' : '' ?>">Beranda</a>
            <a href="<?= $base_path ?>pelatihan.php" class="<?= $active_page === 'pelatihan' ? 'active' : '' ?>">Pelatihan</a>
            <?php if ($user): ?>
                <?php if ($user['role'] === 'peserta'): ?>
                    <a href="<?= $base_path ?>riwayat.php" class="<?= $active_page === 'riwayat' ? 'active' : '' ?>">Riwayat Saya</a>
                <?php elseif ($user['role'] === 'panitia'): ?>
                    <a href="<?= $base_path ?>panitia/dashboard.php" class="<?= $active_page === 'panitia' ? 'active' : '' ?>">Panel Panitia</a>
                    <a href="<?= $base_path ?>panitia/verifikasi.php" class="<?= $active_page === 'verifikasi' ? 'active' : '' ?>">Verifikasi</a>
                    <a href="<?= $base_path ?>panitia/kehadiran.php" class="<?= $active_page === 'kehadiran' ? 'active' : '' ?>">Kehadiran</a>
                    <a href="<?= $base_path ?>panitia/rekap.php" class="<?= $active_page === 'rekap' ? 'active' : '' ?>">Rekap</a>
                <?php elseif ($user['role'] === 'admin'): ?>
                    <a href="<?= $base_path ?>admin/users.php" class="<?= $active_page === 'admin' ? 'active' : '' ?>">Kelola Panitia</a>
                    <a href="<?= $base_path ?>panitia/rekap.php" class="<?= $active_page === 'rekap' ? 'active' : '' ?>">Rekap</a>
                <?php endif; ?>
                <a href="<?= $base_path ?>logout.php" class="btn-outline-dark">Keluar</a>
            <?php else: ?>
                <a href="<?= $base_path ?>login.php" class="<?= $active_page === 'login' ? 'active' : '' ?>">Masuk</a>
                <a href="<?= $base_path ?>register.php" class="btn-nav-primary">Daftar Akun</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main-content">