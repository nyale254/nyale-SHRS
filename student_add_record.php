<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'connect.php';

// Redirect if not logged in or not a doctor
if (!isset($_SESSION['username']) || $_SESSION['usertype'] != 'doctor') {
    header("Location: login.php");
    exit();
}

// Pre-fill student username if student_id is passed in the URL
$prefilled_fullname = "";

if (isset($_GET['student_id'])) {
    $id = (int)$_GET['student_id'];
    $u_stmt = mysqli_prepare($conn, "SELECT fullname FROM users WHERE id = ?");
    mysqli_stmt_bind_param($u_stmt, "i", $id);
    mysqli_stmt_execute($u_stmt);
    $u_res = mysqli_stmt_get_result($u_stmt);
    if ($row = mysqli_fetch_assoc($u_res)) {
        $prefilled_fullname = $row['fullname'];
    }
}

// Handle form submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_fullname = $_POST['student_fullname'];
    $visit_date       = $_POST['visit_date'];
    $symptoms         = $_POST['symptoms'];
    $diagnosis        = $_POST['diagnosis'];
    $treatment        = $_POST['treatment'];
    $check_up_date    = $_POST['check_up_date'];
    $served_by        = $_POST['served_by'];

    $sql = "INSERT INTO health_records 
            (full_name, visit_date, symptoms, diagnosis, treatment, check_up_date, served_by) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $student_fullname,
        $visit_date,
        $symptoms,
        $diagnosis,
        $treatment,
        $check_up_date,
        $served_by
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Record added successfully!";
    } else {
        $message = "Error adding record: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Health Record</title>
    <link rel="stylesheet" href="style/student_add_record.css">
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-header">Add Health Record</div>
        <div class="card-body">
            <?php if (!empty($message)): ?>
                <div class="alert"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="student_fullname">Student fullname</label>
                    <input type="text"
                           id="student_fullnme"
                           name="student_fullname"
                           value="<?php echo htmlspecialchars($prefilled_fullname); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="visit_date">Visit Date</label>
                    <input type="date" id="visit_date" name="visit_date" required>
                </div>

                <div class="form-group">
                    <label for="symptoms">Symptoms / Condition</label>
                    <textarea id="symptoms" name="symptoms" rows="2"></textarea>
                </div>

                <div class="form-group">
                    <label for="diagnosis">Diagnosis</label>
                    <textarea id="diagnosis" name="diagnosis" rows="2"></textarea>
                </div>

                <div class="form-group">
                    <label for="treatment">Prescription / Treatment</label>
                    <textarea id="treatment" name="treatment" rows="2"></textarea>
                </div>

                <div class="form-group">
                    <label for="check_up_date">Next Check-Up Date</label>
                    <input type="date" id="check_up_date" name="check_up_date">
                </div>

                <div class="form-group">
                    <label for="served_by">Served_by</label>
                    <input type="text" id="served_by" name="served_by">
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-primary">Add Record</button>
                    <a href="doctor_dashboard.php" class="btn-secondary">Back</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
