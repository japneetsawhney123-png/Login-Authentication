<?php
$host = "localhost";
$user = "root";  // change if your username is different
$pass = "";      // enter your MySQL password if any
$dbname = "jap";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
