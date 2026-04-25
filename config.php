<?php

$host = 'localhost';
$port = '5432';
$dbname = 'expense_tracker';
$user = 'postgres'; 
$password = 'leomer'; 
$schema = 'tracker';

try {

    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;options='--client_encoding=UTF8'";
    $pdo = new PDO($dsn, $user, $password);
    
   
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
   
    $pdo->exec("SET search_path TO $schema, public");
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}


function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}


function getCategories($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY category_name");
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        return [];
    }
}


function getCategoryById($pdo, $id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    } catch(PDOException $e) {
        return null;
    }
}


session_start();
?>