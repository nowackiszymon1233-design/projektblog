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
            u.id,
            u.username,
            u.email,
            u.photo,
            u.is_admin,
            u.created_at,
            COUNT(p.id) as post_count
        FROM uzytkownicy u
        LEFT JOIN posty p ON u.id = p.user_id
        GROUP BY u.id
        ORDER BY u.created_at DESC
    ");
    
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'users' => $users]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
}
?>