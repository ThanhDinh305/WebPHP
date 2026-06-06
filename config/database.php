<?php
// =============================================
// Cấu hình kết nối Database
// =============================================
define('DB_HOST', 'localhost');          // Mặc định là localhost
define('DB_USER', 'root');               // Username MySQL Workbench của bạn
define('DB_PASS', '123456');                   // Password MySQL Workbench của bạn
define('DB_NAME', 'order_management');   // Tên database bạn đã tạo
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Lỗi kết nối database: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}
