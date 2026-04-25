<?php

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $category_name = sanitize($_POST['category_name']);
    $category_description = sanitize($_POST['category_description'] ?? '');
    $color_code = sanitize($_POST['color_code'] ?? '#3498db');
    
    
    $errors = [];
    
    if (empty($category_name)) {
        $errors[] = "Category name is required";
    }
    
    
    if (empty($errors)) {
        try {
          
            $check = $pdo->prepare("SELECT id FROM categories WHERE category_name = :category_name");
            $check->execute([':category_name' => $category_name]);
            
            if ($check->fetch()) {
                $errors[] = "Category already exists";
            } else {
                $sql = "INSERT INTO categories (category_name, category_description, color_code) 
                        VALUES (:category_name, :category_description, :color_code)";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':category_name' => $category_name,
                    ':category_description' => $category_description,
                    ':color_code' => $color_code
                ]);
                
                
                header("Location: index.php?success=category_added");
                exit();
            }
            
        } catch(PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
    
   
    if (!empty($errors)) {
        session_start();
        $_SESSION['errors'] = $errors;
        header("Location: index.php");
        exit();
    }
} else {
    
    header("Location: index.php");
    exit();
}
?>