<?php
header('Content-Type: application/json');

// Test kết nối database và các chức năng API
$host = 'localhost';
$dbname = 'quiz_app_tln';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $results = [];
    
    // Test 1: Kết nối database
    $results[] = ['test' => 'Database Connection', 'status' => 'PASS'];
    
    // Test 2: Kiểm tra bảng files
    $stmt = $pdo->query("SHOW TABLES LIKE 'files'");
    $tableExists = $stmt->rowCount() > 0;
    $results[] = ['test' => 'Table Exists', 'status' => $tableExists ? 'PASS' : 'FAIL'];
    
    // Test 3: Kiểm tra cấu trúc bảng
    if ($tableExists) {
        $stmt = $pdo->query("DESCRIBE files");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $requiredColumns = ['id', 'name', 'content', 'questions', 'answers', 'created_at'];
        $hasAllColumns = count(array_intersect($requiredColumns, $columns)) === count($requiredColumns);
        $results[] = ['test' => 'Table Structure', 'status' => $hasAllColumns ? 'PASS' : 'FAIL'];
    }
    
    // Test 4: Thử thêm một file test
    $testId = uniqid('test_', true);
    $stmt = $pdo->prepare("INSERT INTO files (id, name, content, questions, answers) VALUES (?, ?, ?, ?, ?)");
    $insertResult = $stmt->execute([
        $testId, 
        'test_file.docx', 
        'test_content', 
        json_encode(['Câu hỏi test']),
        json_encode(['Đáp án test'])
    ]);
    $results[] = ['test' => 'Insert File', 'status' => $insertResult ? 'PASS' : 'FAIL'];
    
    // Test 5: Thử đọc file vừa thêm
    $stmt = $pdo->prepare("SELECT * FROM files WHERE id = ?");
    $stmt->execute([$testId]);
    $file = $stmt->fetch(PDO::FETCH_ASSOC);
    $results[] = ['test' => 'Read File', 'status' => $file ? 'PASS' : 'FAIL'];
    
    // Test 6: Thử xóa file test
    $stmt = $pdo->prepare("DELETE FROM files WHERE id = ?");
    $deleteResult = $stmt->execute([$testId]);
    $results[] = ['test' => 'Delete File', 'status' => $deleteResult ? 'PASS' : 'FAIL'];
    
    // Test 7: Đếm tổng số file
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM files");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    $results[] = ['test' => 'Count Files', 'status' => 'PASS', 'count' => $count];
    
    echo json_encode([
        'success' => true,
        'message' => 'API Test Results',
        'results' => $results
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Database connection failed: ' . $e->getMessage()
    ]);
}
?>