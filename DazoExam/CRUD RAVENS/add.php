<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once "conn.php";

    $fname  = mysqli_real_escape_string($conn, $_POST['fname']);
    $mname  = mysqli_real_escape_string($conn, $_POST['mname']);
    $lname  = mysqli_real_escape_string($conn, $_POST['lname']);
    $school = mysqli_real_escape_string($conn, $_POST['school']);

    mysqli_query($conn, "INSERT INTO $tablelog (fname, mname, lname, school)
                         VALUES ('$fname', '$mname', '$lname', '$school')");

    $_SESSION['status'] = "Student record successfully added!";
    header('Location: manage.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ravens DB — Add Student</title>
    <?php include("css.php"); ?>
</head>
<body>

<nav>
    <div class="nav-brand">
        <div class="nav-title">
            RAVENS DB
            <span>ADD STUDENT</span>
        </div>
    </div>
    <div class="nav-actions">
        <span class="username-badge"><?php echo strtoupper($_SESSION['username']); ?></span>
        <a href="manage.php" class="btn-raven"><i class="fa-solid fa-arrow-left"></i> BACK</a>
        <a href="logout.php" class="btn-raven danger"><i class="fa-solid fa-right-from-bracket"></i> LOGOUT</a>
    </div>
</nav>

<div class="dashboard-wrap">

    <aside class="sidebar">
        <div class="sidebar-label">Navigation</div>
        <a href="index.php" class="sidebar-link"><i class="fa-solid fa-house"></i> Dashboard</a>
        <hr class="sidebar-divider">
        <div class="sidebar-label">Records</div>
        <a href="manage.php" class="sidebar-link"><i class="fa-solid fa-users"></i> Students</a>
        <a href="search.php" class="sidebar-link"><i class="fa-solid fa-magnifying-glass"></i> Search</a>
        <hr class="sidebar-divider">
        <a href="../index.php" class="sidebar-link"><i class="fa-solid fa-globe"></i> Website</a>
        <a href="logout.php" class="sidebar-link logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </aside>

    <div class="dash-main">
        <div class="dash-panel">
            <h2><i class="fa-solid fa-user-plus" style="font-size:1.1rem;"></i> ADD <span>STUDENT</span></h2>

            <form method="POST" name="frmAdd" class="form-wrap">
                <div class="form-group">
                    <label class="form-label">First Name *</label>
                    <input type="text" class="form-input" name="fname" placeholder="Enter first name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Middle Name</label>
                    <input type="text" class="form-input" name="mname" placeholder="Enter middle name">
                </div>
                <div class="form-group">
                    <label class="form-label">Last Name *</label>
                    <input type="text" class="form-input" name="lname" placeholder="Enter last name" required>
                </div>
                <div class="form-group">
                    <label class="form-label">School *</label>
                    <input type="text" class="form-input" name="school" placeholder="Enter school name" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-raven solid">
                        <i class="fa-solid fa-floppy-disk"></i> SAVE RECORD
                    </button>
                    <button type="reset" class="btn-raven">
                        <i class="fa-solid fa-rotate-left"></i> CLEAR
                    </button>
                    <a href="manage.php" class="btn-raven danger">
                        <i class="fa-solid fa-xmark"></i> CANCEL
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include("js.php"); ?>
</body>
</html>
