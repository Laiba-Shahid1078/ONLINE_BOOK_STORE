<?php
include('layout.php');
include('conn.php');

$sql = "SELECT b.book_id, b.title, a.author_name, c.category_name, b.price, b.stock_quantity, b.description 
        FROM book b 
        INNER JOIN author a ON b.author_id = a.author_id 
        INNER JOIN category c ON b.category_id = c.category_id";
$res = mysqli_query($conn, $sql);
$books = [];

if ($res->num_rows > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $books[] = $row;
    }
} else {
    echo "Error !!!" . mysqli_error($conn);
}
?>
<!-- <style>
a button {
    display: block;
    margin: 30px auto;
    padding: 10px 25px;
    font-size: 18px;
    background-color:white;
    border: none;
    border-radius: 8px;
    color:#3b5f47;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  a button:hover {
    background-color: white;
  }
</style> -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Books</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css"> <!-- Link to your custom CSS -->
</head>
<body>

<div class="container my-5 table-container">
  <h2 class="text-center mb-4 text-white">📚 Book Inventory</h2>
  <table class="table table-success table-hover table-bordered text-center" style="border-radius:25px ; overflow:hidden ;">
    <thead class="table-light">
      <tr>
        <th>Title</th>
        <th>Author Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock Quantity</th>
        <th>Description</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($books as $book): ?>
      <tr>
        <td><?php echo $book['title']; ?></td>
        <td><?php echo $book['author_name']; ?></td>
        <td><?php echo $book['category_name']; ?></td>
        <td><?php echo $book['price']; ?></td>
        <td><?php echo $book['stock_quantity']; ?></td>
        <td><?php echo $book['description']; ?></td>
        <td>
          <a href="ShowBook.php?id=<?php echo $book['book_id']; ?>" class="btn btn-info btn-sm" >Show</a>
          <a href="UpdateBooks.php?id=<?php echo $book['book_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="DeleteBooks.php?id=<?php echo $book['book_id']; ?>" class="btn btn-danger btn-sm">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="text-center mt-4">
    <a href="AddBooks.php" class="btn btn-success"> Add a Book</a><br>
    <a href="dashboardOfAdmin.php" class="btn btn-dark" style="margin-top:8px;" >Back to Dashboard</a>
  </div>
</div>

</body>
</html>
