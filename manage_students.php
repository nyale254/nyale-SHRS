<?php
session_start();
include '../connect.php';

// Restrict access to admin only
if (!isset($_SESSION['username']) || $_SESSION['usertype'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle new student submission
/*if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $gender = $_POST['gender'];

    $insert = "INSERT INTO students (full_name, email, phone, department, gender)
               VALUES ('$full_name', '$email', '$phone', '$department', '$gender')";
    mysqli_query($conn, $insert);
    header("Location: manage_students.php?added=1");
    exit();
}*/

// Fetch all students
$query = "SELECT id, fullname, email, phone, department, gender FROM students ";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students | SHRS</title>
    <link rel="stylesheet" href="../style/manage_students.css">
</head>
<body>

<header>
    <h1>Manage Students</h1>
    <a href="admin_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</header>

<div class="table-container">

    <h3>📋 Registered Students</h3>
    <a href="add_students.php" class="btn btn-primary">Add students</a>
    
       
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Fullname</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Gender</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                $count = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$count}</td>
                        <td>{$row['fullname']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['department']}</td>
                        <td>{$row['gender']}</td>
                        <td>
                            <a href='edit_student.php?id={$row['id']}' class='action-btn edit-btn'>Edit</a>
                            <a href='delete_student.php?id={$row['id']}' class='action-btn delete-btn' onclick='return confirm(\"Are you sure you want to delete this student?\");'>Delete</a>
                        </td>
                    </tr>";
                    $count++;
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>No students found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
    
</div>

</body>
</html>
