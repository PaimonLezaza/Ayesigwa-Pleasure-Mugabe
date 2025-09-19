<DOCTYPE HTML>
<html lang="en">
  <head>
  
  <title>Employee_Records</title>
  </head>
  <body>
    <h1>New Employee</h1>
    <form action="add.php"  method="post">
      <label>name</label><br>
      <input type="text" name="fname" required><br>
      <label>email</label><br>
      <input type="email" name="email" required><br>
      <label>Position</label><br>
      <input type="text" name="position" required><br>
      <label>Contact</label><br>
      <input type="number" name="contact" required><br>
      <label>Join_date</label><br>
      <input type="date" name="join_date" required><br><br>
      <input type="submit" name="submit">
    </form>
  </body>
</html>