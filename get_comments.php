<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Nie zalogowano!']);
    exit;
}

$post_id = intval($_GET['post_id'] ?? 0);

if ($post_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID posta nieprawidłowe!']);
    exit;
}

try {
    $stmt = $pdo->prepare("
    SELECT k.*, u.username, u.photo as user_photo
    FROM komentarze k 
    JOIN uzytkownicy u ON k.user_id = u.id 
    WHERE k.post_id = ? 
    ORDER BY k.created_at DESC
");
    $stmt->execute([$post_id]);
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'comments' => $comments]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
}

?>