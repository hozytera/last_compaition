<?php
header('Content-Type: application/json');
session_start();
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['name'];
    $password = $_POST['password'];
    
    try {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['email'] = $user['email'];
            
            // Lấy chữ cái đầu tiên của username
            $firstLetter = strtoupper(substr($user['username'], 0, 1));
            
            // Trả về thông tin role và firstLetter để JavaScript chuyển hướng
            echo json_encode([
                'success' => true, 
                'message' => 'Đăng nhập thành công',
                'role' => $user['role'],
                'firstLetter' => $firstLetter
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Tên đăng nhập hoặc mật khẩu không đúng']);
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
    }
}
?>