<?php

include("../configration/connection.php");

// check if id is passed in URL
if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    // delete query

    $sql = "DELETE FROM author WHERE author_id = $id";
    $result = mysqli_query($conn, $sql);

    // checl if deleted succesfully
    if($result){
        // go back to list
        header("Location: allAuthor.php");
        exit();
    }
    else{
        echo "Failed to delete: " . mysqli_error($conn);
    }
}    

else{
    echo "Inavlid Request: ID missing";
}

?>

