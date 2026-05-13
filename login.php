<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $username = trim($input['username'] ?? '');
    $password = $input['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Wszystkie pola są wymagane!']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM uzytkownicy WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = (bool)$user['is_admin']; 
            
            echo json_encode([
                'success' => true,
                'message' => 'Logowanie udane!',
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'photo' => $user['photo'],
                    'is_admin' => (bool)$user['is_admin'] 
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Nieprawidłowa nazwa użytkownika lub hasło!']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Błąd logowania: ' . $e->getMessage()]);
    }
}
?>