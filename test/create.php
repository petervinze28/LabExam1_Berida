<?php
include "db.php";
if(isset($_POST['submit'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);

    $sql = "INSERT INTO students (student_id, name, email, course) VALUES ('$id', '$name', '$email', '$course')";
    if (mysqli_query($conn, $sql)) { header("Location: index.php"); exit(); }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card" style="width: 500px;">
        <h2>Add Student</h2>
        <form method="POST">
            <input type="text" name="id" placeholder="Student ID" class="form-control" required>
            <input type="text" name="name" placeholder="Full Name" class="form-control" required>
            <input type="email" name="email" placeholder="Email" class="form-control" required>
            <input type="text" name="course" placeholder="Course" class="form-control" required>
            <div class="d-flex mt-3">
                <button type="submit" name="submit" class="btn btn-primary">Save</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</body>
</html>