<?php
require_once __DIR__ . '/../php/db.php';
require_once __DIR__ . '/../php/config.php';

$conn = getPDO();

if (!isset($_GET['video_id'])) {
  die("No video selected.");
}
$video_id = (int)$_GET['video_id'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Submit Review</title>
  <link rel="stylesheet" href="../css/inputs.css">
</head>

<body>
  <div class="login-container">
    <h2>Submit Your Review</h2>
    <form action="../php/submit_review.php" method="POST">
      <input type="hidden" name="video_id" value="<?= $video_id ?>">
      <label for="rating">Rating (1–5):</label>
      <input type="number" name="rating" min="1" max="5" required>

      <label for="comments">Comments:</label>
      <textarea name="comments" rows="4" required></textarea>

      <button type="submit">Submit Review</button>
    </form>
  </div>
</body>

</html>