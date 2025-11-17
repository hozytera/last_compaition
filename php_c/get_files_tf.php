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

$sql = "SELECT id, name, created_at FROM files ORDER BY created_at DESC";
$result = $conn->query($sql);

$files = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $files[] = $row;
    }
}

echo json_encode($files);
$conn->close();
?>