<?php
// Đảm bảo luôn trả về JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Xử lý CORS preflight
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

try {
    // Include config
    if (!file_exists('config_tln.php')) {
        throw new Exception('Config file not found');
    }
    
    include 'config_tln.php';
    
    // Khởi tạo database
    $db = new TLNDatabase();
    $conn = $db->getConnection();
    
    // Nhận action
    $action = $_GET['action'] ?? '';
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if ($data && isset($data['action'])) {
            $action = $data['action'];
        }
    }

    if (empty($action)) {
        echo json_encode(['success' => false, 'error' => 'No action specified']);
        exit;
    }

    if ($action == 'get_files') {
        $query = "SELECT * FROM tln_files ORDER BY created_at DESC";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        
        $files = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Decode JSON fields
        foreach ($files as &$file) {
            if (!empty($file['questions'])) {
                $file['questions'] = json_decode($file['questions'], true) ?: [];
            }
            if (!empty($file['answers'])) {
                $file['answers'] = json_decode($file['answers'], true) ?: [];
            }
        }
        
        echo json_encode(['success' => true, 'files' => $files]);
        exit;
    }
    
    elseif ($action == 'save_file') {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if (!$data) {
            echo json_encode(['success' => false, 'error' => 'Invalid JSON data']);
            exit;
        }
        
        $id = 'TLN-' . uniqid();
        $name = $data['name'] ?? '';
        $content = $data['content'] ?? '';
        $questions = isset($data['questions']) ? json_encode($data['questions']) : '[]';
        $answers = isset($data['answers']) ? json_encode($data['answers']) : '[]';
        
        if (empty($name)) {
            echo json_encode(['success' => false, 'error' => 'Missing file name']);
            exit;
        }
        
        // Xử lý base64 content
        if (strpos($content, 'base64,') !== false) {
            $content = substr($content, strpos($content, 'base64,') + 7);
        }
        
        $query = "INSERT INTO tln_files (id, name, content, questions, answers) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        
        if ($stmt->execute([$id, $name, $content, $questions, $answers])) {
            echo json_encode(['success' => true, 'id' => $id, 'message' => 'File saved successfully']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Database insert failed']);
        }
        exit;
    }
    
    elseif ($action == 'delete_file') {
        $id = $_GET['id'] ?? '';
        
        if (empty($id)) {
            echo json_encode(['success' => false, 'error' => 'Missing file ID']);
            exit;
        }
        
        $query = "DELETE FROM tln_files WHERE id = ?";
        $stmt = $conn->prepare($query);
        
        if ($stmt->execute([$id])) {
            echo json_encode(['success' => true, 'message' => 'File deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Database delete failed']);
        }
        exit;
    }
    
    elseif ($action == 'get_file') {
        $id = $_GET['id'] ?? '';
        
        if (empty($id)) {
            echo json_encode(['success' => false, 'error' => 'Missing file ID']);
            exit;
        }
        
        $query = "SELECT * FROM tln_files WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$id]);
        
        $file = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($file) {
            // Decode JSON fields
            if (!empty($file['questions'])) {
                $file['questions'] = json_decode($file['questions'], true) ?: [];
            }
            if (!empty($file['answers'])) {
                $file['answers'] = json_decode($file['answers'], true) ?: [];
            }
            
            echo json_encode(['success' => true, 'file' => $file]);
        } else {
            echo json_encode(['success' => false, 'error' => 'File not found']);
        }
        exit;
    }
    
    else {
        echo json_encode(['success' => false, 'error' => 'Unknown action: ' . $action]);
        exit;
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'System error: ' . $e->getMessage()]);
    exit;
}
?>