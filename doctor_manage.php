<?php
session_start();
include 'connect.php';

// Redirect if not logged in or not a doctor
if (!isset($_SESSION['username']) || $_SESSION['usertype'] != 'doctor') {
    header("Location: login.php");
    exit();
}

// Fetch all students
$query = "SELECT * FROM users WHERE usertype = 'student'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="style/doctor_manage.css">
</head>
<body>

    <div class="sidebar">
        <h2>Doctor Panel</h2>
        <a href="doctor_dashboard.php">🏠Home</a>
        <a href="doctor_view_students.php">
            <img src="images/record.icon.svg" alt="record Icon" width="28" height="28">
            View patients list
        </a>

        <a href="doctor_manage.php">
            <img src="images/manage-dashboard.icon.svg" alt=" logutIcon" width="24" height="24">
            Manage patient record
        </a>

        <a href="log_out.php">
            <img src="images/logout.icon.svg" alt=" logutIcon" width="24" height="24">
            Logout
        </a>
    </div>

    <div class="main-content">
        <h2>Student List</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Gender</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td><?= $row['email'] ?></td>
                <td>
                    <a class="btn" href="student_add_record.php?student_id=<?= $row['id'] ?>">Add Record</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>
