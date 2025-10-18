<?php

include("../configration/connection.php");
include("../layout/layout.html");

if(isset($_GET['id'])){
    $id = intval($_GET['id']); 
    $sql = "SELECT * FROM author WHERE author_id = $id";
    $result = mysqli_query($conn, $sql);

    if($result && mysqli_num_rows($result) > 0){
        $athr = mysqli_fetch_assoc($result);
    }
    else{
        echo "<h3 class = 'text-center mt-5'>No Author Found for ID: $id</h3>";
        exit;
    }
}
else{
    echo "<h3 class = 'text-center mt-5'>Invalid Request: No ID provided</h3>";
    exit;
}

?>

<div class="container my-5">
    <div class="text-center">
        <h1>Author Details</h1>
        <br>
    </div>

    <table class="table table-bordered w-50 mx-auto">
        <tr>
            <th>ID</th>
            <td><?php echo $athr['author_id']; ?></td>
        </tr>
        <tr>
            <th>Author Name</th>
            <td><?php echo $athr['author_name']; ?></td>
        </tr>
        <tr>
            <th>Author Email</th>
            <td><?php echo $athr['author_email']; ?></td>
        </tr>
        <tr>
            <th>Author Genre</th>
            <td><?php echo $athr['author_genre']; ?></td>
        </tr>
    </table>

    <div class="text-center mt-3">
        <a href="allAuthor.php" class="btn btn-sm btn-outline-secondary">Back to List</a>
    </div>
</div>