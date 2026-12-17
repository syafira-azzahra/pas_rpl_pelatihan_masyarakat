<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['panitia', 'admin'], '../');

$page_title = 'Kehadiran & Penyelesaian — Panel Panitia';
$active_page = 'kehadiran';
$base_path = '../';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    $hadir = $_POST['status_kehadiran'] ?? 'Belum Diisi';
    $lulus = $_POST['status_kelulusan'] ?? 'Belum Ditetapkan';
    $stmt = $pdo->prepare("UPDATE pendaftaran SET status_kehadiran = ?, status_kelulusan = ? WHERE id = ?");
    $stmt->execute([$hadir, $lulus, $id]);
    $msg = 'Kehadiran dan status penyelesaian berhasil disimpan.';
}

$rows = $pdo->query("
    SELECT pd.*, u.nama, pl.judul
    FROM pendaftaran pd
    JOIN users u ON pd.user_id = u.id
    JOIN pelatihan pl ON pd.pelatihan_id = pl.id
    WHERE pd.status_verifikasi = 'Diterima'
    ORDER BY pd.tanggal_daftar DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <div class="panel">
        <h2>Pencatatan Kehadiran & Status Penyelesaian</h2>
        <p class="meta" style="margin-bottom: 12px;">Hanya menampilkan peserta yang telah berstatus <strong>Diterima</strong>.</p>
        <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Peserta</th>
                        <th>Pelatihan</th>
                        <th>Kehadiran & Kelulusan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$rows): ?>
                        <tr><td colspan="3" style="text-align:center;">Belum ada peserta berstatus Diterima.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($r['nama']) ?></strong></td>
                            <td><?= htmlspecialchars($r['judul']) ?></td>
                            <td>
                                <form method="POST" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                    <select name="status_kehadiran" class="form-control" style="max-width:150px; padding:6px;">
                                        <?php foreach (['Belum Diisi', 'Hadir', 'Tidak Hadir'] as $opt): ?>
                                            <option value="<?= $opt ?>" <?= $r['status_kehadiran'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <select name="status_kelulusan" class="form-control" style="max-width:170px; padding:6px;">
                                        <?php foreach (['Belum Ditetapkan', 'Selesai', 'Tidak Selesai'] as $opt): ?>
                                            <option value="<?= $opt ?>" <?= $r['status_kelulusan'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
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
