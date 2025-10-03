<?php
session_start();
include 'connect.php';

// Redirect if not logged in or not a student
if (!isset($_SESSION['username']) || $_SESSION['usertype'] != 'student') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Fetch user info
$query = "SELECT * FROM users WHERE username = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Fetch health records
$records = [];
$record_query = "SELECT * FROM health_records WHERE username = ? ORDER BY visit_date DESC";
$record_stmt = mysqli_prepare($conn, $record_query);
mysqli_stmt_bind_param($record_stmt, "s", $username);
mysqli_stmt_execute($record_stmt);
$record_result = mysqli_stmt_get_result($record_stmt);
while ($row = mysqli_fetch_assoc($record_result)) {
    $records[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style/student_dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" 
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head>
<body>
<div class="container">
    <div class="sidebar">
        <h2><i class="bi bi-layout-text-sidebar"></i>Dashboard</h2>
        
        <ul>
            <li><a href="student_dashboard.php">🏠 Home</a></li>
            <li><a href="student_view_record.php">📄 View Record</a></li>
            <li><a href="student_profile_update.php">📝 Update Profile</a></li>
            <li><a href="log_out.php">🚪 Logout</a></li>
        </ul>
    </div>

    <div class="main">
        <h1>Student Health Records</h1>
        <div class="profile">
                <i class="bi bi-person"></i> 
            
            <div class="section">
                <p><strong>Username:</strong><?php echo htmlspecialchars($user['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?></p>
            </div>
        </div>

        <?php if (count($records) > 0): ?>
            <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; background-color: #fff; border-collapse: collapse;">
                <tr style="background-color: #2c3e50; color: #fff;">
                    <th>Visit Date</th>
                    <th>Condition</th>
                    <th>Diagnosis</th>
                    <th>Prescription</th>
                    <th>Check_up date</th>
                    <th>Doctor</th>
                </tr>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($record['visit_date']); ?></td>
                        <td><?php echo htmlspecialchars($record['symptoms']); ?></td>
                        <td><?php echo htmlspecialchars($record['diagnosis']); ?></td>
                        <td><?php echo htmlspecialchars($record['treatment']); ?></td>
                        <td><?php echo htmlspecialchars($record['check_up_date']); ?></td>
                        <td><?php echo htmlspecialchars($record['served_by']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No health records found.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
