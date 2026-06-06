<?php
// =============================================
// Auth helper - kiểm tra đăng nhập
// =============================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: /order-management/login.php');
        exit;
    }
}

function isLoggedIn(): bool {
    return !empty($_SESSION['admin_id']);
}

function currentAdmin(): array {
    return $_SESSION['admin'] ?? [];
}
