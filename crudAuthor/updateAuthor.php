<?php

include("../configration/connection.php");


// check if form is submitted
if($_SERVER['REQUEST_METHOD'] == "POST"){
    // get data from form
    $id = intval($_POST['author_id']);  // hidden id
    $authorName = mysqli_real_escape_string($conn, $_POST['aName']);
    $authorDOB   = mysqli_real_escape_string($conn, $_POST['aDOB']);
    $authorEmail = mysqli_real_escape_string($conn, $_POST['aEmail']);
    $authorGenre = mysqli_real_escape_string($conn, $_POST['aGenre']);

    // update query
    $sql = "UPDATE author 
        SET author_name='$authorName', 
            author_dob='$authorDOB', 
            author_email='$authorEmail', 
            author_genre='$authorGenre'
        WHERE author_id=$id";

    $result = mysqli_query($conn, $sql);

    if($result){
        // success → go back to allDepts
        header("Location: allAuthor.php");
        exit;
    }
    else{
        echo "Failed to update: " . mysqli_error($conn);
    }
}
else{
    echo "Invalid Request";
}

?>
