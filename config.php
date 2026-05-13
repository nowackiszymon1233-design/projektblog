<?php

$host = 'localhost';
$dbname = 'projekt';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Błąd połączenia: " . $e->getMessage());
}


function createAdminIfNotExists($pdo) {
    $adminUsername = 'admin';
    $adminEmail = 'admin@localhost.com';
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    
   
    $stmt = $pdo->prepare("SELECT id FROM uzytkownicy WHERE username = ? OR email = ?");
    $stmt->execute([$adminUsername, $adminEmail]);
    
    if (!$stmt->fetch()) {
        
        $stmt = $pdo->prepare("INSERT INTO uzytkownicy (username, email, password, is_admin) VALUES (?, ?, ?, 1)");
        $stmt->execute([$adminUsername, $adminEmail, $adminPassword]);
    }
}


createAdminIfNotExists($pdo);
?>