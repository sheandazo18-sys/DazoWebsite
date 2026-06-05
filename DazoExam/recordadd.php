<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include("conn.php");

$tableMap = [
    'comics'   => 'comics',
    'movies'   => 'live action movies',
    'animated' => 'animated series',
    'artworks' => 'artworks',
];
$t = isset($_GET['table']) && array_key_exists($_GET['table'], $tableMap) ? $_GET['table'] : 'comics';
$dbTable = $tableMap[$t];

$urow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT user_id FROM users WHERE username='".mysqli_real_escape_string($conn,$_SESSION['username'])."'"));
$uid  = $urow ? $urow['user_id'] : 1;
$now  = date('Y-m-d H:i:s');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    if (empty($title)) { $error = "Title is required."; }
    else {
        if ($t === 'comics') {
            $year  = mysqli_real_escape_string($conn, $_POST['release_year']);
            $writer= mysqli_real_escape_string($conn, $_POST['writer']);
            $desc  = mysqli_real_escape_string($conn, $_POST['description']);
            $cover = mysqli_real_escape_string($conn, $_POST['cover_image']);
            mysqli_query($conn,"INSERT INTO `comics` (title,release_year,writer,description,cover_image,last_updated_by,updated_at) VALUES ('$title','$year','$writer','$desc','$cover','$uid','$now')");
        } elseif ($t === 'movies') {
            $year  = mysqli_real_escape_string($conn, $_POST['release_year']);
            $dir   = mysqli_real_escape_string($conn, $_POST['director']);
            $actor = mysqli_real_escape_string($conn, $_POST['actor']);
            $desc  = mysqli_real_escape_string($conn, $_POST['description']);
            $poster= mysqli_real_escape_string($conn, $_POST['poster']);
            $src   = mysqli_real_escape_string($conn, $_POST['source_material']);
            mysqli_query($conn,"INSERT INTO `live action movies` (title,release_year,director,actor,source_material,description,poster,last_updated_by,updated_at) VALUES ('$title','$year','$dir','$actor','$src','$desc','$poster','$uid','$now')");
        } elseif ($t === 'animated') {
            $start = mysqli_real_escape_string($conn, $_POST['start_year']);
            $end   = mysqli_real_escape_string($conn, $_POST['end_year']);
            $desc  = mysqli_real_escape_string($conn, $_POST['description']);
            $poster= mysqli_real_escape_string($conn, $_POST['poster']);
            mysqli_query($conn,"INSERT INTO `animated series` (title,start_year,end_year,description,poster,last_updated_by,updated_at) VALUES ('$title','$start','$end','$desc','$poster','$uid','$now')");
        } elseif ($t === 'artworks') {
            $image = mysqli_real_escape_string($conn, $_POST['image']);
            $quote = mysqli_real_escape_string($conn, $_POST['quote']);
            mysqli_query($conn,"INSERT INTO `artworks` (title,image,quote,last_updated_by,updated_at) VALUES ('$title','$image','$quote','$uid','$now')");
        }
        $_SESSION['status'] = "✔ Record added successfully!";
        header("Location: manage.php?table=$t"); exit();
    }
}

$labels = ['comics'=>'📚 Comics','movies'=>'🎬 Live Action Movies','animated'=>'📺 Animated Series','artworks'=>'🖼️ Artworks'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batman DB — Add Record</title>
    <?php include("css.php"); include("image_picker.php"); ?>
</head>
<body>
<nav>
    <div class="nav-inner">
        <div class="nav-brand">
            <img src="../img/BatmanLogo5.png" alt="Batman">
            <div class="nav-title">Batman Database <span>Add Record</span></div>
        </div>
        <div class="nav-user">
            <span class="username-badge"><?php echo strtoupper($_SESSION['username']); ?></span>
            <a href="../index.php" class="btn-raven" style="padding:5px 14px;font-size:0.72rem;">🌐 Website</a>
            <a href="logout.php" class="btn-raven danger" style="padding:5px 14px;font-size:0.72rem;">Logout</a>
        </div>
    </div>
</nav>

<div class="main-wrap">
    <div class="page-header">
        <span class="section-tag">Batman Database</span>
        <h1>Add — <?php echo $labels[$t]; ?></h1>
        <div class="section-divider"></div>
    </div>

    <div style="margin-bottom:1.5rem;">
        <a href="manage.php?table=<?php echo $t; ?>" class="btn-raven">← Back</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="form-card" style="max-width:640px;">
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Title *</label>
                <input type="text" name="title" required placeholder="Enter title">
            </div>

            <?php if ($t === 'comics'): ?>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Release Year *</label>
                    <input type="number" name="release_year" min="1939" max="2099" required placeholder="e.g. 1986">
                </div>
                <div class="form-group">
                    <label class="form-label">Writer *</label>
                    <input type="text" name="writer" required placeholder="Writer name">
                </div>
            </div>
            <?php render_image_picker('cover_image', '', 'Cover Image'); ?>
            <div class="form-group">
                <label class="form-label">Description *</label>
                <textarea name="description" required></textarea>
            </div>

            <?php elseif ($t === 'movies'): ?>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Release Year *</label>
                    <input type="number" name="release_year" min="1900" max="2099" required placeholder="e.g. 2008">
                </div>
                <div class="form-group">
                    <label class="form-label">Director *</label>
                    <input type="text" name="director" required placeholder="Director name">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Actor(s) *</label>
                <input type="text" name="actor" required placeholder="e.g. Christian Bale, Heath Ledger">
            </div>
            <div class="form-group">
                <label class="form-label">Source Material (comic_id, 0 if none)</label>
                <input type="number" name="source_material" value="0" min="0">
            </div>
            <?php render_image_picker('poster', '', 'Poster Image'); ?>
            <div class="form-group">
                <label class="form-label">Description *</label>
                <textarea name="description" required></textarea>
            </div>

            <?php elseif ($t === 'animated'): ?>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Start Year *</label>
                    <input type="number" name="start_year" min="1900" max="2099" required placeholder="e.g. 1992">
                </div>
                <div class="form-group">
                    <label class="form-label">End Year *</label>
                    <input type="number" name="end_year" min="1900" max="2099" required placeholder="e.g. 1995">
                </div>
            </div>
            <?php render_image_picker('poster', '', 'Poster Image'); ?>
            <div class="form-group">
                <label class="form-label">Description *</label>
                <textarea name="description" required></textarea>
            </div>

            <?php elseif ($t === 'artworks'): ?>
            <?php render_image_picker('image', '', 'Artwork Image'); ?>
            <div class="form-group">
                <label class="form-label">Quote *</label>
                <textarea name="quote" required style="min-height:80px;"></textarea>
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <a href="manage.php?table=<?php echo $t; ?>" class="btn-raven danger" style="justify-content:center;">✕ Cancel</a>
                <input type="submit" class="btn-raven success" value="⚡ Add Record" style="cursor:pointer;">
            </div>
        </form>
    </div>
</div>
<?php include("js.php"); ?>
</body>
</html>
