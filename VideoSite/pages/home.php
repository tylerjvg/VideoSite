<?php
require_once __DIR__ . '/../php/db.php';
require_once __DIR__ . '/../php/config.php';
$conn = getPDO();
$stmt = $conn->prepare('SELECT username FROM users WHERE user_id = ?');
$stmt->execute([$_SESSION['user_id']]);
$username = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reviews</title>
  <link rel="stylesheet" href="../css/styles.css" />
</head>

<body>
  <header class="site-header">
    <div class="container">
      <h1 class="logo">Review</h1>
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

  <section class="hero">
    <div class="container">
      <h2>Discover and Review Videos</h2>
      <p>Browse categories, watch top-rated and low-rated videos.</p>
      <div class="hero-buttons">
        <a class="btn" href="categories.php">Browse Categories</a>
        <a class="btn outline" href="random.php">Random Video</a>
      </div>
    </div>
  </section>

  <?php

  $stmt = $conn->prepare("
    SELECT v.url, r.rating, r.comments
    FROM review r
    JOIN video v ON r.video_id = v.video_id
    ORDER BY r.rating DESC LIMIT 1
  ");
  $stmt->execute();
  $highest = $stmt->fetch(PDO::FETCH_ASSOC);

  $stmt = $conn->prepare("
    SELECT v.url, r.rating, r.comments
    FROM review r
    JOIN video v ON r.video_id = v.video_id
    ORDER BY r.rating ASC LIMIT 1
  ");
  $stmt->execute();
  $lowest = $stmt->fetch(PDO::FETCH_ASSOC);
  ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function() {
      $('.rating').each(function() {
        const rating = $(this).data('rating');
        let stars = '';
        for (let i = 1; i <= 5; i++) {
          stars += i <= rating ? '⭐' : '☆';
        }
        $(this).html(stars);
      });
    });
  </script>

  <section class="featured">
    <div class="container">
      <h3>Featured Reviews</h3>
      <div class="cards">
        <div class="card">
          <h4>Highest Rated Video</h4>
          <iframe width="100%" height="200" src="<?= htmlspecialchars($highest['url']) ?>" frameborder="0" allowfullscreen></iframe>
          <div class="rating" data-rating="<?= $highest['rating'] ?>"></div>
          <div class="review-block">
            <img class="profile" src="../images/profile.png" alt="profile">
            <p class="comment"><?= htmlspecialchars($highest['comments']) ?></p>
          </div>

        </div>
        <div class="card">
          <h4>Lowest Rated Video</h4>
          <iframe width="100%" height="200" src="<?= htmlspecialchars($lowest['url']) ?>" frameborder="0" allowfullscreen></iframe>
          <div class="rating" data-rating="<?= $lowest['rating'] ?>"></div>
          <div class="review-block">
            <img class="profile" src="../images/profile.png" alt="profile">
            <p class="comment"><?= htmlspecialchars($highest['comments']) ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="categories-preview">
    <div class="container">
      <h3>Categories</h3>
      <div class="grid">
        <div class="cat">
          <img src="../images/gaming.jpg" alt="Gaming" />
          <a class="btn outline" href="categories.php?category=Gaming">Gaming</a>
        </div>
        <div class="cat">
          <img src="../images/music.jpg" alt="Music" />
          <a class="btn outline" href="categories.php?category=Music">Music</a>
        </div>
        <div class="cat">
          <img src="../images/reaction.jpeg" alt="Reaction" />
          <a class="btn outline" href="categories.php?category=Music">Reaction</a>
        </div>
      </div>
    </div>
  </section>

  <footer class="site-footer">
    <div class="container">
      <p>&copy; 2025</p>
    </div>
  </footer>
  <script src="../js/script.js"></script>
</body>

</html>