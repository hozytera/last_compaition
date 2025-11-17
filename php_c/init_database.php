<?php
// init_database.php
header('Content-Type: text/html; charset=utf-8');

$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Kết nối MySQL
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Tạo database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS quiz_app_tln CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE quiz_app_tln");
    
    // Tạo bảng files
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS files (
            id VARCHAR(50) PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            content LONGTEXT,
            questions TEXT,
            answers TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    echo "<h2>Database và bảng đã được tạo thành công!</h2>";
    
} catch (PDOException $e) {
    echo "<h2>Lỗi:</h2><p>" . $e->getMessage() . "</p>";
}
?>