<?php

include("../layout/layout.html");

$conn = new mysqli("localhost", "root", "", "project");

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT c_id, c_name, c_email FROM customers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Registered Customers</title>
<style>
    body{
      background: linear-gradient(to right, white, #3b5f47); 
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
    }

    table {
      width: 60%;
      margin: 40px auto;
      background: #e8f5e9;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      border-radius: 8px;
      border-collapse: collapse;
      overflow: hidden;
    }

    thead {
      background: #3e7a52ff;
      color: white;
    }

    thead th {
      padding: 12px;
      font-size: 15px;
      font-weight: 600;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    tbody td {
      padding: 10px;
      border-bottom: 1px solid #c8e6c9;
      text-align: center;
    }

    tbody tr:hover {
      background: #c8e6c9;
    }

    /* Rounded top corners only for header */
    thead th:first-child {
      border-top-left-radius: 8px;
    }
    thead th:last-child {
      border-top-right-radius: 8px;
    }
</style>
</head>
<body>

<h2 style="text-align:center; margin-top:40px;">Registered Customers</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer Name</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
    <?php
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['c_id']}</td>
                    <td>{$row['c_name']}</td>
                    <td>{$row['c_email']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No customers yet</td></tr>";
    }
    ?>
    </tbody>
</table>

</body>
</html>
