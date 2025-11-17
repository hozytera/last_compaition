<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quiz_app_tf";  // DATABASE RIÊNG

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Kết nối database thất bại']));
}

$fileId = $_GET['id'] ?? '';

if ($fileId) {
    $sql = "SELECT name, content FROM files WHERE id = '$fileId'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Chuyển đổi blob sang base64 để gửi về client
        $base64Content = base64_encode($row['content']);
        
        echo json_encode([
            'success' => true,
            'name' => $row['name'],
            'content' => $base64Content
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'File không tồn tại']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Thiếu ID file']);
}

$conn->close();
?>