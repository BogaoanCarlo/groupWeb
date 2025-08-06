<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "product";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $record = $_POST['record'];
    list($name, $quantity, $price) = explode(',', $record);

    // Sanitize input
    $name = $conn->real_escape_string($name);
    $quantity = intval($quantity);
    $price = floatval($price);

    
    // Handle table1 operations (your existing logic)
    $checkSql = "SELECT * FROM table1 WHERE Name='$name'";
    $result = $conn->query($checkSql);

    if ($result->num_rows > 0) {
        $num = 1;
        $updateSql = "UPDATE table1 SET Quantity = Quantity + $num WHERE Name='$name'";
        $updateSql231 = "UPDATE table1 SET Price = Price + $price WHERE Name='$name'";
        
        if ($conn->query($updateSql) && $conn->query($updateSql231)) {
            echo "Inventory updated successfully.";
        } else {
            echo "Error updating inventory: " . $conn->error;
        }
    } else {
        $insertSql = "INSERT INTO table1 (Name, Quantity, Price) VALUES ('$name', $quantity, $price)";
        if ($conn->query($insertSql)) {
            echo "New item added to inventory.";
        } else {
            echo "Error adding to inventory: " . $conn->error;
        }
    }

    $conn->close();
}
?>