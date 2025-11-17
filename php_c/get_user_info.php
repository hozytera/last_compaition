<?php
session_start();
header('Content-Type: application/json');
require_once 'db_config.php';

if (isset($_SESSION['user_id'])) {
    try {
        $sql = "SELECT username, fullname, role FROM users WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // Lấy chữ cái đầu tiên của username và viết hoa
            $firstLetter = strtoupper(substr($user['username'], 0, 1));
            
            echo json_encode([
                'success' => true,
                'user' => [
                    'username' => $user['username'],
                    'fullname' => $user['fullname'],
                    'role' => $user['role'],
                    'firstLetter' => $firstLetter
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'User not found']);
        }
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
}
?>