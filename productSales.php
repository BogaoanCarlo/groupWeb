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
    die("Connection failed: " . $conn->connect_error);
}

?>
<h1>Product Sales</h1>
        
        
        <?php

        if ($result->num_rows > 0) {
            
        ?>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while($row = $result->fetch_assoc()) {
                    $total = $row["Quantity"] * $row["Price"];
                    echo "<tr>
                        <td>{$row['ID']}</td>
                        <td>{$row['Name']}</td>
                        <td>{$row['Quantity']}</td>
                        <td>P" . number_format($row['Price'], 2) . "</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
        
        <?php
        } else {
            echo "<p>No transactions found.</p>";
        }
        $conn->close();
        ?>

