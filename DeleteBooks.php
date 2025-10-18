<?php

include('conn.php') ;

if(isset($_GET['id'])){

    $book_id =  $_GET['id'] ;
    $book_id = mysqli_real_escape_string($conn , $book_id) ;
    $sql = "DELETE FROM BOOK WHERE BOOK_ID = '$book_id'" ;
    $res = mysqli_query($conn , $sql) ;

    if($res){

        echo "DELETED SUCCESSFULLY" ;
        header("Location:AllBooks.php") ;
        exit() ;

    }
    else{

        echo "Not Successfully deleted . Error : ".mysqli_error($conn) ;
        header("Location:AllBooks.php") ;
        exit() ;

    }

}
else{
    echo "There's no id sent which tells specific book which you wants to delete" ;
    echo "ID SENT ERROR !!!" ;
    header("Location:AllBooks.php") ;
    exit() ;
}
?>