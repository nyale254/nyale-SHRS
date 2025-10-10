<?php
session_start();
include 'connect.php';

// Redirect if not logged in (example for doctor login)
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_fullname = $_POST['student_fullname'];
    $appointment_date = $_POST['appointment_date'];
    $reason           = $_POST['reason'];
    $created_by       = $_SESSION['username'];

    $sql = "INSERT INTO appointments (student_fullname, appointment_date, reason, created_by)
            VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $student_fullname, $appointment_date, $reason, $created_by);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Appointment added successfully!";
    } else {
        $message = "Error adding appointment: " . mysqli_error($conn);
    }
}

// Fetch existing appointments
$app_sql = "SELECT * FROM appointments ORDER BY appointment_date DESC";
$app_res = mysqli_query($conn, $app_sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Appointments</title>
  <link rel="stylesheet" href="style/appointement.css"> <!-- external CSS -->
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header">Add Appointment</div>
        <div class="card-body">
            <?php if (!empty($message)): ?>
                <div class="alert"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="student_fullname">Student Fullname</label>
                    <input type="text" id="student_fullname" name="student_fullname" required>
                </div>

                <div class="form-group">
                    <label for="appointment_date">Appointment Date</label>
                    <input type="date" id="appointment_date" name="appointment_date" required>
                </div>

                <div class="form-group">
                    <label for="appointment_time">Appointment Time</label>
                    <input type="time" id="appointment_time" name="appointment_time" required>
                </div>

                <div class="form-group">
                    <label for="reason">Reason</label>
                    <textarea id="reason" name="reason" rows="2"></textarea>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-primary">Add Appointment</button>
                    <a href="doctor_dashboard.php" class="btn-secondary">Back</a>
                </div>

            </form>
        </div>
    </div>

    <div class="card mt">
        <div class="card-header">Appointments List</div>
        <div class="card-body">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($app_res)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['student_fullname']); ?></td>
                            <td><?php echo $row['appointment_date']; ?></td>
                            <td><?php echo $row['appointment_time']; ?></td>
                            <td><?php echo htmlspecialchars($row['reason']); ?></td>
                            <td><?php echo $row['status']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
