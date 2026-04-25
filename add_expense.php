<?php

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 
    $expense_name = sanitize($_POST['expense_name']);
    $category_id = sanitize($_POST['category_id']);
    $amount = sanitize($_POST['amount']);
    $expense_date = sanitize($_POST['expense_date']);
    $description = sanitize($_POST['description'] ?? '');
    
    
    $errors = [];
    
    if (empty($expense_name)) {
        $errors[] = "Expense name is required";
    }
    
    if (empty($category_id) || !is_numeric($category_id)) {
        $errors[] = "Valid category is required";
    }
    
    if (empty($amount) || !is_numeric($amount) || $amount <= 0) {
        $errors[] = "Valid amount is required";
    }
    
    if (empty($expense_date)) {
        $errors[] = "Date is required";
    }
    
    
    if (empty($errors)) {
        try {
            $sql = "INSERT INTO expenses (expense_name, category_id, amount, expense_date, description) 
                    VALUES (:expense_name, :category_id, :amount, :expense_date, :description)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':expense_name' => $expense_name,
                ':category_id' => $category_id,
                ':amount' => $amount,
                ':expense_date' => $expense_date,
                ':description' => $description
            ]);
            
            
            header("Location: index.php?success=added");
            exit();
            
        } catch(PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
    
    
    if (!empty($errors)) {
        session_start();
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header("Location: index.php");
        exit();
    }
} else {
   
    header("Location: index.php");
    exit();
}
?>