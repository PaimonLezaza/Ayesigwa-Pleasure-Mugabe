<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "company_records";

$con = new mysqli($servername, $username, $password, $dbname);
if ($con->connect_error) {
   die("Connection failed: " . $con->connect_error);
}
?>
