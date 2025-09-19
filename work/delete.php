<?php
include('db_connection.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM employees WHERE id= $id";
    if ($con->query($sql) === TRUE) {
      echo "Record deleted successfully <br>";
      echo "<br><a href='form.php'>Add New</a><br>";
      echo "<a href='index.php'>View All</a>";
    } else {
      echo "Error: " . $con->error;
    }
  }
?>