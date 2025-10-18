<?php

include('layout.php') ;
include('conn.php') ;

if(isset($_GET['id'])){

    $book_id = $_GET['id'] ;
    $book_id = mysqli_real_escape_string($conn , $book_id) ;

    $sql = "SELECT title , author_id , category_id , price , stock_quantity , description FROM book WHERE book_id='$book_id'" ;
    $res = mysqli_query($conn , $sql) ;

    if($res->num_rows>0){
        $row = mysqli_fetch_assoc($res) ;
    }
    else{
        echo "Query did not run successfully ".mysqli_error($conn) ;
        exit() ;
    }

}
else{
    echo "ERROR!!! ".mysqli_error($conn) ;
    exit() ;
}

?>

<style>
  body {
    background:linear-gradient(to right , #3b5f47, white)  ;
    font-family: Arial, sans-serif;
  }

  h2 {
    color: #3b5f47 ;
    text-align: center;
    margin-top: 20px;
    margin-bottom: 30px;
  }

  p {
    font-size: 18px;
    background-color: white;
    margin: 10px 0;
    padding: 8px 12px;
    color:#3b5f47 ;
    border-left: 5px solid  #3b5f47; 
    border-radius: 10px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    text-align : left;
  }

  strong {
    color:#3b5f47 ;
  }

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
</style>


<h2>Book Details</h2>
<p><strong>Title:</strong> <?php echo $row['title']; ?></p>
<p><strong>Author:</strong> <?php echo $row['author_id']; ?></p>
<p><strong>Category:</strong> <?php echo $row['category_id']; ?></p>
<p><strong>Price:</strong> <?php echo $row['price']; ?></p>
<p><strong>Stock Quantity:</strong> <?php echo $row['stock_quantity']; ?></p>
<p><strong>Description:</strong> <?php echo $row['description']; ?></p>
<a href="AllBooks.php" style="text-decoration:none"><button>Back</button></a>
