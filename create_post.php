<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Nie zalogowano!']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $title = trim($input['title'] ?? '');
    $content = trim($input['content'] ?? '');
    $image = $input['image'] ?? '';
    
    if (empty($title) || empty($content)) {
        echo json_encode(['success' => false, 'message' => 'Tytuł i treść są wymagane!']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO posty (user_id, title, content, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $title, $content, $image]);
        
        echo json_encode(['success' => true, 'message' => 'Post dodany!', 'post_id' => $pdo->lastInsertId()]);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
    }
}
?>