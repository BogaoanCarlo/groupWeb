<?php
header('Content-Type: application/json');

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

// Get POST data
$refNum = isset($_POST['refNum']) ? $_POST['refNum'] : null;
$name = $conn->real_escape_string($_POST['name']);
$quantity = intval($_POST['quantity']);
$price = floatval($_POST['price']);
$date = date('Y-m-d H:i:s'); // Current timestamp

// Insert into transaction history
$sql = "INSERT INTO tranHistory (Name, Quantity, Price, Date) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sids", $name, $quantity, $price, $date);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'refNum' => $conn->insert_id]);
} else {
    echo json_encode(['error' => "Error: " . $stmt->error]);
}

$conn->close();
?>