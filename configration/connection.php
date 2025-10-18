<?php

$serverName = "localhost";
$userName = "root";
$password = "";
$data_base = "project";

$conn = mysqli_connect($serverName, $userName, $password, $data_base);

if($conn){
    // echo "Connected Successfully ". "<br>";
}
else{
    echo "Connection Failed" . "<br>" . "Try Again";
}


?>