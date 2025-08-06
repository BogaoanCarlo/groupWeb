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
<h1>Transaction History</h1>
        
        
        <?php

        if ($result2->num_rows > 0) {
            
        ?>
        
        <table>
            <thead>
                <tr>
                    <th>refNum</th>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while($row = $result2->fetch_assoc()) {
                    $total = $row["Quantity"] * $row["Price"];
                    echo "<tr>
                        <td>{$row['refNum']}</td>
                        <td>{$row['Name']}</td>
                        <td>{$row['Quantity']}</td>
                        <td>P" . number_format($row['Price'], 2) . "</td>
                        <td>{$row['Date']}</td>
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

