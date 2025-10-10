<?php
include '../connect.php';

// Fetch users
$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style/manage_users.css">
</head>
<body class="bg-light">

<div class="container my-5">
    <h2 class="text-center mb-4">User Management</h2>

    <div class="text-end mb-3">
        <a href="admin_dashboard.php" class="back-btn ">⬅ Back to Dashboard</a>
        <a href="add_users.php" class="btn btn-primary">Add user</a> 
    </div>

    <table class="table table-bordered text-center bg-white">
        <thead class="table-dark">
            <tr>
                <th>Sl no</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Password</th>
                <th>Operations</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                $sl = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "
                    <tr>
                        <td>{$sl}</td>
                        <td>{$row['Fullname']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['password']}</td>
                        <td>
                            <a href='update_users.php?id={$row['id']}' class='btn btn-sm btn-primary'>Update</a>
                            <a href='delete_users.php?id={$row['id']}' class='btn btn-sm btn-danger'>Delete</a>
                        </td>
                    </tr>";
                    $sl++;
                }
            } else {
                echo "<tr><td colspan='6'>No users found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
