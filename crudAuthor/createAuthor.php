<!-- Add new data -->
<!-- Create/Insert -->

<?php

include("../configration/connection.php");

if($_SERVER['REQUEST_METHOD']=="POST"){
    $authorName = mysqli_real_escape_string($conn, $_POST['aName']);
    $authorDOB   = mysqli_real_escape_string($conn, $_POST['aDOB']);
    $authorEmail = mysqli_real_escape_string($conn, $_POST['aEmail']);
    $authorGenre = mysqli_real_escape_string($conn, $_POST['aGenre']);

    $sql = "INSERT INTO author(author_name,author_dob,author_email,author_genre) VALUES ('$authorName', '$authorDOB', '$authorEmail', '$authorGenre')";
    $result = mysqli_query($conn, $sql);

    if($result){
        header("Location: allAuthor.php");
        exit();
    }
    else{
        echo "Failed to Insert: " . mysqli_error($conn);
    }
}

?>