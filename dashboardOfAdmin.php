<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | BookNest</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: url("Adashboard.png") no-repeat center center fixed;
      background-size: cover;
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

    .dashboard-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 80px 20px;
      position: relative;
      z-index: 1;
      color: #004d40;
    }

    .dashboard-container h1 {
      font-size: 38px;
      margin-bottom: 40px;
      color: white ;
    }

    .card-boxes{
      display: flex;
      gap: 40px;
      justify-content: center; /* Row center*/
      flex-wrap: wrap;
      margin-top: 100px;
    }


    .card {
      background:linear-gradient(to right , #3b5f47, white)  ;
      padding: 30px;
      border-radius: 15px;
      width: 260px;
      text-align: center;
      backdrop-filter: blur(5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-8px);
    }

    .card h2 {
      margin-bottom: 15px;
      color: #004d40;
    }

    .card p {
      margin-bottom: 20px;
      color: #004d40;
    }

    .card a {
      text-decoration: none;
      color: #ffffff;
      background: #00796b;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    .card a:hover {
      background: #004d40;
    }

    .back {
      text-decoration: none;
      color: #ffffff;
      background: #00796b;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: bold;
      transition: background 0.3s ease;
      
    }

    @media (max-width: 768px) {
      .card-boxes {
        flex-direction: column;
        align-items: center;
      }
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

  <!-- Dashboard Content -->
  <div class="dashboard-container">
    <!-- <h1>Welcome to Admin Dashboard </h1> -->
    <div class="card-boxes">
      <div class="card">
        <h2>Books</h2>
        <a href="#">Manage Books</a>
      </div>

      <div class="card">
        <h2>Author</h2>
        <a href="../crudAuthor/allAuthor.php">Manage Author</a>
      </div>

      <div class="card">
        <h2>Customer</h2>
        <a href="adminCustomers.php">Customer Details</a>
      </div>
    </div>

    </div>
    <br><br>
    
  </div>

</body>
</html>
