<?php
require_once __DIR__ . '/../php/db.php';
require_once __DIR__ . '/../php/config.php';
$conn = getPDO();

$stmt = $conn->query("SELECT video_id, url FROM video ORDER BY RAND() LIMIT 1");
$video = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php
$stmt = $conn->prepare('SELECT username FROM users WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$username = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Random Video Review</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
  <header class="site-header">
    <div class="container">
      <h1 class="logo">Random Review</h1>
      <nav class="main-nav">
        <a href="home.php">Home</a>
        <a href="categories.php">Categories</a>
        <a href="random.php" class="active">Random</a>
        <a href="stats.php">Stats</a>
      </nav>
      <div class="auth-links">
        <a class="btn top" href="../pages/login.html">Login</a>
        <a class="btn top" href="../pages/register.html">Register</a>
        <a class="btn top" href="../php/logout.php">Logout</a>
      </div>
      <div class="user-info">
        Logged in as <strong><?= htmlspecialchars($username) ?></strong>
      </div>
    </div>
  </header>

  <section class="container">
    <?php if ($video): ?>
      <h2>Your Random Video</h2>
      <iframe width="100%" height="300"
        src="<?= htmlspecialchars($video['url']) ?>"
        frameborder="0" allowfullscreen>
      </iframe>
      <a href="review.php?video_id=<?= $video['video_id'] ?>" class="btn">
        Review This Video
      </a>
    <?php else: ?>
      <p>No videos available right now.</p>
    <?php endif; ?>
  </section>
</body>

</html>