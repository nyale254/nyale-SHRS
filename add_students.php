<?php
include '../connect.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reg_no = htmlspecialchars(trim($_POST["reg_no"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $phone = $_POST["phone"]; 
    $department = $_POST["department"];
    $gender = $_POST["gender"];
    $Fullname = $_POST["fullname"];
    $year_of_study = $_POST["year"];

    $sql = "INSERT INTO students (fullname, email, phone, department, gender,reg_no,year_of_study)
            VALUES (?, ?, ?, ?, ?,?,?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssssss", $Fullname, $email, $phone, $department, $gender,$year_of_study,$reg_no);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: ../manage_students.php");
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
    <h2>Add student</h2>
    <form method="POST" action=" add_students.php" autocomplete="off">
      <input type="text" name="fullname" placeholder="Fullname" required >
      <input type="text" name="reg_no" placeholder="Reg_No" required>
      <input type="text" name="department" placeholder="department" required>
      <input type="email" name="email" placeholder="abcde@gmail.com" required autocomplete="on">
      <input 
        type="tel" 
        name="phone" 
        id="phone" 
        placeholder="+254712345678" 
        pattern="^\+?[0-9]{10,15}$" 
        title="Enter a valid phone number (10–15 digits, optional +254)"
        required>

      <label>Year_of_study:</label>
      <select name="year" required>
        <option value="">--Select--</option>
        <option value="1st year">1st year</option>
        <option value="2nd year">2nd year</option>
        <option value="3rd year">3rd year</option>
        <option value="4th year">4th year</option>
        <option value="other">Other</option>

      </select>

      <label>Gender:</label>
      <select name="gender" required>
        <option value="">--Select--</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="other">Other</option>
      </select>

      <button type="submit">Add student</button>
      
    </form>
  </div>
</body>
</html>
