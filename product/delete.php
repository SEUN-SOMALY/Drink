<?php
include "../config/db.php";

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM crud WHERE id=$id");

header("Location: index.php");
?>