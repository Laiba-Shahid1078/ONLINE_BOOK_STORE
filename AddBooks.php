<?php

include('layout.php') ;
include('conn.php') ;

$sql1 = "SELECT author_id , author_name FROM author" ;
$res1 = mysqli_query($conn , $sql1) ;

$sql2 = "SELECT category_id , category_name FROM category" ;
$res2 = mysqli_query($conn , $sql2) ;
?>

<style>
  .form-wrapper {
    max-width: 600px;
    margin: 40px auto;
    background-color:#2f4f3e ;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    color: white ;
  }

  .form-wrapper h2 {
    text-align: center;
    margin-bottom: 25px;
    color: white ;
  }

  .form-label {
    font-weight: 600;
  }

  .btn-primary {
    width: 20%;
    color:#2f4f3e ;
    border: none;
    background-color:white ;
    margin-left:190px;
  }

  .btn-primary:hover {
     background-color:#2f4f3e ;
  }
</style>

<div class="form-wrapper">
  <h2>Add a New Book</h2>
  <form action="InsertBooks.php" method="POST">
    <div class="mb-3">
      <label class="form-label">Title :</label>
      <input type="text" class="form-control" name="Title" placeholder="Enter title of book">
    </div>

    <div class="mb-3">
      <label class="form-label">Author Name :</label>
      <select class="form-select form-select-sm" name="Author_name">
        <option selected>Choose Author Name</option>
        <?php while($row1 = mysqli_fetch_assoc($res1)) : ?>
          <option value="<?php echo $row1['author_id'] ?>">
            <?php echo $row1['author_name'] ?>
          </option>
        <?php endwhile ; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Category :</label>
      <select class="form-select form-select-sm" name="Category_name">
        <option selected>Select Category :</option>
        <?php while($row2 = mysqli_fetch_assoc($res2)) : ?>
          <option value="<?php echo $row2['category_id'] ?>">
            <?php echo $row2['category_name'] ?>
          </option>
        <?php endwhile ; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Price :</label>
      <input type="number" class="form-control" name="Price" placeholder="Enter price of book">
    </div>

    <div class="mb-3">
      <label class="form-label">Stock-Quantity :</label>
      <input type="number" class="form-control" name="Quantity" placeholder="Enter stock quantity of book">
    </div>

    <div class="mb-3">
      <label class="form-label">Description :</label>
      <textarea class="form-control" name="Description" placeholder="Enter description of book"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>
