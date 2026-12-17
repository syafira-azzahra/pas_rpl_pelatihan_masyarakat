<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['panitia', 'admin'], '../');

$page_title = 'Verifikasi Pendaftaran — Panel Panitia';
$active_page = 'verifikasi';
$base_path = '../';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['status'])) {
    $id = (int) $_POST['id'];
    $status = in_array($_POST['status'], ['Diterima', 'Ditolak'], true) ? $_POST['status'] : 'Menunggu';
    $catatan = trim($_POST['catatan'] ?? '');
    $stmt = $pdo->prepare("UPDATE pendaftaran SET status_verifikasi = ?, catatan_verifikasi = ? WHERE id = ?");
    $stmt->execute([$status, $catatan, $id]);
    $msg = "Status pendaftaran berhasil diperbarui menjadi $status.";
}

$rows = $pdo->query("
    SELECT pd.*, u.nama, u.email, pl.judul
    FROM pendaftaran pd
    JOIN users u ON pd.user_id = u.id
    JOIN pelatihan pl ON pd.pelatihan_id = pl.id
    ORDER BY pd.tanggal_daftar DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <div class="panel">
        <h2>Verifikasi Pendaftaran Peserta</h2>
        <?php if ($msg): ?><div class="alert alert-success" style="margin-top:12px;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Peserta</th>
                        <th>Pelatihan</th>
                        <th>Status Saat Ini</th>
                        <th>Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$rows): ?>
                        <tr><td colspan="4" style="text-align:center;">Belum ada pendaftaran masuk.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($r['nama']) ?></strong><br>
                                <span class="meta"><?= htmlspecialchars($r['email']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($r['judul']) ?></td>
                            <td><span class="badge <?= $r['status_verifikasi'] === 'Diterima' ? 'badge-success' : ($r['status_verifikasi'] === 'Ditolak' ? 'badge-danger' : 'badge-warn') ?>"><?= htmlspecialchars($r['status_verifikasi']) ?></span></td>
                            <td>
                                <form method="POST" style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                    <input type="text" name="catatan" class="form-control" style="max-width:180px; padding:6px 10px;" placeholder="Catatan (opsional)" value="<?= htmlspecialchars($r['catatan_verifikasi'] ?? '') ?>">
                                    <button type="submit" name="status" value="Diterima" class="btn btn-primary btn-sm">Terima</button>
                                    <button type="submit" name="status" value="Ditolak" class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
