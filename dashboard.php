<?php
include "db.php";

$science = mysqli_num_rows(mysqli_query($conn,
    "SELECT * FROM students WHERE stream='Science'"));

$commerce = mysqli_num_rows(mysqli_query($conn,
    "SELECT * FROM students WHERE stream='Commerce'"));

$arts = mysqli_num_rows(mysqli_query($conn,
    "SELECT * FROM students WHERE stream='Arts'"));

$total = mysqli_num_rows(mysqli_query($conn,
    "SELECT * FROM students"));
?>
<div class="cards">
    <div class="card">Total Students<br><b><?php echo $total; ?></b></div>
    <div class="card">Science<br><b><?php echo $science; ?></b></div>
    <div class="card">Commerce<br><b><?php echo $commerce; ?></b></div>
    <div class="card">Arts<br><b><?php echo $arts; ?></b></div>
</div>