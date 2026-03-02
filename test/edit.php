<?php
include "db.php";
$id = mysqli_real_escape_string($conn, $_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM students WHERE id='$id'");
$user = mysqli_fetch_assoc($res);

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    
    mysqli_query($conn, "UPDATE students SET name='$name', email='$email', course='$course' WHERE id='$id'");
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card" style="width: 500px;">
        <h2>Edit Student</h2>
        <form method="POST">
            <label>Student ID (Read Only)</label>
            <input type="text" class="form-control" value="<?php echo $user['student_id']; ?>" readonly>
            <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
            <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
            <input type="text" name="course" class="form-control" value="<?php echo $user['course']; ?>" required>
            <div class="d-flex mt-3">
                <button type="submit" name="submit" class="btn btn-primary">Update</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>