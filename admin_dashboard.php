<?php
session_start();
include '../connect.php'; 

// Restrict access to only logged-in admins
if (!isset($_SESSION['username']) || $_SESSION['usertype'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SHRS</title>
    <link rel="stylesheet" href="../style/admin_dashboard.css"> 
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="manage_doctors.php">👨‍⚕️ Manage Doctors</a>
        <a href="manage_students.php">🎓 Manage Students</a>
        <a href="manage_users.php">👥Manage User</a>
        <a href="reports.php">📊 Reports</a>
        <a href="../log_out.php">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <header>
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
            <form action="../logout.php" method="POST">
                <button class="logout" type="submit">Logout</button>
            </form>
        </header>

        <section class="dashboard">
            <!-- Example summary cards -->
            <div class="card">
                <h3>Total Students</h3>
                <p>
                    <?php
                    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
                    $row = mysqli_fetch_assoc($result);
                    echo $row['total'];
                    ?>
                </p>
            </div>

            <div class="card">
                <h3>Total Doctors</h3>
                <p>
                    <?php
                    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE usertype = 'doctor'");
                    $row = mysqli_fetch_assoc($result);
                    echo $row['total'];
                    ?>
                </p>
            </div>


            <div class="card">
                <h3>Total Appointments</h3>
                <p>
                    <?php
                    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments");
                    $row = mysqli_fetch_assoc($result);
                    echo $row['total'];
                    ?>
                </p>
            </div>

            <div class="card">
                <h3>Pending Requests</h3>
                <p>
                    <?php
                    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE status='pending'");
                    $row = mysqli_fetch_assoc($result);
                    echo $row['total'];
                    ?>
                </p>
            </div>
        </section>
    </div>

</body>
</html>
