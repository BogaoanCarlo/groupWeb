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
    header("HTTP/1.1 500 Internal Server Error");
    exit();
}

$id = intval($_POST['id']);
$action = $_POST['action'] === 'increase' ? '+' : '-';

// Update stock
$sql = "UPDATE admin SET Stock = Stock $action 1 WHERE ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if (!$stmt->execute()) {
    header("HTTP/1.1 500 Internal Server Error");
}

$conn->close();
?>