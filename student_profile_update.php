<?php
session_start();
include 'connect.php';

// Redirect if not logged in or not a student
if (!isset($_SESSION['username']) || $_SESSION['usertype'] != 'student') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Update profile logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = htmlspecialchars(trim($_POST['email']));
    $gender = $_POST['gender'];
    $new_password = $_POST['new_password'];

    if (!empty($new_password)) {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET email = ?, gender = ?, password = ? WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssss", $email, $gender, $hashed_password, $username);
    } else {
        $sql = "UPDATE users SET email = ?, gender = ? WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $email, $gender, $username);
    }

    if (mysqli_stmt_execute($stmt)) {
        header("location:student_dashboard.php");
    } else {
        $error = "Update failed: " . mysqli_stmt_error($stmt);
    }
}

// Fetch current user info
$query = "SELECT * FROM users WHERE username = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Profile</title>
    <link rel="stylesheet" href="style/student_profile_update.css">
</head>
<body>
<div class="container">
    <h2>Update Profile</h2>

    <?php if (!empty($success)): ?>
        <p class="success"><?= $success ?></p>
    <?php elseif (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" action="">
         <div class="form-group">
            <label>Profile Picture</label>
            <input type="file" name="profile_pic" accept="image/*">
        </div>

        <div class="form-group">
            <label>Username (read-only)</label>
            <input type="text" value="<?= htmlspecialchars($user['username']) ?>" readonly>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div class="form-group">
            <label>Gender</label>
            <select name="gender" required>
                <option value="Male" <?= ($user['gender'] == "Male") ? "selected" : "" ?>>Male</option>
                <option value="Female" <?= ($user['gender'] == "Female") ? "selected" : "" ?>>Female</option>
            </select>
        </div>

        <div class="form-group">
            <label>New Password <small>(Leave blank to keep current password)</small></label>
            <input type="password" name="new_password" placeholder="Enter new password (optional)">
        </div>

        <button type="submit">Update Profile</button>
    </form>
</div>
</body>
</html>
