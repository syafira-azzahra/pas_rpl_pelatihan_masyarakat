<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(string $base_path = ''): void {
    if (!is_logged_in()) {
        header("Location: {$base_path}login.php?error=" . urlencode("Silakan login terlebih dahulu."));
        exit;
    }
}

function require_role(array $allowed_roles, string $base_path = ''): void {
    require_login($base_path);
    $role = $_SESSION['user']['role'] ?? '';
    if (!in_array($role, $allowed_roles, true)) {
        http_response_code(403);
        die("Akses ditolak: Anda tidak memiliki izin untuk membuka halaman ini. <a href='{$base_path}index.php'>Kembali ke Beranda</a>");
    }
}
