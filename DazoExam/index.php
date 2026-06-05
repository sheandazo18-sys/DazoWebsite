<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include("conn.php");
 
$cnt_students = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM $tablelog"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ravens DB — Dashboard</title>
    <?php include("css.php"); ?>
</head>
<body>
 
<nav>
    <div class="nav-brand">
        <div class="nav-title">
            RAVENS DB
            <span>ADMIN DASHBOARD</span>
        </div>
    </div>
    <div class="nav-actions">
        <span>OPERATIVE:</span>
        <span class="username-badge"><?php echo strtoupper($_SESSION['username']); ?></span>
        <a href="../DazoExam/DazoFinals.html" class="btn-raven"><i class="fa-solid fa-globe"></i> WEBSITE</a>
        <a href="logout.php" class="btn-raven danger"><i class="fa-solid fa-right-from-bracket"></i> LOGOUT</a>
    </div>
</nav>
 
<?php if (isset($_SESSION['status'])): ?>
    <div style="max-width:1300px;margin:1rem auto;padding:0 2rem;">
        <div class="alert alert-success"><?php echo $_SESSION['status']; unset($_SESSION['status']); ?></div>
    </div>
<?php endif; ?>
 
<div class="dashboard-wrap">
 
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-label">Navigation</div>
        <a href="index.php" class="sidebar-link active">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>
        <hr class="sidebar-divider">
        <div class="sidebar-label">Records</div>
        <a href="manage.php" class="sidebar-link">
            <i class="fa-solid fa-users"></i> Students
        </a>
        <a href="search.php" class="sidebar-link">
            <i class="fa-solid fa-magnifying-glass"></i> Search
        </a>
        <hr class="sidebar-divider">
        <a href="../DazoExam/DazoFinals.html" class="sidebar-link">
            <i class="fa-solid fa-globe"></i> Website
        </a>
        <a href="logout.php" class="sidebar-link logout-link">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
    </aside>
 
    <!-- MAIN -->
    <div class="dash-main">
 
        <!-- STAT TABS -->
        <div class="top-tabs">
            <a href="manage.php" class="top-tab">
                <div class="tab-icon">🎓</div>
                <div class="tab-count"><?php echo $cnt_students; ?></div>
                <div class="tab-name">Students</div>
            </a>
        </div>
 
        <!-- QUICK ACTIONS -->
        <div class="dash-panel">
            <h2>⚡ QUICK <span>ACTIONS</span></h2>
            <div class="quick-actions">
                <div class="qa-row">
                    <span class="qa-label"><i class="fa-solid fa-users"></i> &nbsp; STUDENT RECORDS</span>
                    <div class="qa-btns">
                        <a href="manage.php" class="action-btn edit"><i class="fa-solid fa-eye"></i> VIEW ALL</a>
                        <a href="add.php" class="action-btn" style="border-color:#4CAF50;color:#4CAF50;" onmouseover="this.style.background='#4CAF50';this.style.color='#0D0D0D'" onmouseout="this.style.background='';this.style.color='#4CAF50'">
                            <i class="fa-solid fa-plus"></i> ADD
                        </a>
                    </div>
                </div>
                <div class="qa-row">
                    <span class="qa-label"><i class="fa-solid fa-magnifying-glass"></i> &nbsp; SEARCH RECORDS</span>
                    <div class="qa-btns">
                        <a href="search.php" class="action-btn edit"><i class="fa-solid fa-search"></i> SEARCH</a>
                    </div>
                </div>
            </div>
        </div>
 
        <!-- WELCOME -->
        <div class="dash-panel">
            <h2>🦅 WELCOME, <span><?php echo strtoupper($_SESSION['username']); ?></span></h2>
            <p class="welcome-text">
                You are logged in to the <strong>Ravens Database Admin Panel</strong>.<br>
                Use the <strong>sidebar</strong> or the <strong>quick actions</strong> above to manage student records.<br>
                Click <strong>VIEW ALL</strong> to browse records, or <strong>+ ADD</strong> to insert a new entry.
            </p>
        </div>
 
    </div>
</div>
 
<?php include("js.php"); ?>
</body>
</html>
