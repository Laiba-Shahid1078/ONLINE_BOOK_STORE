<?php

$conn = new mysqli("localhost", "root", "", "project");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $error = "";

    $sql = "INSERT INTO customers (c_name, c_email) VALUES ('$fullname', '$email')";

    if($conn->query($sql) === TRUE){
        header("Location: customerLogin.php");
        exit();
    }
    else{
        $error = "Error: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Online Book Store - Customer Sign Up</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: url("allRounder.webp") no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      min-height: 100vh;
      position: relative;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 0;
    }

    nav {
      background: linear-gradient(to right , #3b5f47, white);
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    nav .logo {
      font-size: 32px;
      /* font-weight: bold; */
      color: white;
      font-style: italic;
      font-family: 'Brush Script MT', cursive;  /* stylish font */
      letter-spacing: 1px;    /*  gap in letters */
    }

    nav ul {
      display: flex;
      list-style: none;
      gap: 25px;
    }

    nav ul li a {
      text-decoration: none;
      color: #004d40;
      font-size: 16px;
      padding: 8px;
      display: block;
      transition: color 0.3s ease;
    }

    nav ul li a:hover {
      color: #00796b;
    }

    .hero {
      text-align: center;
      padding: 60px 20px 20px;
      position: relative;
      z-index: 1;
    }

    .hero h1 {
      font-size: 38px;
      color: #fff;
    }

    .hero p {
      font-size: 18px;
      margin-top: 10px;
      color: #e0f2f1;
    }

    .login-container {
      max-width: 400px;
      background: linear-gradient(to left , #3b5f47 ,  white);
      padding: 30px;
      border-radius: 12px;
      margin: 40px auto;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
      z-index: 1;
      position: relative;
    }

    .login-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #004d40;
    }

    .login-container input[type="text"],
    .login-container input[type="email"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    .login-container input[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #004d40;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      color: white;
      transition: background-color 0.3s;
    }

    .login-container input[type="submit"]:hover {
      background-color: #00796b;
    }

    .footer {
      text-align: center;
      margin-top: 40px;
      font-size: 14px;
      color: #e0f2f1;
      position: relative;
      z-index: 1;
    }

    .back {
      text-decoration: none;
      color: #004d40 ;
      background-color: transparent;
      padding: 50px 50px;
      border-radius: 8px;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        align-items: flex-start;
      }

      nav ul {
        flex-direction: column;
        gap: 10px;
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <nav>
    <div class="logo">📚  Books Villa</div>
    <ul>
      <li><a href="home.html">Home</a></li>
      <li><a href="#">About us</a></li>
      <li><a href="#">Contact Us</a></li>
    </ul>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Create Your Account</h1>
    <p>Sign up to explore books, leave reviews, and more!</p>
  </section>

  <!-- Customer Sign Up Form -->
  <div class="login-container">
    <h2>Customer Sign Up</h2>

    <?php
    if(!empty($error)):
    ?>

    <p style="color:red; font-size:15px; text-align:center; margin-bottom:10px;">
        <?= $error ?>
    </p>
    
    <?php
    endif;
    ?>

    <form method="POST" action="">
      <input type="text" name="fullname" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>
      <input type="submit" value="Sign Up">
        <br><br>
      <a href="customerLogin.php" class="back">Already have an Account? Login</a>
    </form>
  </div>

  <div class="footer">
    &copy; 2025 Online Book Store | Designed with 📘 and 💻
  </div>

</body>
</html>