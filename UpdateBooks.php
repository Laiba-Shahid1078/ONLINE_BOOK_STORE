<?php

include('layout.php') ;
include('conn.php') ;

if($_SERVER['REQUEST_METHOD']=="POST"){

    $b_id = $_POST['book_id'] ;
    $b_name = $_POST['book_name'] ;
    $a_name = $_POST['Author_name'] ;
    $categ = $_POST['Category_name'] ;
    $price = $_POST['price'] ;
    $qty = $_POST['quantity'] ;
    $descr = $_POST['descr'] ;

    $b_id = mysqli_real_escape_string($conn , $b_id) ;
    $b_name = mysqli_real_escape_string($conn , $b_name) ;
    $a_name = mysqli_real_escape_string($conn , $a_name) ;
    $categ = mysqli_real_escape_string($conn , $categ) ;
    $price = mysqli_real_escape_string($conn , $price) ;
    $qty = mysqli_real_escape_string($conn , $qty) ;
    $descr = mysqli_real_escape_string($conn , $descr) ;

    $sql = "UPDATE BOOK SET title='$b_name' , author_id = '$a_name' , category_id = '$categ' , price = '$price' , stock_quantity = '$qty' , description = '$descr' WHERE book_id='$b_id'" ;
    $res = mysqli_query($conn , $sql) ;

    if($res){
        echo "Data Updated successfully" ;
        header("Location:AllBooks.php") ;
        exit() ;
    }
    else{
        echo "Query did not run successfully ".mysqli_error($conn) ;
    }

}

if(isset($_GET['id'])){

    $book_id=$_GET['id'] ;
    $book_id=mysqli_real_escape_string($conn , $book_id) ;

    //Will get book data
    $sql = "SELECT * FROM BOOK WHERE book_id='$book_id' " ; //Will fetch a whole row 
    $res = mysqli_query($conn , $sql) ;

    //Will get author_id & name from author table
    $a_sql = "SELECT author_id , author_name from author" ; //Will fetch all author_names & a_id from author table
    $res1 = mysqli_query($conn , $a_sql) ;

    //Will get category_id & name from category table
    $c_sql = "SELECT category_id , category_name from category" ;
    $res2 = mysqli_query($conn , $c_sql) ;

    //For Books
    if($res->num_rows > 0){
        $row = mysqli_fetch_assoc($res) ;
    }
    else{
        echo "Query did not run successfully ".mysqli_error($conn) ;
    }

}
else{
    echo "Don't get id " ;
}


?>
<style>
form {
    max-width: 600px;
    margin: 40px auto;
    background-color:#2f4f3e ;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border: 2px solid #dee2e6;
}
form label {
    font-weight: bold;
    color: white;
}
form input[type="text"],
form input[type="number"],
form select {
    border-radius: 10px;
    border: 1px solid #ced4da;
    padding: 10px;
    font-size: 15px;
    transition: 0.3s;
}
form input:focus,
form select:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
    outline: none;
}
.btn-primary {
    background-color: white;
    border: none;
    padding: 10px 25px;
    font-weight: bold;
    border-radius: 10px;
    color: #2f4f3e ;
    transition: 0.3s;
    margin-left:200px;
}
.btn-primary:hover {
    background-color: #2f4f3e ;
}
</style>
<form action="UpdateBooks.php" method="POST">
    <h2 style="color:white ; text-align : center ; weight : bold ;">Update a Book</h2>
    <div class="mb-3">
        <input type="hidden" class="form-control" name="book_id" value="<?php echo $row['book_id']?>">
  </div>
  <div class="mb-3">
    <label  class="form-label">Book Name :</label>
    <input type="text" class="form-control" name="book_name" value="<?php echo $row['title']?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Author Name :</label>
    <select class="form-select form-select-sm" name = "Author_name">
        <?php while($row1 = mysqli_fetch_assoc($res1)) :?>
        <option value="<?php echo $row1['author_id'] ?>"> 
            <?php if($row['author_id']==$row1['author_id']) ?>
            <?php echo $row1['author_name'] ?>
        </option>
        <?php  endwhile ; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Category :</label>
    <select class="form-select form-select-sm" name = "Category_name">
        <?php while($row2 = mysqli_fetch_assoc($res2)) :?>
        <option value="<?php echo $row2['category_id'] ?>"> 
            <?php if($row['category_id']==$row2['category_id']) ?>
            <?php echo htmlspecialchars($row2['category_name'] )?>
        </option>
        <?php  endwhile ; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Price :</label>
    <input type="number" class="form-control" name="price" value="<?php echo $row['price']?>" >
  </div>
  <div class="mb-3">
    <label class="form-label">Stock Quantity :</label>
    <input type="number" class="form-control" name="quantity" value="<?php echo $row['stock_quantity']?>" >
  </div>
  <div class="mb-3">
    <label class="form-label">Description :</label>
    <input type="text" class="form-control" name="descr" value="<?php echo $row['description']?>" >
  </div>

  <button type="submit" class="btn btn-primary">Update</button>
</form>