<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Bật báo lỗi để debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quiz_app_tf";  // DATABASE RIÊNG

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die(json_encode(['success' => false, 'message' => 'Kết nối database thất bại: ' . $conn->connect_error]));
}

// Kiểm tra xem có file được upload không
if (!isset($_FILES['file'])) {
    echo json_encode(['success' => false, 'message' => 'Không có file được upload']);
    exit;
}

if ($_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $fileId = 'TF-' . uniqid();  // ID RIÊNG (TF = True/False)
    $fileName = $conn->real_escape_string($_FILES['file']['name']);
    
    // Đọc file dưới dạng blob
    $fileContent = file_get_contents($_FILES['file']['tmp_name']);
    
    // Sử dụng prepared statement để tránh SQL injection
    $stmt = $conn->prepare("INSERT INTO files (id, name, content) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $fileId, $fileName, $fileContent);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Lưu file thành công', 'fileId' => $fileId]);
    } else {
        error_log("SQL Error: " . $stmt->error);
        echo json_encode(['success' => false, 'message' => 'Lỗi khi lưu file: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    $errorMsg = "Lỗi upload file: ";
    switch ($_FILES['file']['error']) {
        case UPLOAD_ERR_INI_SIZE:
            $errorMsg .= "File vượt quá kích thước cho phép";
            break;
        case UPLOAD_ERR_FORM_SIZE:
            $errorMsg .= "File vượt quá kích thước form";
            break;
        case UPLOAD_ERR_PARTIAL:
            $errorMsg .= "File chỉ upload một phần";
            break;
        case UPLOAD_ERR_NO_FILE:
            $errorMsg .= "Không có file được upload";
            break;
        case UPLOAD_ERR_NO_TMP_DIR:
            $errorMsg .= "Thiếu thư mục tạm";
            break;
        case UPLOAD_ERR_CANT_WRITE:
            $errorMsg .= "Không thể ghi file";
            break;
        case UPLOAD_ERR_EXTENSION:
            $errorMsg .= "Extension PHP dừng upload file";
            break;
        default:
            $errorMsg .= "Lỗi không xác định";
            break;
    }
    echo json_encode(['success' => false, 'message' => $errorMsg]);
}

$conn->close();
?>