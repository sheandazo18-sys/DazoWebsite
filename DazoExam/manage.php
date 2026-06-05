<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include("conn.php");
$query = mysqli_query($conn, "SELECT * FROM $tablelog");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ravens DB — Students</title>
    <?php include("css.php"); ?>
</head>
<body>
 
<nav>
    <div class="nav-brand">
        <div class="nav-title">
            RAVENS DB
            <span>STUDENT RECORDS</span>
        </div>
    </div>
    <div class="nav-actions">
        <span class="username-badge"><?php echo strtoupper($_SESSION['username']); ?></span>
        <a href="index.php" class="btn-raven"><i class="fa-solid fa-house"></i> DASHBOARD</a>
        <a href="../DazoExam/DazoFinals.html" class="btn-raven"><i class="fa-solid fa-globe"></i> WEBSITE</a>
        <a href="logout.php" class="btn-raven danger"><i class="fa-solid fa-right-from-bracket"></i> LOGOUT</a>
    </div>
</nav>
 
<div class="dashboard-wrap">
 
    <aside class="sidebar">
        <div class="sidebar-label">Navigation</div>
        <a href="index.php" class="sidebar-link"><i class="fa-solid fa-house"></i> Dashboard</a>
        <hr class="sidebar-divider">
        <div class="sidebar-label">Records</div>
        <a href="manage.php" class="sidebar-link active"><i class="fa-solid fa-users"></i> Students</a>
        <a href="search.php" class="sidebar-link"><i class="fa-solid fa-magnifying-glass"></i> Search</a>
        <hr class="sidebar-divider">
        <a href="../DazoExam/DazoFinals.html" class="sidebar-link"><i class="fa-solid fa-globe"></i> Website</a>
        <a href="logout.php" class="sidebar-link logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </aside>
 
    <div class="dash-main">
 
        <?php if (isset($_SESSION['status'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['status']; unset($_SESSION['status']); ?></div>
        <?php endif; ?>
 
        <div class="dash-panel">
            <h2>🎓 STUDENT <span>RECORDS</span></h2>
 
            <div class="search-row">
                <a href="add.php" class="btn-raven solid"><i class="fa-solid fa-plus"></i> ADD STUDENT</a>
                <a href="search.php" class="btn-raven"><i class="fa-solid fa-magnifying-glass"></i> SEARCH</a>
            </div>
 
            <table class="raven-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Middle Name</th>
                        <th>Last Name</th>
                        <th>School</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_array($query)):
                        $id     = $row['id'];
                        $fname  = $row['fname'];
                        $mname  = $row['mname'];
                        $lname  = $row['lname'];
                        $school = $row['school'];
                    ?>
                    <tr>
                        <td class="id-cell">#<?php echo $id; ?></td>
                        <td><?php echo htmlspecialchars($fname); ?></td>
                        <td><?php echo htmlspecialchars($mname); ?></td>
                        <td><?php echo htmlspecialchars($lname); ?></td>
                        <td><?php echo htmlspecialchars($school); ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="edit.php?sid=<?php echo $id; ?>" class="action-btn edit">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>
                                <a href="delete.php?sid=<?php echo $id; ?>" class="action-btn del"
                                   onclick="return confirm('Delete this record? This cannot be undone.');">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
 
    </div>
</div>
 
<?php include("js.php"); ?>
</body>
</html>