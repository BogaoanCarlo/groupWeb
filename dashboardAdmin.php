<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "product";
$dbname2 = "login_db";



// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
$conn2 = new mysqli($servername, $username, $password, $dbname2);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($conn2->connect_error) {
    die("Connection failed: " . $conn2->connect_error);
}

// Fetch data from table1
$sql = "SELECT ID, Name, Quantity, Price FROM table1 ORDER BY ID";
$result = $conn->query($sql);
$sql2 = "SELECT refNum, Name, Quantity, Price, Date FROM tranhistory ORDER BY refNum";
$result2 = $conn->query($sql2);
$sql3 = "SELECT ID, username, email, password FROM members ORDER BY id";
$result3 = $conn2->query($sql3);
$sql4 = "SELECT ID, Name, Stock FROM admin ORDER BY ID";
$result4 = $conn->query($sql4);

$sql5 = "SELECT ID, accNum FROM power ORDER BY ID";
$result5 = $conn2->query($sql5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <title>Product Sales</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #2962ff;
        }
        .dashboard {
            max-width: 1000px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .total-value {
            font-size: 24px;
            font-weight: bold;
            color: #2e7d32;
        }
        .leftside{
            float:left;
            background-color:white;
            width:15em;
            height: 100%;
            line-height:4;
            margin: 0 auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }


    </style>
</head>
<body>
    <div class="leftside">
    <center> <a href="Landing Page (Soteria's Game Archive)Admin.php">
            <img src="Logo.png" height="200px" width="200px" style="margin-top:2em;">
        </a> </center>
        <h3 style="margin-top:15px"> <a href="dashboardAdmin.php?productStocks"> Product Stocks </a> </h3>
   <h3><a href="dashboardAdmin.php?productSales"> Product Sales </a> <br></h3>
    <h3> <a href="dashboardAdmin.php?transactionHistory"> Transaction History </a> <br></h3>
     <h3> <a href="dashboardAdmin.php?users"> Users </a> </h3>
     <h3> <a href="dashboardAdmin.php?power"> Power Users </a> </h3>
     <button onclick="confirmClearHistory()" class="btn btn-danger">Clear Transaction History</button>
    </div>
    <div class="dashboard">
    <?php 

    if(isset($_GET['productStocks'])){
        include('productStocks.php');
    }

    if(isset($_GET['productSales'])){
        include('productSales.php');
    }

    if(isset($_GET['transactionHistory'])){
        include('transactionHistory.php');
    }

    if(isset($_GET['users'])){
        include('usersphp.php');
    }

    if(isset($_GET['power'])){
        include('powerphp.php');
    }
    ?>
    
    </div>
    <script>
function confirmClearHistory() {
    if (confirm('Are you sure you want to delete ALL transaction history? This action cannot be undone.')) {
        // User confirmed - proceed with deletion
        window.location.href = 'dashboardAdmin.php?clearHistory=1';
    }
}

</script>
<?php
// Handle the clearing of transaction history
if (isset($_GET['clearHistory'])) {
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

    // Delete all records from tranHistory table
    $sql = "TRUNCATE TABLE tranHistory";
    
    if ($conn->query($sql)) {
        echo "<script>alert('Transaction history cleared successfully');</script>";
        // Redirect to avoid accidental resubmission
        echo "<script>window.location.href = 'dashboardAdmin.php?transactionHistory';</script>";
    } else {
        echo "<script>alert('Error clearing history: " . $conn->error . "');</script>";
    }

    $conn->close();
}

?>

   
</body>
</html>