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
    $post_id = intval($input['post_id'] ?? 0);
    
    if ($post_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Nieprawidłowe ID posta!']);
        exit;
    }
    
    try {
      
        $stmt = $pdo->prepare("SELECT is_admin FROM uzytkownicy WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $is_admin = $user['is_admin'] ?? 0;
        
    
        $stmt = $pdo->prepare("SELECT user_id, image FROM posty WHERE id = ?");
        $stmt->execute([$post_id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$post) {
            echo json_encode(['success' => false, 'message' => 'Post nie istnieje!']);
            exit;
        }
        
        
        if (!$is_admin && $post['user_id'] != $_SESSION['user_id']) {
            echo json_encode(['success' => false, 'message' => 'Nie możesz usunąć cudzego posta!']);
            exit;
        }
        
     
        if (!empty($post['image']) && file_exists($post['image'])) {
            unlink($post['image']);
        }
      
        $stmt = $pdo->prepare("DELETE FROM posty WHERE id = ?");
        $stmt->execute([$post_id]);
        
        $message = $is_admin ? 'Post usunięty przez administratora!' : 'Post usunięty pomyślnie!';
        echo json_encode(['success' => true, 'message' => $message]);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Nieprawidłowa metoda!']);
}
?>