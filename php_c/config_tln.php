<?php
// Bật báo lỗi
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Đảm bảo chỉ trả về JSON
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

class TLNDatabase {
    private $host = "localhost";
    private $db_name = "quiz_app_tln";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch(PDOException $exception) {
            // Trả về JSON thay vì die()
            echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . $exception->getMessage()]);
            exit;
        }
    }
}

function initializeTLNDatabase() {
    try {
        // Tạo database nếu chưa tồn tại
        $temp_conn = new PDO("mysql:host=localhost", "root", "");
        $temp_conn->exec("CREATE DATABASE IF NOT EXISTS quiz_app_tln CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        
        $db = new TLNDatabase();
        $conn = $db->getConnection();
        
        // Tạo bảng cho file trả lời ngắn
        $conn->exec("CREATE TABLE IF NOT EXISTS tln_files (
            id VARCHAR(50) PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            content LONGTEXT NOT NULL,
            questions TEXT,
            answers TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        
        return $conn;
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Database initialization failed: ' . $e->getMessage()]);
        exit;
    }
}
?>