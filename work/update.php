<?php
include('db_connection.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "UPDATE employees SET position='chief' WHERE id=$id";
    
    if(mysqli_query($con, $sql)) {
        echo "Record updated successfully";
    } else {
        echo "Error: ". mysqli_error($con);
    }
}
echo "<a href='index.php'>View All</a>";

mysqli_close($con);
?>