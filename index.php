<?php

require_once 'config.php';


$categories = getCategories($pdo);


try {
    
    $stmt = $pdo->query("SELECT COALESCE(SUM(amount), 0) as total FROM expenses");
    $totalExpenses = $stmt->fetch()['total'];
    
    
    $stmt = $pdo->query("
        SELECT 
            c.id,
            c.category_name,
            c.color_code,
            COALESCE(SUM(e.amount), 0) as total,
            COUNT(e.id) as expense_count
        FROM categories c
        LEFT JOIN expenses e ON c.id = e.category_id
        GROUP BY c.id, c.category_name, c.color_code
        ORDER BY total DESC
    ");
    $categoryTotals = $stmt->fetchAll();
    
   
    $stmt = $pdo->query("
        SELECT 
            e.*,
            c.category_name,
            c.color_code as category_color
        FROM expenses e
        JOIN categories c ON e.category_id = c.id
        ORDER BY e.expense_date DESC, e.created_at DESC
    ");
    $expenses = $stmt->fetchAll();
    
} catch(PDOException $e) {
    $error = "Error fetching data: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <h1>Expense Tracker</h1>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="success-message">
                <?php 
                switch($_GET['success']) {
                    case 'added':
                        echo "Expense added successfully!";
                        break;
                    case 'updated':
                        echo "Expense updated successfully!";
                        break;
                    case 'deleted':
                        echo "Expense deleted successfully!";
                        break;
                }
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        
        <div class="summary-cards">
            <div class="card total">
                <h3>Total Expenses</h3>
                <div class="amount">₱<?php echo number_format($totalExpenses, 2); ?></div>
            </div>
            
            <?php 
            $displayCategories = array_slice($categoryTotals, 0, 4); // Show top 4 categories
            foreach($displayCategories as $category): 
                if($category['total'] > 0):
            ?>
            <div class="card" style="border-top: 4px solid <?php echo $category['color_code']; ?>">
                <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
                <div class="amount">₱<?php echo number_format($category['total'], 2); ?></div>
                <small><?php echo $category['expense_count']; ?> expenses</small>
            </div>
            <?php 
                endif;
            endforeach; 
            ?>
        </div>
        
        <!-- Add Expense Form -->
        <div class="form-container">
            <h2>Add New Expense</h2>
            <form action="add_expense.php" method="POST" id="expenseForm">
                <div class="form-group">
                    <label for="expense_name">Expense Name *</label>
                    <input type="text" id="expense_name" name="expense_name" required>
                </div>
                
                <div class="form-group">
                    <label for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" 
                                style="color: <?php echo $category['color_code']; ?>">
                            <?php echo htmlspecialchars($category['category_name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="amount">Amount (₱) *</label>
                    <input type="number" id="amount" name="amount" step="0.01" min="0.01" required>
                </div>
                
                <div class="form-group">
                    <label for="expense_date">Date *</label>
                    <input type="date" id="expense_date" name="expense_date" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description (Optional)</label>
                    <textarea id="description" name="description"></textarea>
                </div>
                
                <button type="submit" class="btn">Add Expense</button>
            </form>
        </div>
        
        
        <div class="form-container" style="margin-top: 20px;">
            <h2>Manage Categories</h2>
            <button onclick="toggleCategoryForm()" class="btn" style="background: #27ae60; margin-bottom: 15px;">
                <i class="fas fa-plus"></i>
            </button>
            
           
            <div id="categoryForm" style="display: none;">
                <form action="add_category.php" method="POST">
                    <div class="form-group">
                        <label for="category_name">Category Name *</label>
                        <input type="text" id="category_name" name="category_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="category_description">Description</label>
                        <textarea id="category_description" name="category_description"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="color_code">Color Code</label>
                        <input type="color" id="color_code" name="color_code" value="#3498db">
                    </div>
                    
                    <button type="submit" class="btn">Save Category</button>
                    <button type="button" onclick="toggleCategoryForm()" class="btn" style="background: #95a5a6;">Cancel</button>
                </form>
            </div>
            
           
            <div class="categories-list">
                <h3>Existing Categories</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                    <?php foreach($categories as $category): ?>
                    <div class="category-item" style="background: <?php echo $category['color_code']; ?>20; padding: 10px; border-radius: 5px; border-left: 4px solid <?php echo $category['color_code']; ?>;">
                        <strong><?php echo htmlspecialchars($category['category_name']); ?></strong>
                        <?php if($category['category_description']): ?>
                        <br><small><?php echo htmlspecialchars($category['category_description']); ?></small>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        
        <div class="table-container">
            <h2>Expense History</h2>
            
            <?php if (empty($expenses)): ?>
                <p style="text-align: center; padding: 20px;">No expenses recorded yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($expenses as $expense): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($expense['expense_name']); ?></td>
                            <td>
                                <span style="background: <?php echo $expense['category_color']; ?>20; color: <?php echo $expense['category_color']; ?>; padding: 3px 8px; border-radius: 12px; font-size: 12px;">
                                    <?php echo htmlspecialchars($expense['category_name']); ?>
                                </span>
                            </td>
                            <td>₱<?php echo number_format($expense['amount'], 2); ?></td>
                            <td><?php echo date('M d, Y', strtotime($expense['expense_date'])); ?></td>
                            <td><?php echo htmlspecialchars($expense['description'] ?: '-'); ?></td>
                            <td class="actions">
                                <a href="edit_expense.php?id=<?php echo $expense['id']; ?>" class="btn btn-edit">Edit</a>
                                <a href="delete_expense.php?id=<?php echo $expense['id']; ?>" class="btn btn-delete">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    function toggleCategoryForm() {
        const form = document.getElementById('categoryForm');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
    </script>
    
    <script src="script.js"></script>
</body>
</html>