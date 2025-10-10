<?php
session_start();
include 'connect.php';


if (!isset($_SESSION['username']) || $_SESSION['usertype'] != 'doctor') {
    header("Location: login.php");
    exit();
}

// Fetch student data
$query = "SELECT id, full_name, reg_no, email, phone, department, gender,year_of_study FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students</title>
    <link rel="stylesheet" href="style/doctor_view_students.css"> 
    
</head>
<body>

    <h1>Registered Students</h1>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Reg No</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Gender</th>
            </tr>

            <?php 
            $count = 1;
            while ($row = mysqli_fetch_assoc($result)): 
            ?>
                <tr>
                    <td><?php echo $count++; ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['reg_no']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                    <td><?php echo htmlspecialchars($row['gender']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <div class="no-data">No students registered yet.</div>
    <?php endif; ?>

    <a href="doctor_dashboard.php" class="back-btn">← Back to Dashboard</a>

</body>
</html>
