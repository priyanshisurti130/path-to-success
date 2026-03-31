<?php
include "db.php";

$msg = "";

if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $stream = $_POST['stream'];

    $query = "INSERT INTO students (name, stream)
              VALUES ('$name', '$stream')";

    if (mysqli_query($conn, $query)) {
        $msg = "Student added successfully!";
    } else {
        $msg = "Error adding student!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<h2>Add Student</h2>

<form method="post">
    <input type="text" name="name" placeholder="Student Name" required><br><br>

    <select name="stream" required>
        <option value="">Select Stream</option>
        <option>Science</option>
        <option>Commerce</option>
        <option>Arts</option>
    </select><br><br>

    <button type="submit" name="add">Add Student</button>
</form>

<p><?php echo $msg; ?></p>

</body>
</html>