<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$page_title = 'Daftar Pelatihan — Sistem Pendaftaran Pelatihan';
$active_page = 'pelatihan';
$base_path = '';
$msg_success = '';
$msg_error = '';

$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['daftar_id'])) {
    if (!$user) {
        header("Location: login.php?error=" . urlencode("Silakan masuk terlebih dahulu untuk mendaftar pelatihan."));
        exit;
    }
    if ($user['role'] !== 'peserta') {
        $msg_error = 'Hanya akun Peserta yang dapat mendaftar pelatihan.';
    } else {
        $pelatihan_id = (int) $_POST['daftar_id'];
        $stmt = $pdo->prepare("SELECT * FROM pelatihan WHERE id = ?");
        $stmt->execute([$pelatihan_id]);
        $pel = $stmt->fetch();

        if (!$pel) {
            $msg_error = 'Data pelatihan tidak ditemukan.';
        } elseif ($pel['status'] !== 'buka') {
            $msg_error = 'Pendaftaran untuk pelatihan ini sudah ditutup.';
        } else {
            // Cek sudah terdaftar atau belum (edge case duplikat)
            $cek = $pdo->prepare("SELECT id FROM pendaftaran WHERE user_id = ? AND pelatihan_id = ?");
            $cek->execute([$user['id'], $pelatihan_id]);
            if ($cek->fetch()) {
                $msg_error = 'Gagal mendaftar: Anda sudah terdaftar pada pelatihan "' . $pel['judul'] . '".';
            } else {
                // Cek kuota tersedia (edge case kuota penuh)
                $sisa = get_sisa_kuota($pdo, $pelatihan_id, (int) $pel['kuota']);
                if ($sisa <= 0) {
                    $msg_error = 'Gagal mendaftar: Kuota untuk pelatihan "' . $pel['judul'] . '" sudah penuh.';
                } else {
                    $ins = $pdo->prepare("INSERT INTO pendaftaran (user_id, pelatihan_id, status_verifikasi) VALUES (?, ?, 'Menunggu')");
                    $ins->execute([$user['id'], $pelatihan_id]);
                    $msg_success = 'Berhasil mendaftar ke "' . $pel['judul'] . '". Status saat ini: Menunggu Verifikasi panitia.';
                }
            }
        }
    }
}

$pelatihan_list = $pdo->query("SELECT * FROM pelatihan ORDER BY jadwal ASC")->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="container">
    <div class="panel">
        <h2 style="margin-bottom: 6px;">Daftar Pelatihan Masyarakat</h2>
        <p class="meta" style="margin-bottom: 20px;">Pilih kegiatan yang tersedia dan pantau sisa kuota secara langsung.</p>

        <?php if ($msg_success): ?><div class="alert alert-success"><?= htmlspecialchars($msg_success) ?></div><?php endif; ?>
        <?php if ($msg_error): ?><div class="alert alert-error"><?= htmlspecialchars($msg_error) ?></div><?php endif; ?>

        <div class="card-grid">
            <?php foreach ($pelatihan_list as $p): ?>
                <?php $sisa = get_sisa_kuota($pdo, (int)$p['id'], (int)$p['kuota']); ?>
                <div class="training-card">
                    <div class="card-body">
                        <?php if ($p['status'] === 'tutup'): ?>
                            <span class="badge badge-danger">Ditutup</span>
                        <?php elseif ($sisa <= 0): ?>
                            <span class="badge badge-danger">Kuota Penuh</span>
                        <?php else: ?>
                            <span class="badge badge-green">Tersedia</span>
                        <?php endif; ?>

                        <h3><?= htmlspecialchars($p['judul']) ?></h3>
                        <p style="font-size: 0.92rem; color: #475569; margin: 8px 0 12px;"><?= htmlspecialchars($p['deskripsi'] ?? '') ?></p>
                        <p class="meta">Jadwal: <strong><?= date('d M Y', strtotime($p['jadwal'])) ?></strong></p>
                        <p class="meta">Sisa Kuota: <strong><?= $sisa ?></strong> / <?= (int)$p['kuota'] ?></p>

                        <form method="POST" style="margin-top: 16px;">
                            <input type="hidden" name="daftar_id" value="<?= (int)$p['id'] ?>">
                            <button type="submit" class="btn <?= ($sisa > 0 && $p['status'] === 'buka') ? 'btn-primary' : 'btn-secondary' ?>" style="width: 100%;">
                                <?= ($sisa > 0 && $p['status'] === 'buka') ? 'Daftar Sekarang' : 'Tidak Tersedia' ?>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
