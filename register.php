<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Daftar Akun Peserta';
$active_page = 'register';
$base_path = '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $cek = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $cek->execute([$email]);
        if ($cek->fetch()) {
            $error = 'Email sudah terdaftar. Silakan gunakan email lain atau langsung masuk.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'peserta')");
            $stmt->execute([$nama, $email, $hash]);
            header("Location: login.php?success=" . urlencode("Akun berhasil dibuat! Silakan masuk."));
            exit;
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="container">
    <div class="panel auth-panel">
        <h2 style="margin-bottom: 8px;">Buat Akun Peserta</h2>
        <p class="meta" style="margin-bottom: 20px;">Daftar sekali untuk mengikuti pelatihan masyarakat.</p>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Password (min. 6 karakter)</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar Akun</button>
        </form>
        <p class="meta" style="margin-top: 16px; text-align: center;">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
