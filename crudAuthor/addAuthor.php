<?php

include("../configration/connection.php");
include("../layout/layout.html");

$authorName = "";
$authorDOB = "";
$authorEmail = "";
$authorGenre = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $authorName = $_POST['aName'];
  $authorDOB = $_POST['aDOB'];
  $authorEmail = $_POST['aEmail'];
  $authorGenre = $_POST['aGenre'];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Villa</title>

<style>

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

body {
      background: url("ACrud.png") no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      min-height: 100vh;
      position: relative;
}

/* Container */
.container {
  max-width: 500px;
  margin: 40px auto;
  background: #e8f5e9; /* light green */
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
}

/* Heading */
.container h1 {
  text-align: center;
  color: #2e7d32;
  margin-bottom: 20px;
  font-size: 24px;
}

/* Form Labels */
.mb3 label {
  display: block;
  margin-bottom: 6px;
  font-weight: 500;
  color: #1b5e20;
}

/* Form Inputs */
.mb3 input {
  width: 100%;
  padding: 10px;
  border: 1px solid #c8e6c9;
  border-radius: 6px;
  margin-bottom: 15px;
  font-size: 14px;
  outline: none;
  transition: border 0.3s ease;
}

.mb3 input:focus {
  border-color: #2e7d32;
  box-shadow: 0 0 5px rgba(46, 125, 50, 0.4);
}

</style>

</head>
<body>

    <div class="container my-4">
        
        <h1 style="text-align: center;">Add Author</h1>

        <form method="POST" action="createAuthor.php">
            <div class="mb3">
                <label for="Name">Name</label>
                <input type="text" name="aName" placeholder="Enter Author Name" required id="name" aria-describedby="authorName">
            </div>
            <div class="mb3">
                <label for="d.o.b">Date of Birth</label>
                <input type="date" name="aDOB" placeholder="Enter Birth Date" required id="dob" aria-describedby="date of birth">
            </div>
            <div class="mb3">
                <label for="Email">Email</label>
                <input type="email" name="aEmail" placeholder="Enter Email" required id="email" aria-describedby="email">
            </div>
            <div class="mb3">
                <label for="Genre">Genre</label>
                <input type="text" name="aGenre" placeholder="Enter Genre" required id="genre" aria-describedby="authorGenre">
            
            <button type="submit" class="btn-center">Add Author</button>
            
        </form>

    </div>
    
</body>
</html>