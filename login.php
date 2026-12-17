<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Masuk — Pendaftaran Pelatihan';
$active_page = 'login';
$base_path = '';
$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nama' => $user['nama'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];
            if ($user['role'] === 'panitia') {
                header("Location: panitia/dashboard.php");
            } elseif ($user['role'] === 'admin') {
                header("Location: admin/users.php");
            } else {
                header("Location: pelatihan.php");
            }
            exit;
        } else {
            $error = 'Email atau password salah.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="container">
    <div class="panel auth-panel">
        <h2 style="margin-bottom: 8px;">Masuk</h2>
        <p class="meta" style="margin-bottom: 20px;">Gunakan akun Peserta, Panitia, atau Admin.</p>
        <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
        </form>
        <p class="meta" style="margin-top: 16px; text-align: center;">Belum punya akun? <a href="register.php">Daftar Akun</a></p>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
