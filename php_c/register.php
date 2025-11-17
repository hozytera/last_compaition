<?php
header('Content-Type: application/json');
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $username = trim($input['username']);
    $fullname = trim($input['fullname']);
    $email = trim($input['email']);
    $password = $input['password'];
    $role = $input['role'];
    
    try {
        // Kiểm tra username tồn tại
        $checkUser = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $checkUser->execute([$username]);
        
        if ($checkUser->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Tên đăng nhập đã tồn tại']);
            exit;
        }
        
        // Kiểm tra email tồn tại
        $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->execute([$email]);
        
        if ($checkEmail->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Email đã được sử dụng']);
            exit;
        }
        
        // Mã hóa mật khẩu
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Thêm người dùng mới
        $sql = "INSERT INTO users (username, fullname, email, password, role) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username, $fullname, $email, $hashedPassword, $role]);
        
        echo json_encode(['success' => true, 'message' => 'Đăng ký thành công']);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
    }
}
?>