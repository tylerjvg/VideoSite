<?php
require_once __DIR__ . '/../php/db.php';
require_once __DIR__ . '/../php/config.php';

$conn = getPDO();

$avgAll = $conn
  ->query("SELECT AVG(rating) AS avg_rating FROM review")
  ->fetch(PDO::FETCH_ASSOC)['avg_rating'];

$catStmt = $conn->query("
  SELECT v.category, AVG(r.rating) AS avg_rating
  FROM video v
  JOIN review r ON v.video_id = r.video_id
  GROUP BY v.category
");
$catStats = $catStmt->fetchAll(PDO::FETCH_ASSOC);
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
  <title>Site Statistics</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
  <header class="site-header">
    <div class="container">
      <h1 class="logo">Statistics</h1>
      <nav class="main-nav">
        <a href="home.php">Home</a>
        <a href="categories.php">Categories</a>
        <a href="random.php">Random</a>
        <a href="stats.php" class="active">Stats</a>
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

  <section class="stats-section">
    <h2>Overall Average Rating</h2>
    <p><?= round($avgAll, 2) ?> ⭐</p>
    <br></br>

    <h3>Category Averages</h3>
    <ul>
      <?php foreach ($catStats as $row): ?>
        <li>
          <?= htmlspecialchars($row['category']) ?>:
          <?= round($row['avg_rating'], 2) ?> ⭐
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
</body>

</html>