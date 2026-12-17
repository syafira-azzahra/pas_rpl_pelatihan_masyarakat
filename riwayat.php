<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_role(['peserta']);

$page_title = 'Riwayat Pendaftaran Saya';
$active_page = 'riwayat';
$base_path = '';

$stmt = $pdo->prepare("
    SELECT pd.*, pl.judul, pl.jadwal
    FROM pendaftaran pd
    JOIN pelatihan pl ON pd.pelatihan_id = pl.id
    WHERE pd.user_id = ?
    ORDER BY pd.tanggal_daftar DESC
");
$stmt->execute([$_SESSION['user']['id']]);
$rows = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="container">
    <div class="panel">
        <h2>Riwayat & Status Pendaftaran Saya</h2>
        <p class="meta" style="margin-bottom: 16px;">Halo, <?= htmlspecialchars($_SESSION['user']['nama']) ?>. Berikut status verifikasi, kehadiran, dan penyelesaian pelatihanmu.</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pelatihan</th>
                        <th>Jadwal</th>
                        <th>Status Verifikasi</th>
                        <th>Kehadiran</th>
                        <th>Penyelesaian</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$rows): ?>
                        <tr><td colspan="6" style="text-align:center;">Belum ada riwayat pendaftaran.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($r['judul']) ?></strong></td>
                            <td><?= date('d M Y', strtotime($r['jadwal'])) ?></td>
                            <td>
                                <?php
                                $v_cls = $r['status_verifikasi'] === 'Diterima' ? 'badge-success' : ($r['status_verifikasi'] === 'Ditolak' ? 'badge-danger' : 'badge-warn');
                                ?>
                                <span class="badge <?= $v_cls ?>"><?= htmlspecialchars($r['status_verifikasi']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($r['status_kehadiran']) ?></td>
                            <td><?= htmlspecialchars($r['status_kelulusan']) ?></td>
                            <td><?= htmlspecialchars($r['catatan_verifikasi'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
