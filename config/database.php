<?php
// =============================================
// Cấu hình kết nối Database (XAMPP)
// =============================================
define('DB_HOST', '127.0.0.1');         // XAMPP dùng 127.0.0.1
define('DB_PORT', '3306');              // Port mặc định XAMPP
define('DB_USER', 'root');              // Username mặc định XAMPP
define('DB_PASS', '');                  // XAMPP mặc định không có password
define('DB_NAME', 'order_management'); // Tên database
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('<div style="font-family:monospace;padding:20px;background:#1e1e2e;color:#f38ba8;border-radius:8px">
                ❌ <b>Lỗi kết nối Database</b><br><br>' . htmlspecialchars($e->getMessage()) .
                '<br><br>Kiểm tra: Apache & MySQL đang chạy trong XAMPP Control Panel</div>');
        }
    }
    return $pdo;
}
