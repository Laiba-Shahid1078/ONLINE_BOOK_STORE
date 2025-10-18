<!DOCTYPE html>
<html>
<head>
  <title>Book Details</title>
  <style>
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
    }
    body {
      font-family: Arial, sans-serif;
      background: url("BookDetails.jpg") no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      position: relative;
    }

    nav {
      background:linear-gradient(to right , #3b5f47, white)  ;
      margin:0 ;
      padding: 15px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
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

    .book-details {
      margin: 100px 350px;
      max-width: 500px;
      background:linear-gradient(to right , #3b5f47, white)  ;
      border-radius: 12px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.2);
      padding: 20px;
    }

    .book-details h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #004d40;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    td {
      padding: 12px 10px;
      border-bottom: 1px solid #e0e0e0;
    }

    td.label {
      font-weight: bold;
      width: 40%;
      color: #004d40;
    }

    td.value {
      width: 60%;
      color: black ;
    }
  </style>
</head>
<body>

    <nav>
        <div class="logo">📚 Online Book Store</div>
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Contact Us</a></li>
        </ul>
    </nav>

  <div class="book-details">
    <h2>Book Details</h2>
    <table>
      <tr>
        <tr>
            <td class="label">Title:</td>
            <td class="value"></td>
          </tr>
        <td class="label">Author:</td>
        <td class="value"></td>
      </tr>
      <tr>
        <td class="label">Year:</td>
        <td class="value"></td>
      </tr>
      <tr>
        <td class="label">Category:</td>
        <td class="value"></td>
      </tr>
      <tr>
        <td class="label">Pages:</td>
        <td class="value"></td>
      </tr>
      <tr>
        <td class="label">Price:</td>
        <td class="value"></td>
      </tr>
    </table>
  </div>

</body>
</html>
