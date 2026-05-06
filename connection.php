<?php
$hostname = "localhost";
$username = "root";
$dbpassword = "";
$dbname = "php";
$conn = mysqli_connect("$hostname","$username","$dbpassword","$dbname");
if (!$conn){
 echo "connection failed";
}
?>