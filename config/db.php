<?php
$conn = mysqli_connect("localhost", "root", "", "crud_db", 3308); 

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>