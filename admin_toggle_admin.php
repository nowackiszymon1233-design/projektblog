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
    $is_admin = filter_var($input['is_admin'] ?? false, FILTER_VALIDATE_BOOLEAN);
    
    if ($user_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Nieprawidłowe ID użytkownika!']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE uzytkownicy SET is_admin = ? WHERE id = ?");
        $stmt->execute([$is_admin ? 1 : 0, $user_id]);
        
        $message = $is_admin ? 'Nadano uprawnienia administratora!' : 'Odebrano uprawnienia administratora!';
        echo json_encode(['success' => true, 'message' => $message]);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
    }
}
?>