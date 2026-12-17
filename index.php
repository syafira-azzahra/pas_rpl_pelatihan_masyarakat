<?php
require_once __DIR__ . '/config/database.php';
$page_title = 'Beranda — Pendaftaran Pelatihan Masyarakat';
$active_page = 'beranda';
$base_path = '';

$stmt = $pdo->query("SELECT * FROM pelatihan ORDER BY id ASC LIMIT 3");
$contoh_pelatihan = $stmt->fetchAll();

function render_card_icon(string $type): string {
    if ($type === 'sewing') {
        return '<svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#155e3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="20" y1="4" x2="8.12" y2="15.88"/><line x1="14.47" y1="14.48" x2="20" y2="20"/><line x1="8.12" y1="8.12" x2="12" y2="12"/></svg>';
    }
    if ($type === 'fish') {
        return '<svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#155e3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6Z"/><path d="M18 12v.5"/><path d="M2 8.5c1.5 1 2.5 2.5 2.5 3.5S3.5 14.5 2 15.5"/></svg>';
    }
    return '<svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#155e3c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>';
}

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-grid">
        <div>
            <h1>Tingkatkan Keterampilan Bersama Pelatihan Masyarakat</h1>
            <p>Temukan pelatihan, daftar secara daring, dan pantau status verifikasi serta kelulusanmu di satu tempat.</p>
            <div class="hero-actions">
                <a href="pelatihan.php" class="btn-white">Lihat Pelatihan</a>
                <a href="register.php" class="btn-outline-white">Buat Akun</a>
            </div>
        </div>
        <div class="hero-illustration">
            <svg width="260" height="200" viewBox="0 0 260 200" fill="none">
                <circle cx="130" cy="100" r="85" fill="rgba(255,255,255,0.12)"/>
                <rect x="65" y="42" width="130" height="78" rx="10" fill="#ffffff"/>
                <rect x="82" y="60" width="54" height="8" rx="4" fill="#2a7f4f"/>
                <rect x="82" y="76" width="84" height="6" rx="3" fill="#cbd5e1"/>
                <rect x="82" y="90" width="60" height="6" rx="3" fill="#e2e8f0"/>
                <path d="M168 92l8 8 16-18" stroke="#2a7f4f" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="72" cy="134" r="14" fill="#f7c8a0"/>
                <path d="M52 174c0-14 9-24 20-24s20 10 20 24" fill="#f59e0b"/>
                <circle cx="130" cy="138" r="13" fill="#f7c8a0"/>
                <path d="M112 174c0-13 8-22 18-22s18 9 18 22" fill="#1e3a32"/>
                <circle cx="188" cy="134" r="14" fill="#f7c8a0"/>
                <path d="M168 174c0-14 9-24 20-24s20 10 20 24" fill="#ef6c57"/>
                <rect x="38" y="170" width="184" height="8" rx="4" fill="#ffffff"/>
            </svg>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">Contoh Pelatihan</h2>
        <div class="card-grid">
            <?php foreach ($contoh_pelatihan as $item): ?>
                <?php $sisa = get_sisa_kuota($pdo, (int)$item['id'], (int)$item['kuota']); ?>
                <div class="training-card">
                    <div class="card-banner banner-<?= htmlspecialchars($item['icon']) ?>">
                        <?= render_card_icon($item['icon']) ?>
                    </div>
                    <div class="card-body">
                        <span class="badge badge-green"><?= $item['status'] === 'buka' ? 'Pendaftaran Buka' : 'Tutup' ?></span>
                        <h3><?= htmlspecialchars($item['judul']) ?></h3>
                        <p class="meta">Jadwal: <?= date('d M Y', strtotime($item['jadwal'])) ?></p>
                        <p class="meta">Sisa kuota: <strong><?= $sisa ?></strong> / <?= (int)$item['kuota'] ?></p>
                        <div style="margin-top: 14px;">
                            <a href="pelatihan.php" class="btn btn-primary btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">Alur Pendaftaran</h2>
        <div class="steps-grid">
            <div class="step-item">
                <div class="step-circle"><strong>1</strong></div>
                <h4>1. Buat Akun</h4>
                <p>Isi data diri sebagai peserta.</p>
            </div>
            <div class="step-item">
                <div class="step-circle"><strong>2</strong></div>
                <h4>2. Daftar</h4>
                <p>Pilih pelatihan yang diminati.</p>
            </div>
            <div class="step-item">
                <div class="step-circle"><strong>3</strong></div>
                <h4>3. Verifikasi</h4>
                <p>Panitia memeriksa pendaftaran.</p>
            </div>
            <div class="step-item">
                <div class="step-circle"><strong>4</strong></div>
                <h4>4. Selesai</h4>
                <p>Ikuti dan lihat riwayatmu.</p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
