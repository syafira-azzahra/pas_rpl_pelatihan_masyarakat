<?php
$host = 'localhost';
$dbname = 'db_pelatihan_masyarakat';
$username = 'root';
$password = ''; // Default Laragon 5 tanpa password

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal: " . htmlspecialchars($e->getMessage()));
}

function get_sisa_kuota(PDO $pdo, int $pelatihan_id, int $kuota_total): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pendaftaran WHERE pelatihan_id = ? AND status_verifikasi IN ('Menunggu', 'Diterima')");
    $stmt->execute([$pelatihan_id]);
    $terpakai = (int) $stmt->fetchColumn();
    return max(0, $kuota_total - $terpakai);
}
