<?php

include("../configration/connection.php");
include("../layout/layout.html");

$authors = [];
$sql = "SELECT * FROM author";
$result = mysqli_query($conn, $sql);

if($result && mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        $authors[] = $row;
    }
}

?>

<div class="container" my-4>

    <div class="text-center">

        <h1 style="text-align:center; margin-bottom:20px;">Author's Details</h1>    
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Date of Birth</th>
                <th>Email</th>
                <th>Genre</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php
                foreach($authors as $athr):
            ?>

            <tr>
                <th scope="row"><?php echo $athr['author_name']; ?></th>
                <!-- <th><?php echo $athr['author_name']; ?></th> -->
                <th><?php echo $athr['author_dob']; ?></th>
                <th><?php echo $athr['author_email']; ?></th>
                <th><?php echo $athr['author_genre']; ?></th>
                <td>
                    <a href="showAuthor.php?id=<?php echo $athr['author_id'];?>" class = "btn btn-sm btn-outline-primary">Show</a>
                    <a href="editAuthor.php?id=<?php echo $athr['author_id'];?>" class = "btn btn-sm btn-outline-primary">Edit</a>
                    <a href="deleteAuthor.php?id=<?php echo $athr['author_id'];?>" class = "btn btn-sm btn-outline-primary">Delete</a>
                </td>

            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br><br>
    <div class="text-cenetr">
        <a href="addAuthor.php" class="btn btn-sm btn-outline-success">Add New Author</a>
    </div>

</div>