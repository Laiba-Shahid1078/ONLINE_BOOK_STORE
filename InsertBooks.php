<?php

include('conn.php') ;

if($_SERVER['REQUEST_METHOD']=='POST'){

    $title = $_POST['Title'] ;
    $ath_name = $_POST['Author_name'] ;
    $categ= $_POST['Category_name'] ;
    $price = $_POST['Price'] ;
    $qty = $_POST['Quantity'] ;
    $desc = $_POST['Description'] ;
    

    $sql = "INSERT INTO BOOK(title,author_id,category_id,price,stock_quantity,description) 
    VALUES('$title' , '$ath_name' , '$categ','$price' , '$qty', '$desc' )" ;

    $res = mysqli_query($conn , $sql) ;

    if($res){
        header("Location:AllBooks.php") ;
    }
    else{
        echo "Error !!! ".mysqli_error($conn) ;
    }
}

?>