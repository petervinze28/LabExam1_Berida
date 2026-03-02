<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM students");
?>  
<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="d-flex">
            <h2>Student Records</h2>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
        
        <a href="create.php" class="btn btn-primary" style="margin-bottom: 20px;">+ Add Student</a>
        
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="card">
            <h3><?php echo $row['name'];?></h3>
            <p><strong>ID:</strong> <?php echo $row['student_id'];?></p>
            <p><strong>Email:</strong> <?php echo $row['email'];?></p>
            <p><strong>Course:</strong> <?php echo $row['course'];?></p>
            <div class="text-end mt-3">
                <a href="edit.php?id=<?php echo $row['id'];?>" class="btn btn-secondary">Edit</a>
                <a href="delete.php?id=<?php echo $row['id'];?>" class="btn btn-danger" onclick="return confirm('Delete this record?')">Delete</a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</body>
</html>