<?php
session_start();
require '../php/db.php';  
$conn = getPDO();

if (!isset($_SESSION['user_id']) || empty($_SESSION['isAdmin'])) {
  header('Location: login.html');
  exit;
}

if (!empty($_GET['delete_user'])) {
  $uid = (int)$_GET['delete_user'];
  $conn->prepare("DELETE FROM review WHERE user_id = ?")
       ->execute([$uid]);
  $conn->prepare("DELETE FROM users WHERE user_id = ?")
       ->execute([$uid]);
  header('Location: admin_dashboard.php');
  exit;
}

if (!empty($_GET['delete_review'])) {
  $rid = (int)$_GET['delete_review'];
  $conn->prepare("DELETE FROM review WHERE review_id = ?")
       ->execute([$rid]);
  header('Location: admin_dashboard.php');
  exit;
}

$users = $conn->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../css/styles.css">
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <h1 class="logo">Admin Dashboard</h1>
      <nav class="main-nav">
        <a href="home.php">Home</a>
        <a href="categories.php">Categories</a>
        <a href="about.html">About</a>
        <a href="random.php">Random</a>
        <a href="stats.php">Stats</a>
      </nav>
    </div>
  </header>

  <section class="container admin-dashboard">
    <h2>Manage Users & Reviews</h2>
    <table>
      <thead>
        <tr>
          <th>Username</th>
          <th>Email</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
              <a href="?delete_user=<?= $u['user_id'] ?>"
                 onclick="return confirm('Delete user and all their reviews?')">
                Delete User
              </a>
            </td>
          </tr>
          <tr>
            <td colspan="3">
              <strong>Reviews by <?= htmlspecialchars($u['username']) ?>:</strong>
              <ul>
                <?php
                  $rStmt = $conn->prepare(
                    "SELECT * FROM review WHERE user_id = ?"
                  );
                  $rStmt->execute([$u['user_id']]);
                  while ($rev = $rStmt->fetch(PDO::FETCH_ASSOC)):
                ?>
                  <li>
                    Rating: <?= $rev['rating'] ?> ⭐ –
                    <?= htmlspecialchars($rev['comments']) ?>
                    [<a href="?delete_review=<?= $rev['review_id'] ?>"
                       onclick="return confirm('Delete this review?')">
                       Delete
                     </a>]
                  </li>
                <?php endwhile; ?>
              </ul>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <script src="../js/script.js"></script>
</body>
</html>
