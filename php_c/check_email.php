<?php
header('Content-Type: application/json');
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    
    try {
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        
        echo json_encode(['exists' => $stmt->rowCount() > 0]);
    } catch(PDOException $e) {
        echo json_encode(['exists' => false]);
    }
}
?>