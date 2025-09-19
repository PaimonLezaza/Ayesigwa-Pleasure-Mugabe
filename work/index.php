<!DOCTYPE html>
<html lang="en">
<head>
   <title>Index</title>
</head>
<body>
   <h1>Employees</h1>
   <?php 
   include('db_connection.php');
   $sql = "SELECT * FROM employees";
   $result = $con->query($sql);
   if (!$result) {
      die("Query failed: " . $con->error);
   }
   if ($result->num_rows > 0) {
   while($row = $result->fetch_assoc()) {
      echo $row["id"]. "   " .$row['fname']."  ".$row['email']."  ".$row['position']."  ".$row['contact']."  ".$row['join_date']."  "."<a href='update.php?id=".$row['id']."'>Make Chief</a>   |  <a href='delete.php?id=".$row['id']."'>Delete</a>". "<br>";
   }
   echo "<br><a href='form.php'>Add an Employee</a><br>";
} else {
   echo "<p>No employees found. <a href='form.php'>Add one now</a>.</p>";
} 
?>

</body>
</html>
