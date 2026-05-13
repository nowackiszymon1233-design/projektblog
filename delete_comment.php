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
    $comment_id = intval($input['comment_id'] ?? 0);
    
    if ($comment_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Nieprawidłowe ID komentarza!']);
        exit;
    }
    
    try {
       
        $stmt = $pdo->prepare("SELECT is_admin FROM uzytkownicy WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $is_admin = $user['is_admin'] ?? 0;
        
     
        $stmt = $pdo->prepare("SELECT user_id FROM komentarze WHERE id = ?");
        $stmt->execute([$comment_id]);
        $comment = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$comment) {
            echo json_encode(['success' => false, 'message' => 'Komentarz nie istnieje!']);
            exit;
        }
        
       
        if (!$is_admin && $comment['user_id'] != $_SESSION['user_id']) {
            echo json_encode(['success' => false, 'message' => 'Nie możesz usunąć cudzych komentarzy!']);
            exit;
        }
     
        $stmt = $pdo->prepare("DELETE FROM komentarze WHERE id = ?");
        $stmt->execute([$comment_id]);
        
        $message = $is_admin ? 'Komentarz usunięty przez administratora!' : 'Komentarz usunięty pomyślnie!';
        echo json_encode(['success' => true, 'message' => $message]);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Nieprawidłowa metoda!']);
}
?>