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
    $photoData = $input['photo'] ?? '';
    
    if (empty($photoData)) {
        echo json_encode(['success' => false, 'message' => 'Brak danych zdjęcia!']);
        exit;
    }
    
    try {
      
        $uploadDir = 'uploads/profile_photos/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $imageData = explode(',', $photoData);
        if (count($imageData) < 2) {
            echo json_encode(['success' => false, 'message' => 'Nieprawidłowy format zdjęcia!']);
            exit;
        }
        
        $encodedImage = $imageData[1];
        $decodedImage = base64_decode($encodedImage);
        
        
        $mimeType = $imageData[0];
        $extension = 'jpg'; 
        if (strpos($mimeType, 'jpeg') !== false) {
            $extension = 'jpg';
        } elseif (strpos($mimeType, 'png') !== false) {
            $extension = 'png';
        } elseif (strpos($mimeType, 'gif') !== false) {
            $extension = 'gif';
        } elseif (strpos($mimeType, 'webp') !== false) {
            $extension = 'webp';
        }
        
        
        $stmt = $pdo->prepare("SELECT photo FROM uzytkownicy WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $oldPhoto = $stmt->fetchColumn();
        
        if ($oldPhoto && file_exists($oldPhoto)) {
            unlink($oldPhoto); 
        }
        
  
        $fileName = 'user_' . $_SESSION['user_id'] . '_' . time() . '.' . $extension;
        $filePath = $uploadDir . $fileName;
      
        if (file_put_contents($filePath, $decodedImage)) {
            
            $stmt = $pdo->prepare("UPDATE uzytkownicy SET photo = ? WHERE id = ?");
            $result = $stmt->execute([$filePath, $_SESSION['user_id']]);
            
            if ($result) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Zdjęcie zaktualizowane!',
                    'photo_path' => $filePath,
                    'file_size' => filesize($filePath),
                    'user_id' => $_SESSION['user_id']
                ]);
            } else {
              
                unlink($filePath);
                echo json_encode(['success' => false, 'message' => 'Błąd zapisu do bazy danych!']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Błąd zapisu pliku na dysku!']);
        }
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Nieprawidłowa metoda!']);
}
?>