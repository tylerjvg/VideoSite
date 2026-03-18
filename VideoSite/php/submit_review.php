<?php
require_once __DIR__ . '/../php/db.php';
require_once __DIR__ . '/../php/config.php';

$conn = getPDO();

$video_id = $_POST['video_id'];
$rating = $_POST['rating'];
$comments = $_POST['comments'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
  INSERT INTO review (video_id, user_id, rating, comments)
  VALUES (:video_id, :user_id, :rating, :comments)
");
$stmt->execute([
  'video_id' => $video_id,
  'user_id' => $user_id,
  'rating' => $rating,
  'comments' => $comments
]);

header("Location: ../pages/categories.php?category=" . urlencode($_GET['category'] ?? ''));
exit;
