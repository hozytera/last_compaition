<?php
header('Content-Type: application/json');
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    
    try {
        $sql = "SELECT id FROM users WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);
        
        echo json_encode(['exists' => $stmt->rowCount() > 0]);
    } catch(PDOException $e) {
        echo json_encode(['exists' => false]);
    }
}
?>