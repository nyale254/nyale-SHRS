<?php
session_start();
include 'connect.php';

// Enable detailed error reporting (optional for debugging)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Redirect if not logged in or not a doctor
if (!isset($_SESSION['username']) || $_SESSION['usertype'] != 'doctor') {
    header("Location: login.php");
    exit();
}

// Today's date
$today = date('Y-m-d');

// Count appointments today
$result1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE appointment_date = '$today'");
if (!$result1) {
    die("Appointments query failed: " . mysqli_error($conn));
}
$appointmentsToday = mysqli_fetch_assoc($result1)['total'];

// Count prescriptions today (using date_prescribed column)
$result2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM prescriptions WHERE date_prescribed = '$today'");
if (!$result2) {
    die("Prescriptions query failed: " . mysqli_error($conn));
}
$prescriptionsToday = mysqli_fetch_assoc($result2)['total'];

// Count distinct students seen this week
$result3 = mysqli_query($conn, "
    SELECT COUNT(DISTINCT student_id) AS total 
    FROM visits 
   WHERE WEEK(visit_date) = WEEK(CURDATE()) AND YEAR(visit_date) = YEAR(CURDATE())

");
if (!$result3) {
    die("Visits query failed: " . mysqli_error($conn));
}
$studentsThisWeek = mysqli_fetch_assoc($result3)['total'];

// Fetch today’s appointments
$appointments = mysqli_query($conn, "
    SELECT student_fullname, appointment_date, reason, status,appointment_time
    FROM appointments
    WHERE appointment_date = '$today'
    ORDER BY appointment_time DESC
    ");
if (!$appointments) {
    die("Appointments list query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="style/doctor_dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"> 
</head>
<body>

<div class="sidebar">
    <h2>Doctor Panel</h2>
    <a href="doctor_dashboard.php">🏠Home</a>
    <a href="appointement.php">
        <img src="images/appointment.icon.svg" alt="Home Icon" width="24" height="24">
         Appointments
    </a>

    <a href="doctor_manage.php">
        <img src="images/manage-dashboard.icon.svg" alt=" logutIcon" width="24" height="24">
        Manage_students record
    </a>
    <a href="#">💊Prescriptions</a>
    <a href="log_out.php"><img src="images/logout.icon.svg" alt=" logutIcon" width="24" height="24">Logout</a>
</div>

<div class="main">
    <h1>Welcome, Dr. <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
    <p>Today is <?php echo date('l, F j, Y'); ?></p>

    <div class="card">📅 Appointments Today: <strong><?php echo $appointmentsToday; ?></strong></div>
    <div class="card">👨‍🎓 Students This Week: <strong><?php echo $studentsThisWeek; ?></strong></div>
    <div class="card">💊 Prescriptions Today: <strong><?php echo $prescriptionsToday; ?></strong></div>

    <h2>Today's Appointments</h2>
    <table>
        <tr>
            <th>Time</th>
            <th>Student</th>
            <th>Reason</th>
            <th>Status</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($appointments)) { ?>
        <tr>
            <td><?php echo date("h:i A", strtotime($row['appointment_time'])); ?></td>
            <td><?php echo htmlspecialchars($row['student_fullname']); ?></td>
            <td><?php echo htmlspecialchars($row['reason']); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
