<?php

// if Form submit
if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    $admin_email = "admin@gmail.com";
    $admin_password = "admin0#0";

    $email = $_POST["email"];
    $password = $_POST["password"];

    if($email === $admin_email && $password === $admin_password){
        // Correct credentials → redirect dashboard
        header("Location: dashboardOfAdmin.php");
        exit();
    }
    else{
        $error_message = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Online Book Store - Admin Login</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: url("login.jpg") no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      min-height: 100vh;
      position: relative;
    }

    /* Overlay for darken effect */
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
      background:linear-gradient(to right , #3b5f47, white)  ;
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 10;
    }

    nav .logo{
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

    nav ul li {
      position: relative;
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

    /* Dropdown */
    nav ul li ul {
      position: absolute;
      top: 100%;
      left: 0;
      background-color: white;
      border-radius: 6px;
      min-width: 160px;
      display: none;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    nav ul li:hover ul {
      display: block;
    }

    nav ul li ul li a {
      color: #004d40;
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
      background:linear-gradient(to left , #5a906c ,  white)  ;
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
      background-color: #004d40 ;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      color: white;
      transition: background-color 0.3s;
    }

    .login-container input[type="submit"]:hover {
      background-color: #004d40;
    }

    .footer {
      text-align: center;
      margin-top: 40px;
      font-size: 14px;
      color: #e0f2f1;
      position: relative;
      z-index: 1;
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

    .error{ 
      color: red; 
      text-align: center; 
      margin-bottom: 10px; 
      font-weight: bold; 
    }

  </style>
</head>
<body>

  <!-- Navigation -->
  <nav>
    <div class="logo">📚 Books Villa</div>
    <ul>
      <li><a href="home.php">Home</a></li>
      <li><a href="#">About</a></li>
      <li><a href="#">Contact us</a></li>

    </ul>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Welcome to the Admin Portal</h1>
    <p>Manage books, overiew reviews , monitor payments.</p>
  </section>

  <!-- Admin Login Form -->
  <div class="login-container">
    <h2>Admin Login</h2>

    <?php

      if (!empty($error_message)) {
        echo "<div class='error'>$error_message</div>";
      }

    ?>


    <form method = "POST" action = "">
      <input type="email" name="email" placeholder="Admin Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" value="Login">
    </form>
  </div>

  <div class="footer">
    &copy; 2025 Online Book Store | Designed with 📘 and 💻
  </div>

</body>
</html>