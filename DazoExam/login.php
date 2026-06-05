<?php
session_start();
$error = '';
 
if (isset($_POST['login'])) {
    require_once "conn.php";
 
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = hash('sha256', $_POST['password']);
 
    $sql    = "SELECT * FROM $tablelogin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
 
    if (mysqli_num_rows($result) === 1) {
        $_SESSION['username'] = $username;
        header('Location: index.php');
        exit;
    } else {
        $error = "Invalid username or password.";
    }
 
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ravens— Login</title>
    <?php include("css.php"); ?>
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="login-header">
            <h1>RAVENS <span>DB</span></h1>
            <p>Admin Access Only</p>
        </div>
        <div class="login-divider"></div>
 
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
 
        <form method="POST" name="frmLogin">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" class="form-input" name="username" placeholder="Enter username" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" class="form-input" name="password" placeholder="Enter password" required>
            </div>
            <button type="submit" name="login" class="btn-raven solid" style="width:100%;justify-content:center;padding:12px;">
                <i class="fa-solid fa-right-to-bracket"></i> LOGIN
            </button>
        </form>
 
        <div class="login-footer-link">
            No account? <a href="register.php">Register here</a>
        </div>
    </div>
</div>
<?php include("js.php"); ?>
</body>
</html>