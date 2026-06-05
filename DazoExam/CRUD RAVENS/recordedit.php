<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
include("conn.php");

$tableMap = [
    'comics'   => ['db'=>'comics',           'pk'=>'comic_id'],
    'movies'   => ['db'=>'live action movies','pk'=>'movie_id'],
    'animated' => ['db'=>'animated series',  'pk'=>'series_id'],
    'artworks' => ['db'=>'artworks',         'pk'=>'artwork_id'],
];
$t   = isset($_GET['table']) && array_key_exists($_GET['table'], $tableMap) ? $_GET['table'] : 'comics';
$cfg = $tableMap[$t];
$id  = (int)$_GET['sid'];

$urow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT user_id FROM users WHERE username='".mysqli_real_escape_string($conn,$_SESSION['username'])."'"));
$uid  = $urow ? $urow['user_id'] : 1;
$now  = date('Y-m-d H:i:s');

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `{$cfg['db']}` WHERE `{$cfg['pk']}`='$id'"));
if (!$row) { $_SESSION['status']="⚠ Record not found."; header("Location: manage.php?table=$t"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    if ($t === 'comics') {
        $year  = mysqli_real_escape_string($conn, $_POST['release_year']);
        $writer= mysqli_real_escape_string($conn, $_POST['writer']);
        $desc  = mysqli_real_escape_string($conn, $_POST['description']);
        $cover = mysqli_real_escape_string($conn, $_POST['cover_image']);
        mysqli_query($conn,"UPDATE `comics` SET title='$title',release_year='$year',writer='$writer',description='$desc',cover_image='$cover',last_updated_by='$uid',updated_at='$now' WHERE comic_id='$id'");
    } elseif ($t === 'movies') {
        $year  = mysqli_real_escape_string($conn, $_POST['release_year']);
        $dir   = mysqli_real_escape_string($conn, $_POST['director']);
        $actor = mysqli_real_escape_string($conn, $_POST['actor']);
        $desc  = mysqli_real_escape_string($conn, $_POST['description']);
        $poster= mysqli_real_escape_string($conn, $_POST['poster']);
        $src   = mysqli_real_escape_string($conn, $_POST['source_material']);
        mysqli_query($conn,"UPDATE `live action movies` SET title='$title',release_year='$year',director='$dir',actor='$actor',source_material='$src',description='$desc',poster='$poster',last_updated_by='$uid',updated_at='$now' WHERE movie_id='$id'");
    } elseif ($t === 'animated') {
        $start = mysqli_real_escape_string($conn, $_POST['start_year']);
        $end   = mysqli_real_escape_string($conn, $_POST['end_year']);
        $desc  = mysqli_real_escape_string($conn, $_POST['description']);
        $poster= mysqli_real_escape_string($conn, $_POST['poster']);
        mysqli_query($conn,"UPDATE `animated series` SET title='$title',start_year='$start',end_year='$end',description='$desc',poster='$poster',last_updated_by='$uid',updated_at='$now' WHERE series_id='$id'");
    } elseif ($t === 'artworks') {
        $image = mysqli_real_escape_string($conn, $_POST['image']);
        $quote = mysqli_real_escape_string($conn, $_POST['quote']);
        mysqli_query($conn,"UPDATE `artworks` SET title='$title',image='$image',quote='$quote',last_updated_by='$uid',updated_at='$now' WHERE artwork_id='$id'");
    }
    $_SESSION['status'] = "✔ Record #$id updated!";
    header("Location: manage.php?table=$t"); exit();
}

$labels = ['comics'=>'📚 Comics','movies'=>'🎬 Live Action Movies','animated'=>'📺 Animated Series','artworks'=>'🖼️ Artworks'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batman DB — Edit Record</title>
    <?php include("css.php"); include("image_picker.php"); ?>
</head>
<body>
<nav>
    <div class="nav-inner">
        <div class="nav-brand">
            <img src="../img/BatmanLogo5.png" alt="Batman">
            <div class="nav-title">Batman Database <span>Edit Record</span></div>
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
        <h1>Edit — <?php echo $labels[$t]; ?></h1>
        <p class="sub">Record #<?php echo $id; ?> — <?php echo strtoupper(htmlspecialchars($row['title'])); ?></p>
        <div class="section-divider"></div>
    </div>
    <div style="margin-bottom:1.5rem;">
        <a href="manage.php?table=<?php echo $t; ?>" class="btn-raven">← Back</a>
    </div>
    <div class="form-card" style="max-width:640px;">
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Title *</label>
                <input type="text" name="title" required value="<?php echo htmlspecialchars($row['title']); ?>">
            </div>

            <?php if ($t === 'comics'): ?>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Release Year *</label>
                    <input type="number" name="release_year" min="1939" max="2099" required value="<?php echo $row['release_year']; ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Writer *</label>
                    <input type="text" name="writer" required value="<?php echo htmlspecialchars($row['writer']); ?>">
                </div>
            </div>
            <?php render_image_picker('cover_image', $row['cover_image'] ?? '', 'Cover Image'); ?>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description"><?php echo htmlspecialchars($row['description']); ?></textarea>
            </div>

            <?php elseif ($t === 'movies'): ?>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Release Year *</label>
                    <input type="number" name="release_year" min="1900" max="2099" required value="<?php echo $row['release_year']; ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Director *</label>
                    <input type="text" name="director" required value="<?php echo htmlspecialchars($row['director']); ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Actor(s)</label>
                <input type="text" name="actor" value="<?php echo htmlspecialchars($row['actor']); ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Source Material (comic_id)</label>
                <input type="number" name="source_material" value="<?php echo $row['source_material']; ?>" min="0">
            </div>
            <?php render_image_picker('poster', $row['poster'] ?? '', 'Poster Image'); ?>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description"><?php echo htmlspecialchars($row['description']); ?></textarea>
            </div>

            <?php elseif ($t === 'animated'): ?>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Start Year *</label>
                    <input type="number" name="start_year" min="1900" max="2099" required value="<?php echo $row['start_year']; ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">End Year *</label>
                    <input type="number" name="end_year" min="1900" max="2099" required value="<?php echo $row['end_year']; ?>">
                </div>
            </div>
            <?php render_image_picker('poster', $row['poster'] ?? '', 'Poster Image'); ?>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description"><?php echo htmlspecialchars($row['description']); ?></textarea>
            </div>

            <?php elseif ($t === 'artworks'): ?>
            <?php render_image_picker('image', $row['image'] ?? '', 'Artwork Image'); ?>
            <div class="form-group">
                <label class="form-label">Quote</label>
                <textarea name="quote" style="min-height:80px;"><?php echo htmlspecialchars($row['quote']); ?></textarea>
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <a href="manage.php?table=<?php echo $t; ?>" class="btn-raven danger" style="justify-content:center;">✕ Cancel</a>
                <input type="submit" class="btn-raven success" value="💾 Save Changes" style="cursor:pointer;">
            </div>
        </form>
    </div>
</div>
<?php include("js.php"); ?>
</body>
</html>
