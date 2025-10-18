<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Dashboard - Online Book Store</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: url("Cdashboard.jpg") no-repeat center center fixed;
      background-size: cover;
      position:relative ;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 0;
    }

    nav {
      background: linear-gradient(to right, #3b5f47, white);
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
    }

    nav ul li a:hover {
      color: #00796b;
    }

    .dashboard-heading {
      text-align: center;
      font-size: 32px;
      margin-top: 40px;
      color: #e0f2f1;
      position: relative;
      z-index: 1;
    }

    .book-container {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      padding: 20px; 
      margin: auto;
      position: relative;
      z-index: 7;
    }

    .book-card {
      background-color: rgba(255, 255, 255, 0.9);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
      cursor: pointer;
      transition: transform 0.3s ease;
    }

    .book-card:hover {
      transform: translateY(-8px);
    }

    .book-card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
    }

    .book-card .details {
      padding: 15px;
      color: #004d40;
    }

    .book-card .details h3 {
      margin-bottom: 10px;
      font-size: 20px;
    }

    .footer {
      text-align: center;
      padding: 20px;
      font-size: 14px;
      color: #e0f2f1;
      position: relative;
      z-index: 1;
    }

  </style>
</head>
<body>

  <!-- Navigation Bar -->
  <nav>
    <div class="logo">📚  Books Villa</div>
    <ul>
      <li><a href="home.html">Home</a></li>
      <li><a href="#">Categories</a></li>
      <li><a href="#">Contact</a></li>
    </ul>
  </nav>

  <!-- Dashboard Heading -->
  <h1 class="dashboard-heading">Welcome to Your Book Shelf</h1>

  <!-- Book Cards -->
  <div class="book-container">

    <!-- Book Card 1 -->
    <div class="book-card" onclick="window.location.href='#'">
      <img src="JKP.jpg" alt="Book 1">
      <div class="details">
        <h3>Jannat kay Pattay</h3>
        <p>By Nimra Ahmed</p>
      </div>
    </div>

    <!-- Book Card 2 -->
    <div class="book-card" onclick="window.location.href='#'">
      <img src="A-B-HAYAT.jpg" alt="Book 2">
      <div class="details">
        <h3>Ab-e-Hayat</h3>
        <p>By Umera Ahmmed</p>
      </div>
    </div>

    <!-- Book Card 3 -->
    <div class="book-card" onclick="window.location.href='#'">
      <img src="P-KAMIL.jpg" alt="Book 3">
      <div class="details">
        <h3>Peer e Kamil</h3>
        <p>By Umera Ahmed</p>
      </div>
    </div>

    <div class="book-card" onclick="window.location.href='#'">
        <img src="MUSHAF.jpg" alt="Book 3">
        <div class="details">
          <h3>Mushaf</h3>
          <p>By Nimra Ahmed</p>
        </div>
      </div>

      <div class="book-card" onclick="window.location.href='#'">
        <img src="SULPHITE.jpg" alt="Book 3">
        <div class="details">
          <h3>Sulphite</h3>
          <p>By Noor Rajppot</p>
        </div>
      </div>

      <div class="book-card" onclick="window.location.href='#'">
        <img src="IKIGAI.jpg" alt="Book 3">
        <div class="details">
          <h3>Ikigai</h3>
          <p>By Francesc Miralles</p>
        </div>
      </div>

    <!-- Add more books as needed -->

  </div>

  <!-- Footer -->
  <div class="footer">
    &copy; 2025 Online Book Store | Powered by 📘 and 💻
  </div>

</body>
</html>