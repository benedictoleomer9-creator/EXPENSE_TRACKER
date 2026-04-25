
function toggleCategoryForm() {
    const form = document.getElementById('categoryForm');
    if (form) {
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
}


function filterByCategory() {
    const filter = document.getElementById('categoryFilter').value;
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const categoryCell = row.querySelector('td:nth-child(2) span');
        if (categoryCell) {
            const category = categoryCell.textContent.trim();
            if (filter === 'all' || category === filter) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });
}


document.addEventListener('DOMContentLoaded', function() {
    const colorInput = document.getElementById('color_code');
    const colorPreview = document.getElementById('color_preview');
    
    if (colorInput && colorPreview) {
        colorInput.addEventListener('input', function() {
            colorPreview.style.backgroundColor = this.value;
        });
    }
    

    const tableContainer = document.querySelector('.table-container');
    if (tableContainer && !document.getElementById('categoryFilter')) {
        const categories = new Set();
        document.querySelectorAll('tbody tr td:nth-child(2) span').forEach(span => {
            categories.add(span.textContent.trim());
        });
        
        if (categories.size > 0) {
            const filterDiv = document.createElement('div');
            filterDiv.className = 'form-group category-filter';
            filterDiv.innerHTML = `
                <label for="categoryFilter">Filter by Category:</label>
                <select id="categoryFilter" onchange="filterByCategory()">
                    <option value="all">All Categories</option>
                    ${Array.from(categories).map(cat => `<option value="${cat}">${cat}</option>`).join('')}
                </select>
            `;
            tableContainer.insertBefore(filterDiv, tableContainer.firstChild.nextSibling);
        }
    }
});


function showCategoryStats() {
    const stats = {};
    document.querySelectorAll('tbody tr').forEach(row => {
        const category = row.querySelector('td:nth-child(2) span').textContent.trim();
        const amount = parseFloat(row.querySelector('td:nth-child(3)').textContent.replace('₱', '').replace(',', ''));
        
        if (!stats[category]) {
            stats[category] = {
                count: 0,
                total: 0
            };
        }
        stats[category].count++;
        stats[category].total += amount;
    });
    
    console.log('Category Statistics:', stats);
    
}