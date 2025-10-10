<?php
include '../connect.php';

$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $Fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $Fullname = $_POST['username'];
    $password = $_POST['password'];

    $update = "UPDATE users SET Fullname='$Fullname', email='$email', username='$username', password='$password' WHERE id=$id";
    mysqli_query($conn, $update);
    header("Location: manage_users.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style/manage_users.css">
</head>
<body class="bg-light">

<div class="container my-5">
    <h2>Update User</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="fullname" value="<?= $row['Fullname'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" value="<?= $row['email'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mobile</label>
            <input type="text" name="username" value="<?= $row['username'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="text" name="password" value="<?= $row['password'] ?>" class="form-control" required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="manage_users.php" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>
