<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['panitia', 'admin'], '../');

$page_title = 'Panel Panitia — Kelola Kegiatan';
$active_page = 'panitia';
$base_path = '../';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $jadwal = $_POST['jadwal'] ?? '';
    $kuota = (int) ($_POST['kuota'] ?? 0);
    $icon = $_POST['icon'] ?? 'computer';

    if ($judul !== '' && $jadwal !== '' && $kuota > 0) {
        $stmt = $pdo->prepare("INSERT INTO pelatihan (judul, deskripsi, jadwal, kuota, icon, status) VALUES (?, ?, ?, ?, ?, 'buka')");
        $stmt->execute([$judul, $deskripsi, $jadwal, $kuota, $icon]);
        $msg = 'Pelatihan baru berhasil ditambahkan.';
    }
}

if (isset($_GET['toggle_id'])) {
    $id = (int) $_GET['toggle_id'];
    $pdo->prepare("UPDATE pelatihan SET status = IF(status='buka','tutup','buka') WHERE id = ?")->execute([$id]);
    header("Location: dashboard.php");
    exit;
}

$list = $pdo->query("SELECT * FROM pelatihan ORDER BY id DESC")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <div class="panel">
        <h2>Kelola Kegiatan Pelatihan</h2>
        <?php if ($msg): ?><div class="alert alert-success" style="margin-top:12px;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

        <form method="POST" style="margin: 20px 0; padding: 18px; background: var(--bg-page); border-radius: 12px;">
            <h4 style="margin-bottom: 12px;">Tambah Pelatihan Baru</h4>
            <div class="card-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                <div class="form-group">
                    <label>Judul Pelatihan</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Jadwal</label>
                    <input type="date" name="jadwal" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Kuota</label>
                    <input type="number" name="kuota" class="form-control" min="1" required>
                </div>
                <div class="form-group">
                    <label>Ikon Kartu</label>
                    <select name="icon" class="form-control">
                        <option value="computer">Komputer</option>
                        <option value="sewing">Menjahit</option>
                        <option value="fish">Hasil Laut</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <input type="text" name="deskripsi" class="form-control">
            </div>
            <button type="submit" name="tambah" class="btn btn-primary">Simpan Pelatihan</button>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Jadwal</th>
                        <th>Sisa Kuota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($list as $p): ?>
                        <?php $sisa = get_sisa_kuota($pdo, (int)$p['id'], (int)$p['kuota']); ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($p['judul']) ?></strong></td>
                            <td><?= date('d M Y', strtotime($p['jadwal'])) ?></td>
                            <td><?= $sisa ?> / <?= (int)$p['kuota'] ?></td>
                            <td><span class="badge <?= $p['status'] === 'buka' ? 'badge-success' : 'badge-danger' ?>"><?= strtoupper($p['status']) ?></span></td>
                            <td><a href="dashboard.php?toggle_id=<?= (int)$p['id'] ?>" class="btn btn-secondary btn-sm">Buka/Tutup</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
