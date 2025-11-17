<?php
session_start();

// Kiểm tra xem người dùng có đang đăng nhập không
if (isset($_SESSION['user_id'])) {
    $username = $_SESSION['username'] ?? 'Người dùng';
    
    // Destroy all session data
    $_SESSION = array();

    // If it's desired to kill the session, also delete the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // Finally, destroy the session
    session_destroy();

    // Ghi log đăng xuất (tuỳ chọn)
    error_log("Người dùng " . $username . " đã đăng xuất vào " . date('Y-m-d H:i:s'));

    echo json_encode([
        'success' => true, 
        'message' => 'Đăng xuất thành công'
    ]);
} else {
    // Nếu không có session, vẫn trả về thành công
    echo json_encode([
        'success' => true, 
        'message' => 'Không có phiên đăng nhập nào'
    ]);
}
?>