<?php

require_once 'config.php';


if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$categories = getCategories($pdo);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $expense_name = sanitize($_POST['expense_name']);
    $category_id = sanitize($_POST['category_id']);
    $amount = sanitize($_POST['amount']);
    $expense_date = sanitize($_POST['expense_date']);
    $description = sanitize($_POST['description'] ?? '');
    
    try {
        $sql = "UPDATE expenses 
                SET expense_name = :expense_name, 
                    category_id = :category_id, 
                    amount = :amount, 
                    expense_date = :expense_date, 
                    description = :description 
                WHERE id = :id";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':expense_name' => $expense_name,
            ':category_id' => $category_id,
            ':amount' => $amount,
            ':expense_date' => $expense_date,
            ':description' => $description,
            ':id' => $id
        ]);
        
        header("Location: index.php?success=updated");
        exit();
        
    } catch(PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}


try {
    $stmt = $pdo->prepare("SELECT * FROM expenses WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $expense = $stmt->fetch();
    
    if (!$expense) {
        header("Location: index.php");
        exit();
    }
} catch(PDOException $e) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Expense</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <h1>Edit Expense</h1>
        
        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="form-container">
            <form action="edit_expense.php?id=<?php echo $id; ?>" method="POST" id="expenseForm">
                <div class="form-group">
                    <label for="expense_name">Expense Name *</label>
                    <input type="text" id="expense_name" name="expense_name" 
                           value="<?php echo htmlspecialchars($expense['expense_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" 
                                <?php echo $expense['category_id'] == $category['id'] ? 'selected' : ''; ?>
                                style="color: <?php echo $category['color_code']; ?>">
                            <?php echo htmlspecialchars($category['category_name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="amount">Amount (₱) *</label>
                    <input type="number" id="amount" name="amount" step="0.01" min="0.01" 
                           value="<?php echo htmlspecialchars($expense['amount']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="expense_date">Date *</label>
                    <input type="date" id="expense_date" name="expense_date" 
                           value="<?php echo htmlspecialchars($expense['expense_date']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description (Optional)</label>
                    <textarea id="description" name="description"><?php echo htmlspecialchars($expense['description']); ?></textarea>
                </div>
                
                <button type="submit" class="btn">Update Expense</button>
                <a href="index.php" class="btn" style="background: #95a5a6;">Cancel</a>
            </form>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>