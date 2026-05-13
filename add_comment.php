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
    
    $action = $input['action'] ?? 'add';
    $post_id = intval($input['post_id'] ?? 0);
    $content = trim($input['content'] ?? '');
    $comment_id = intval($input['comment_id'] ?? 0);
    
    if (empty($content) || $post_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Dane nieprawidłowe!']);
        exit;
    }
    
    try {
        if ($action === 'edit' && $comment_id > 0) {
           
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
                echo json_encode(['success' => false, 'message' => 'Nie możesz edytować cudzych komentarzy!']);
                exit;
            }
            
            $stmt = $pdo->prepare("UPDATE komentarze SET content = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$content, $comment_id]);
            
            $message = $is_admin ? 'Komentarz zaktualizowany przez administratora!' : 'Komentarz zaktualizowany!';
            echo json_encode(['success' => true, 'message' => $message]);
            
        } else {
        
            $stmt = $pdo->prepare("INSERT INTO komentarze (post_id, user_id, content) VALUES (?, ?, ?)");
            $stmt->execute([$post_id, $_SESSION['user_id'], $content]);
            
            echo json_encode(['success' => true, 'message' => 'Komentarz dodany!', 'comment_id' => $pdo->lastInsertId()]);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
    }
}
?>