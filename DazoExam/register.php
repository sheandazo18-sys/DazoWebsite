<?php
session_start();
$error = '';
 
if (isset($_POST['register'])) {
    require_once "conn.php";
 
    $fname            = mysqli_real_escape_string($conn, trim($_POST['fname']));
    $mname            = mysqli_real_escape_string($conn, trim($_POST['mname']));
    $lname            = mysqli_real_escape_string($conn, trim($_POST['lname']));
    $username         = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password         = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
 
    if (empty($fname) || empty($lname) || empty($username) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $check = "SELECT * FROM $tablelogin WHERE username='$username'";
        if (mysqli_num_rows(mysqli_query($conn, $check)) > 0) {
            $error = "Username already exists.";
        } else {
            $hashed = hash('sha256', $password);
            $sql = "INSERT INTO $tablelogin (username, password, fname, mname, lname)
                    VALUES ('$username', '$hashed', '$fname', '$mname', '$lname')";
            if (mysqli_query($conn, $sql)) {
                header("Location: login.php");
                exit;
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ravens DB — Register</title>
    <?php include("css.php"); ?>
</head>
<body>
<div class="login-wrap">
    <div class="login-card" style="max-width:480px;">
        <div class="login-header">
            <h1>CREATE <span>ACCOUNT</span></h1>
            <p>Ravens DB Registration</p>
        </div>
        <div class="login-divider"></div>
 
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
 
        <form method="POST" name="formReg">
            <div style="display:flex;gap:12px;">
                <div class="form-group" style="flex:1;">
                    <label class="form-label">First Name *</label>
                    <input type="text" class="form-input" name="fname" required>
                </div>
                <div class="form-group" style="flex:1;">
                    <label class="form-label">Middle Name</label>
                    <input type="text" class="form-input" name="mname">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Last Name *</label>
                <input type="text" class="form-input" name="lname" required>
            </div>
            <div class="form-group">
                <label class="form-label">Username *</label>
                <input type="text" class="form-input" name="username" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password *</label>
                <input type="password" class="form-input" name="password" required>
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password *</label>
                <input type="password" class="form-input" name="confirm_password" required>
            </div>
            <button type="submit" name="register" class="btn-raven solid" style="width:100%;justify-content:center;padding:12px;">
                <i class="fa-solid fa-user-plus"></i> REGISTER
            </button>
        </form>
 
        <div class="login-footer-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</div>
<?php include("js.php"); ?>
</body>
</html>