<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Nie zalogowano!']);
    exit;
}


$stmt = $pdo->prepare("SELECT is_admin FROM uzytkownicy WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !$user['is_admin']) {
    echo json_encode(['success' => false, 'message' => 'Brak uprawnień administratora!']);
    exit;
}

try {
    $stmt = $pdo->query("
        SELECT 
            k.*,
            u.username
        FROM komentarze k
        JOIN uzytkownicy u ON k.user_id = u.id
        ORDER BY k.created_at DESC
    ");
    
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'comments' => $comments]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
}
?>

