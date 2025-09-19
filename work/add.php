<?php
include('db_connection.php');

if(isset($_POST['submit'])){
    $fname = $_POST['fname'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $join_date = $_POST['join_date'];

    $sql = "INSERT INTO employees ( fname, email, position, join_date) 
            VALUES ('$fname', '$email', '$position', '$join_date')";

    if(mysqli_query($con, $sql)){
        echo "Employee added successfully!";
        echo "<br><a href='form.php'>Add Another</a><br>";
        echo "<a href='index.php'>View All</a>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
  mysqli_close($con);
}
?>