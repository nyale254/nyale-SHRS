<?php
session_start(); // Start session to use $_SESSION

// Include the database connection
include 'connect.php';

$error = "";

// Handle login form submission
if (isset($_POST["Login"])) {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Prepare SQL statement to prevent SQL injection
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // If your passwords are hashed, use this:
            if (password_verify($password, $row['password'])) {
                $_SESSION['username'] = $row['username'];
                $_SESSION['usertype'] = $row['usertype'];

                if ($row['usertype'] == "student") {
                    header("Location: student_dashboard.php");
                    exit();
                } elseif ($row['usertype'] == "doctor") {
                    header("Location: doctor_dashboard.php");
                    exit();
                } elseif ($row['usertype'] == "admin") {
                     header("Location:admin/admin_dashboard.php");
                     exit();
                } else {
                    $error = "Unknown user type.";
                }
            } else {
                $error = "Wrong username or password.";
            }
        } else {
            $error = "Wrong username or password.";
        }

        mysqli_stmt_close($stmt);
    } else {
        $error = "Failed to prepare SQL statement.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - Student Health Record System</title>
  <link rel="stylesheet" href="style/log_in.css"> <!-- Make sure this path is correct -->
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>
    <?php if ($error): ?>
      <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="POST" action="log_in.php">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" value="Login" name="Login">
      
    </form>
  </div>
</body>
</html>
