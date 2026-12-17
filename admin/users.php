<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['admin'], '../');

$page_title = 'Kelola Akun Panitia — Admin';
$active_page = 'admin';
$base_path = '../';
$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_panitia'])) {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $email === '' || strlen($password) < 6) {
        $error = 'Lengkapi data dan pastikan password minimal 6 karakter.';
    } else {
        $cek = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $cek->execute([$email]);
        if ($cek->fetch()) {
            $error = 'Email sudah digunakan.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'panitia')");
            $stmt->execute([$nama, $email, $hash]);
            $msg = 'Akun panitia berhasil ditambahkan.';
        }
    }
}

$users = $pdo->query("SELECT id, nama, email, role, created_at FROM users ORDER BY role ASC, id DESC")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <div class="panel">
        <h2>Kelola Akun Pengguna & Panitia</h2>
        <?php if ($msg): ?><div class="alert alert-success" style="margin-top:12px;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error" style="margin-top:12px;"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="POST" style="margin: 20px 0; padding: 18px; background: var(--bg-page); border-radius: 12px;">
            <h4 style="margin-bottom: 12px;">Tambah Akun Panitia Baru</h4>
            <div class="card-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                <div class="form-group">
                    <label>Nama Panitia</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <button type="submit" name="tambah_panitia" class="btn btn-primary">Tambah Panitia</button>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($u['nama']) ?></strong></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="badge badge-green"><?= strtoupper(htmlspecialchars($u['role'])) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
