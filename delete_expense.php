<?php

require_once 'config.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

try {
   
    $stmt = $pdo->prepare("DELETE FROM expenses WHERE id = :id");
    $stmt->execute([':id' => $id]);
    

    header("Location: index.php?success=deleted");
    exit();
    
} catch(PDOException $e) {
    
    session_start();
    $_SESSION['errors'] = ["Error deleting expense: " . $e->getMessage()];
    header("Location: index.php");
    exit();
}
?>