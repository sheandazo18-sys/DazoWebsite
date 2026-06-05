<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
include("conn.php");
 
$results = null;
$key     = '';
 
if (isset($_POST['search'])) {
    $key  = mysqli_real_escape_string($conn, $_POST['key']);
    $sql  = "SELECT * FROM $tablelog
             WHERE fname LIKE '%$key%'
                OR mname LIKE '%$key%'
                OR lname LIKE '%$key%'
                OR school LIKE '%$key%'";
    $results = mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ravens DB — Search</title>
    <?php include("css.php"); ?>
</head>
<body>
 
<nav>
    <div class="nav-brand">
        <div class="nav-title">
            RAVENS DB
            <span>SEARCH RECORDS</span>
        </div>
    </div>
    <div class="nav-actions">
        <span class="username-badge"><?php echo strtoupper($_SESSION['username']); ?></span>
        <a href="manage.php" class="btn-raven"><i class="fa-solid fa-arrow-left"></i> BACK</a>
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
        <a href="manage.php" class="sidebar-link"><i class="fa-solid fa-users"></i> Students</a>
        <a href="search.php" class="sidebar-link active"><i class="fa-solid fa-magnifying-glass"></i> Search</a>
        <hr class="sidebar-divider">
        <a href="../DazoExam/DazoFinals.html" class="sidebar-link"><i class="fa-solid fa-globe"></i> Website</a>
        <a href="logout.php" class="sidebar-link logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </aside>
 
    <div class="dash-main">
        <div class="dash-panel">
            <h2><i class="fa-solid fa-magnifying-glass" style="font-size:1.1rem;"></i> SEARCH <span>RECORDS</span></h2>
 
            <form method="POST" action="search.php">
                <div class="search-row">
                    <input type="text" class="form-input" name="key"
                           placeholder="Search by name or school..."
                           value="<?php echo htmlspecialchars($key); ?>"
                           maxlength="100" required>
                    <button type="submit" name="search" class="btn-raven solid">
                        <i class="fa-solid fa-magnifying-glass"></i> SEARCH
                    </button>
                    <a href="manage.php" class="btn-raven">VIEW ALL</a>
                </div>
            </form>
 
            <?php if ($results !== null): ?>
                <?php $count = mysqli_num_rows($results); ?>
                <p style="font-family:'Barlow Condensed',sans-serif;font-size:0.75rem;letter-spacing:2px;text-transform:uppercase;color:var(--gray-text);margin-bottom:1rem;">
                    <?php echo $count; ?> result<?php echo $count !== 1 ? 's' : ''; ?> for
                    "<span style="color:var(--raven-green);"><?php echo htmlspecialchars($key); ?></span>"
                </p>
 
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
                        <?php if ($count > 0): ?>
                            <?php while ($row = mysqli_fetch_array($results)):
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
                                           onclick="return confirm('Delete this record?');">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center;color:#444;padding:2rem;font-family:'Barlow Condensed',sans-serif;letter-spacing:2px;text-transform:uppercase;">
                                    No records found
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
 
<?php include("js.php"); ?>
</body>
</html>