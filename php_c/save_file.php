<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Kết nối database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quiz_app";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Kết nối database thất bại']));
}

if ($_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $fileId = 'DS-' . uniqid();
    $fileName = $conn->real_escape_string($_FILES['file']['name']);
    
    // Đọc file dưới dạng blob
    $fileContent = file_get_contents($_FILES['file']['tmp_name']);
    $fileContent = $conn->real_escape_string($fileContent);
    
    $sql = "INSERT INTO files (id, name, content) VALUES ('$fileId', '$fileName', '$fileContent')";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => true, 'message' => 'Lưu file thành công', 'fileId' => $fileId]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi lưu file: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Lỗi upload file']);
}

$conn->close();
?>  