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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $user_id = intval($input['user_id'] ?? 0);
    
    if ($user_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Nieprawidłowe ID użytkownika!']);
        exit;
    }
    
    
    if ($user_id == $_SESSION['user_id']) {
        echo json_encode(['success' => false, 'message' => 'Nie możesz usunąć samego siebie!']);
        exit;
    }
    
    try {
     
        $pdo->beginTransaction();
        
      
        $stmt = $pdo->prepare("SELECT image FROM posty WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $images = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
      
        foreach ($images as $image) {
            if (!empty($image) && file_exists($image)) {
                unlink($image);
            }
        }
        
       
        $stmt = $pdo->prepare("SELECT photo FROM uzytkownicy WHERE id = ?");
        $stmt->execute([$user_id]);
        $photo = $stmt->fetchColumn();
        if ($photo && file_exists($photo)) {
            unlink($photo);
        }
        
     
        $stmt = $pdo->prepare("DELETE FROM komentarze WHERE user_id = ?");
        $stmt->execute([$user_id]);
        
    
        $stmt = $pdo->prepare("DELETE FROM posty WHERE user_id = ?");
        $stmt->execute([$user_id]);
        
     
        $stmt = $pdo->prepare("DELETE FROM uzytkownicy WHERE id = ?");
        $stmt->execute([$user_id]);
        
        $pdo->commit();
        
        echo json_encode(['success' => true, 'message' => 'Użytkownik usunięty wraz ze wszystkimi jego danymi!']);
        
    } catch(PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
    }
}
?>

