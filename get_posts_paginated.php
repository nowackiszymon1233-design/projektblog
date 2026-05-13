<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Nie zalogowano!']);
    exit;
}


$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 10; 
$offset = ($page - 1) * $limit;

try {
   
    $countStmt = $pdo->query("SELECT COUNT(*) FROM posty");
    $totalPosts = $countStmt->fetchColumn();
    $totalPages = ceil($totalPosts / $limit);
    
   
    $stmt = $pdo->prepare("
        SELECT 
            p.*,
            u.username,
            u.photo as user_photo
        FROM posty p 
        JOIN uzytkownicy u ON p.user_id = u.id 
        ORDER BY p.created_at DESC
        LIMIT :limit OFFSET :offset
    ");
    
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true, 
        'posts' => $posts,
        'pagination' => [
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_posts' => $totalPosts,
            'per_page' => $limit
        ]
    ]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
}
?>