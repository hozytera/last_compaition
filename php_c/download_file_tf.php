<?php
header('Access-Control-Allow-Origin: *');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quiz_app_tf";  // DATABASE RIÊNG

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die('Kết nối database thất bại');
}

$fileId = $_GET['id'] ?? '';

if ($fileId) {
    $sql = "SELECT name, content FROM files WHERE id = '$fileId'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $row['name'] . '"');
        echo $row['content'];
    } else {
        echo 'File không tồn tại';
    }
} else {
    echo 'Thiếu ID file';
}

$conn->close();
?>