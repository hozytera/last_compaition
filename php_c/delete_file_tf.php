<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quiz_app_tf";  // DATABASE RIÊNG

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Kết nối database thất bại']));
}

$data = json_decode(file_get_contents('php://input'), true);
$fileId = $conn->real_escape_string($data['id'] ?? '');

if ($fileId) {
    $sql = "DELETE FROM files WHERE id = '$fileId'";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Xóa file thành công']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi xóa file: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Thiếu ID file']);
}

$conn->close();
?>