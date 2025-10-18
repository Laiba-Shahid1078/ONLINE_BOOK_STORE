<?php

include("../configration/connection.php");
include("../layout/layout.html");

// validate if id is passed in URL
if(!isset($_GET['id']) || empty($_GET['id'])){
    die("Invalid Request: ID missing");
}

// escape id & Change value to number for safety AND Make sure the value is a number :)
$id = intval($_GET['id']);

// get department data for this id
$sql = "SELECT * FROM author WHERE author_id = $id";
$result = mysqli_query($conn, $sql);

// if found, fetch it
if($row = mysqli_fetch_assoc($result)){
    $authorName = $row['author_name'];
    $authorDOB = $row['author_dob'];
    $authorEmail = $row['author_email'];
    $authorGenre = $row['author_genre'];
}
else{
    die("Author not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Villa</title>
</head>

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

<body>

<div class="container mt-5">
    <h2>Edit Author Details</h2>

    <form action="updateAuthor.php" method="POST">
        <!-- send the id as hidden -->
        <input type="hidden" name="author_id" value="<?php echo $id; ?>">

            <div class="mb3">
                <label for="Name">Name</label>
                <input type="text" name="aName" value="<?php echo htmlspecialchars($authorName); ?>">            
            </div>
            <div class="mb3">
                <label for="d.o.b">Date of Birth</label>
                <input type="date" name="aDOB" value="<?php echo htmlspecialchars($authorDOB); ?>">    
            </div>
            <div class="mb3">
                <label for="Email">Email</label>
                <input type="email" name="aEmail" value="<?php echo htmlspecialchars($authorEmail); ?>">
            </div>
            <div class="mb3">
                <label for="Genre">Genre</label>
                <input type="text" name="aGenre" value="<?php echo htmlspecialchars($authorGenre); ?>">
            </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

</body>
</html>