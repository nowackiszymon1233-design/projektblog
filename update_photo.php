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
    $photo = $input['photo'] ?? '';
    
    if (empty($photo)) {
        echo json_encode(['success' => false, 'message' => 'Brak danych zdjęcia!']);
        exit;
    }
    
    try {
        
        $stmt = $pdo->prepare("UPDATE uzytkownicy SET photo = ? WHERE id = ?");
        $result = $stmt->execute([$photo, $_SESSION['user_id']]);
        
        if ($result) {
            
            $checkStmt = $pdo->prepare("SELECT photo FROM uzytkownicy WHERE id = ?");
            $checkStmt->execute([$_SESSION['user_id']]);
            $user = $checkStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && !empty($user['photo'])) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Zdjęcie zaktualizowane!',
                    'photo_length' => strlen($user['photo']),
                    'user_id' => $_SESSION['user_id']
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Zdjęcie nie zostało zapisane!']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Błąd podczas aktualizacji!']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Nieprawidłowa metoda!']);
}
?>