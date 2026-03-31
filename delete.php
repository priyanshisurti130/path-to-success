<?php

include 'db_connect.php';

$id=$_GET['id'];

$sql="DELETE FROM after10th_students WHERE id=$id";

$conn->query($sql);

header("Location:10.php");

?>