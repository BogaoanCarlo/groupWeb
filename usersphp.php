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
<h1>Users</h1>
        
        
        <?php

        if ($result3->num_rows > 0) {
            
        ?>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Password</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while($row = $result3->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['ID']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['password']}</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
        
        <?php
        } else {
            echo "<p>No users found.</p>";
        }
        $conn2->close();
        ?>

