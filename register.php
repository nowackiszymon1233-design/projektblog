<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $username = trim($input['username'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';
    
    
    if (empty($username) || empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Wszystkie pola są wymagane!']);
        exit;
    }
    
    if (strlen($username) < 3) {
        echo json_encode(['success' => false, 'message' => 'Nazwa użytkownika musi mieć min. 3 znaki!']);
        exit;
    }
    
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Hasło musi mieć min. 6 znaków!']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Nieprawidłowy adres email!']);
        exit;
    }
    
    try {
        
        $stmt = $pdo->prepare("SELECT id FROM uzytkownicy WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Użytkownik już istnieje!']);
            exit;
        }
        
       
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
    
        $stmt = $pdo->prepare("INSERT INTO uzytkownicy (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $hashedPassword]);
        
        echo json_encode(['success' => true, 'message' => 'Rejestracja udana!']);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Błąd rejestracji: ' . $e->getMessage()]);
    }
}
?>