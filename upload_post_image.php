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
    
    $title = trim($input['title'] ?? '');
    $content = trim($input['content'] ?? '');
    $imageData = $input['image'] ?? '';
    
    if (empty($title) || empty($content)) {
        echo json_encode(['success' => false, 'message' => 'Tytuł i treść są wymagane!']);
        exit;
    }
    
    try {
        $imagePath = null;
        
       
        if (!empty($imageData)) {
            $uploadDir = 'uploads/post_images/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
      
            $imageDataParts = explode(',', $imageData);
            if (count($imageDataParts) >= 2) {
                $encodedImage = $imageDataParts[1];
                $decodedImage = base64_decode($encodedImage);
              
                $mimeType = $imageDataParts[0];
                $extension = 'jpg';
                
                if (strpos($mimeType, 'png') !== false) {
                    $extension = 'png';
                } elseif (strpos($mimeType, 'gif') !== false) {
                    $extension = 'gif';
                } elseif (strpos($mimeType, 'webp') !== false) {
                    $extension = 'webp';
                }
                
                
                $fileName = 'post_' . $_SESSION['user_id'] . '_' . time() . '_' . uniqid() . '.' . $extension;
                $imagePath = $uploadDir . $fileName;
                
           
                if (!file_put_contents($imagePath, $decodedImage)) {
                    echo json_encode(['success' => false, 'message' => 'Błąd zapisu zdjęcia!']);
                    exit;
                }
            }
        }
        

        $stmt = $pdo->prepare("INSERT INTO posty (user_id, title, content, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $title, $content, $imagePath]);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Post dodany!', 
            'post_id' => $pdo->lastInsertId(),
            'image_path' => $imagePath
        ]);
        
    } catch(PDOException $e) {
      
        if ($imagePath && file_exists($imagePath)) {
            unlink($imagePath);
        }
        echo json_encode(['success' => false, 'message' => 'Błąd: ' . $e->getMessage()]);
    }
}
?>