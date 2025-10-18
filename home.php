<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Online Book Store</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
      background: url("bgHome.jpg") no-repeat center center fixed;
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

    nav .logo {
      font-size: 24px;
      font-weight: bold;
      color: #004d40;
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

   

/* Main Section (Cards on White Wall) */
.main-section {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: flex-start; /* Align to left side where white wall is */
    align-items: center;
    gap: 30px;
    height: 80vh;
    padding-left: 25%;  /* push cards to left */
}
.main-heading {
  font-size: 48px;
  color: #3b5f47  ;
  background:linear-gradient(to left, #3b5f47, white)  ;
  width:60% ;
  border-radius:70px ;
  text-align: center;
  margin-top: 60px;
  margin-left: 200px;
  position:relative ;
}


/* Card Styling */
.card {
    background:linear-gradient(to left , #3b5f47 ,  white)  ;
    padding: 60px;
    border-radius: 15px;
    text-align: center;
    width: 300px ;
    box-shadow: 0 6px 15px rgba(0,0,0,0.3);
    cursor: pointer;
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-8px);
}

.card h2 {
    margin-bottom: 45px;
    color:white ;
} 

.card a {
    text-decoration: none;
    font-weight: bold;
    font-size: 25px;
    padding: 10px 20px;
    color: #2f4f3e;
    border-radius: 8px; 
    transition: background 0.3s;
}
.card img {
    width: 80px;
    height: 80px;
    margin-bottom: 20px;
}


/* Responsive for mobile */
@media (max-width: 768px) {
    .main-section {
        flex-direction: column;
        justify-content: center;
        padding-left: 0;
    }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav>
    <div class="logo">📚 Online Book Store</div>
    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Contact Us</a></li>
    </ul>
</nav>
<h2 class="main-heading">Welcome to Online Book Store</h2>

<!-- Main Section -->
<div class="main-section">
  
    <!-- Admin Card -->
    <div class="card">
        <img src="home-admin.png" alt="Admin Icon">
        <a href="adminLogin.php">Admin</a>
    </div>

    <!-- Customer Card -->
    <div class="card">
        <img src="home-customer.png" alt="Customer Icon">
        <a href="customerLogin.php">Customer</a>
    </div>
</div>

</body>
</html>