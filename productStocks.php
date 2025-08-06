<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "product";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['error' => "Connection failed: " . $conn->connect_error]));
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    if ($_POST['action'] == 'delete' && isset($_POST['id'])) {
        $id = intval($_POST['id']);
        $sql = "DELETE FROM admin WHERE ID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => $stmt->error]);
        }
        $stmt->close();
        exit();
    }
    
    if ($_POST['action'] == 'add' && isset($_POST['name']) && isset($_POST['stock'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $stock = intval($_POST['stock']);
        $sql = "INSERT INTO admin (Name, Stock) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $name, $stock);
        
        if ($stmt->execute()) {
            $newId = $stmt->insert_id;
            echo json_encode([
                'success' => true,
                'id' => $newId,
                'name' => $name,
                'stock' => $stock
            ]);
        } else {
            echo json_encode(['error' => $stmt->error]);
        }
        $stmt->close();
        exit();
    }
}

// Regular page load - output HTML
?>
<html>
<head>
    <title>Product Management</title>
    <style>
        .btn-increase, .btn-decrease, .btn-delete, .btn-add {
            padding: 5px 10px;
            margin: 0 5px;
            cursor: pointer;
            border: none;
            border-radius: 3px;
        }
        .btn-increase { background-color: #4CAF50; color: white; }
        .btn-decrease { background-color: #f44336; color: white; }
        .btn-delete { background-color: #ff9800; color: white; }
        .btn-add { background-color: #2196F3; color: white; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        .form-control { padding: 6px 12px; margin: 5px 0; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Product Stocks</h1>

    <!-- Add Product Form -->
    <div style="margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 5px;">
        <h3>Add New Product</h3>
        <div>
            <input type="text" id="productName" class="form-control" placeholder="Product Name" required>
            <input type="number" id="productStock" class="form-control" placeholder="Initial Stock" min="0" value="0" required>
            <button onclick="addProduct()" class="btn-add">Add Product</button>
        </div>
    </div>

    <!-- Products Table -->
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Stock</th>
                <th>Stock Actions</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody id="productsTableBody">
            <?php
            $result = $conn->query("SELECT ID, Name, Stock FROM admin");
            while($row = $result->fetch_assoc()) {
                echo '
                <tr id="product-'.$row['ID'].'">
                    <td>'.$row['ID'].'</td>
                    <td>'.$row['Name'].'</td>
                    <td class="stock-value">'.$row['Stock'].'</td>
                    <td>
                        <button onclick="updateStock('.$row['ID'].', \'increase\')" class="btn-increase">+</button>
                        <button onclick="updateStock('.$row['ID'].', \'decrease\')" class="btn-decrease">-</button>
                    </td>
                    <td>
                        <button onclick="deleteProduct('.$row['ID'].')" class="btn-delete">Delete</button>
                    </td>
                </tr>';
            }
            $conn->close();
            ?>
        </tbody>
    </table>

    <script>
    // Add new product
    function addProduct() {
        const name = document.getElementById('productName').value.trim();
        const stock = document.getElementById('productStock').value;
        
        if (!name) {
            alert('Please enter a product name');
            return;
        }

        fetch(window.location.href, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=add&name=' + encodeURIComponent(name) + '&stock=' + stock
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Add new row to table
                const tbody = document.getElementById('productsTableBody');
                tbody.innerHTML += `
                    <tr id="product-${data.id}">
                        <td>${data.id}</td>
                        <td>${data.name}</td>
                        <td class="stock-value">${data.stock}</td>
                        <td>
                            <button onclick="updateStock(${data.id}, 'increase')" class="btn-increase">+</button>
                            <button onclick="updateStock(${data.id}, 'decrease')" class="btn-decrease">-</button>
                        </td>
                        <td>
                            <button onclick="deleteProduct(${data.id})" class="btn-delete">Delete</button>
                        </td>
                    </tr>
                `;
                // Clear form
                document.getElementById('productName').value = '';
                document.getElementById('productStock').value = '0';
            } else {
                alert('Error adding product: ' + (data.error || 'Unknown error'));
            }
        })
        .catch(error => {
            alert('Error: ' + error);
            console.error('Error:', error);
        });
    }

    // Delete product
    function deleteProduct(productId) {
        if (confirm('Are you sure you want to delete this product?')) {
            fetch(window.location.href, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=delete&id=' + productId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('product-' + productId).remove();
                } else {
                    alert('Error deleting product: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                alert('Error: ' + error);
                console.error('Error:', error);
            });
        }
    }

    // Update stock
    function updateStock(productId, action) {
        const stockElement = document.querySelector(`#product-${productId} .stock-value`);
        let currentStock = parseInt(stockElement.textContent);
        
        if (action === 'decrease' && currentStock <= 0) return;

        const newStock = action === 'increase' ? currentStock + 1 : currentStock - 1;
        stockElement.textContent = newStock;

        fetch('update_stock.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + productId + '&action=' + action
        })
        .then(response => {
            if (!response.ok) {
                stockElement.textContent = currentStock;
                throw new Error('Stock update failed');
            }
        })
        .catch(error => {
            stockElement.textContent = currentStock;
            console.error('Error:', error);
        });
    }
    </script>
</body>
</html>