<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Nie zalogowano!']);
    exit;
}

try {
    
    $stmt = $pdo->query("
        SELECT post_id, COUNT(*) as comment_count
        FROM komentarze
        GROUP BY post_id
    ");
    $counts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'counts' => $counts]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
}
?>