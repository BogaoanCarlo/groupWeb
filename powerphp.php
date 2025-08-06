<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login_db";

// Create connection
$conn2 = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn2->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
<h1>Power Users</h1>
        
        
        <?php

        if ($result5->num_rows > 0) {
            
        ?>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Account Number</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while($row = $result5->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['ID']}</td>
                        <td>{$row['accNum']}</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
        
        <?php
        } else {
            echo "<p>No power users found.</p>";
        }
        $conn2->close();
        ?>

