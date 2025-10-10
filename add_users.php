<?php
include '../connect.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST["username"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // Encrypt password
    $usertype = $_POST["usertype"];
    $gender = $_POST["gender"];
    $Fullname = $_POST["fullname"];

    $sql = "INSERT INTO users (username, email, password, usertype, gender,Fullname)
            VALUES (?, ?, ?, ?, ?,?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssss", $username, $email, $password, $usertype, $gender,$Fullname);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: ../log_in.php");
        } else {
            echo "Execution Error: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Statement Preparation Failed: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html>
<head>
  <title>Register - Student Health Record System</title>
  <link rel="stylesheet" href="../style/regester.css">
</head>
<body>
  <div class="form-box">
    <h2>Register</h2>
    <form method="POST" action=" add_users.php" autocomplete="off">
      <input type="text" name="fullname" placeholder="Fullname" required >
      <input type="text" name="username" placeholder="Username" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      
      <label>User Type:</label>
      <select name="usertype" required>
        <option value="">--Select--</option>
        <option value="student">Student</option>
        <option value="admin">Admin</option>
        <option value="doctor">Doctor</option>
      </select>

      <label>Gender:</label>
      <select name="gender" required>
        <option value="">--Select--</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="other">Other</option>
      </select>

      <button type="submit">Register</button>
      
    </form>
  </div>
</body>
</html>
