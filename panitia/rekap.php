<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_role(['panitia', 'admin'], '../');

$page_title = 'Rekap Laporan Pelatihan';
$active_page = 'rekap';
$base_path = '../';

$rekap = $pdo->query("
    SELECT
        pl.judul,
        pl.jadwal,
        pl.kuota,
        COUNT(pd.id) AS total_pendaftar,
        SUM(CASE WHEN pd.status_verifikasi = 'Diterima' THEN 1 ELSE 0 END) AS total_diterima,
        SUM(CASE WHEN pd.status_kehadiran = 'Hadir' THEN 1 ELSE 0 END) AS total_hadir,
        SUM(CASE WHEN pd.status_kelulusan = 'Selesai' THEN 1 ELSE 0 END) AS total_selesai
    FROM pelatihan pl
    LEFT JOIN pendaftaran pd ON pl.id = pd.pelatihan_id
    GROUP BY pl.id
    ORDER BY pl.jadwal ASC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <div class="panel">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <div>
                <h2>Rekap Laporan Pelatihan</h2>
                <p class="meta">Ringkasan pendaftar, verifikasi, kehadiran, dan kelulusan per kegiatan.</p>
            </div>
            <button onclick="window.print()" class="btn btn-primary btn-sm">Cetak Laporan</button>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pelatihan</th>
                        <th>Jadwal</th>
                        <th>Kuota</th>
                        <th>Total Pendaftar</th>
                        <th>Diterima</th>
                        <th>Hadir</th>
                        <th>Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rekap as $r): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($r['judul']) ?></strong></td>
                            <td><?= date('d M Y', strtotime($r['jadwal'])) ?></td>
                            <td><?= (int)$r['kuota'] ?></td>
                            <td><?= (int)$r['total_pendaftar'] ?></td>
                            <td><?= (int)$r['total_diterima'] ?></td>
                            <td><?= (int)$r['total_hadir'] ?></td>
                            <td><?= (int)$r['total_selesai'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
