<?php
require_once __DIR__ . '/../php/db.php';
require_once __DIR__ . '/../php/config.php';
$conn = getPDO();

$catStmt = $conn->query("SELECT DISTINCT category FROM video");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

$selectedCategory = $_GET['category'] ?? null;
$videos = [];
$groupedReviews = [];

if ($selectedCategory) {
  $stmt = $conn->prepare(
    "SELECT video_id, url, category
         FROM video
         WHERE category = :category"
  );
  $stmt->execute(['category' => $selectedCategory]);
  $videos = $stmt->fetchAll(PDO::FETCH_ASSOC);

  if (!empty($videos)) {
    $videoIds = array_column($videos, 'video_id');
    $placeholders = implode(',', array_fill(0, count($videoIds), '?'));

    $revStmt = $conn->prepare(
      "SELECT video_id, rating, comments
             FROM review
             WHERE video_id IN ($placeholders)
             ORDER BY review_id DESC"
    );
    $revStmt->execute($videoIds);
    $reviews = $revStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($reviews as $review) {
      $groupedReviews[$review['video_id']][] = $review;
    }
  }
}
?>

<?php
$stmt = $conn->prepare('SELECT username FROM users WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$username = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Categories</title>
  <link rel="stylesheet" href="../css/categories.css" />
</head>

<body>
  <header class="site-header">
    <div class="container">
      <h1 class="logo">Categories</h1>
      <nav class="main-nav">
        <a href="home.php">Home</a>
        <a href="categories.php">Categories</a>
        <a href="random.php">Random</a>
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

  <section class="category-list">
    <div class="container">
      <h2 class="select">Select a Category</h2>
      <br></br>
      <ul>
        <?php foreach ($categories as $cat): ?>
          <li>
            <a href="categories.php?category=<?= urlencode($cat['category']) ?>">
              <?= htmlspecialchars($cat['category']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <?php if ($selectedCategory): ?>
    <section class="videos">
      <div class="container">
        <h3>Videos in <?= htmlspecialchars($selectedCategory) ?></h3>
        <div class="cards">
          <?php foreach ($videos as $video): ?>
            <div class="card">
              <iframe
                width="100%"
                height="200"
                src="<?= htmlspecialchars($video['url']) ?>"
                frameborder="0"
                allowfullscreen></iframe>

              <?php if (!empty($groupedReviews[$video['video_id']])): ?>
                <ul class="reviews" style="list-style:none; margin:0; padding:0;">
                  <?php foreach ($groupedReviews[$video['video_id']] as $rev): ?>
                    <li>
                      <div class="rating" data-rating="<?= (int)$rev['rating'] ?>"></div>
                      <div class="review-block">
                        <img class="profile" src="../images/profile.png" alt="profile">
                        <p><?= htmlspecialchars($rev['comments']) ?></p>
                      </div>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php else: ?>
                <p>No reviews yet.</p>
              <?php endif; ?>

              <hr style="height:10px; visibility:hidden;" />
              <a href="review.php?video_id=<?= $video['video_id'] ?>" class="btn">Review This Video</a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; 2025</p>
    </div>
  </footer>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="../js/script.js"></script>
</body>

</html>