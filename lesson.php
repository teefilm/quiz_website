<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit;
}


$subject_id = (int)($_GET['id'] ?? 0);
if ($subject_id <= 0) {
  die("ไม่พบบทเรียน");
}

$stmt = $conn->prepare("
  SELECT s.id, s.name, s.description, s.video_url, s.chapter,
         c.title AS chapter_title
  FROM subjects s
  JOIN chapters c ON s.chapter = c.id
  WHERE s.id = ?
");
$stmt->bind_param("i", $subject_id);
$stmt->execute();
$subject = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$subject) {
  die("ไม่พบบทเรียนนี้");
}

$video_id = null;
$url = $subject['video_url'];

if ($url) {
  if (preg_match('/v=([a-zA-Z0-9_-]+)/', $url, $m)) {
    $video_id = $m[1];
  } elseif (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $url, $m)) {
    $video_id = $m[1];
  }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($subject['name']) ?></title>
<link rel="stylesheet" href="assets/style.css">
<style>
.lesson-actions {
  display: flex;
  gap: 15px;
  margin-top: 25px;
  flex-wrap: wrap;
}
.lesson-actions .btn {
  flex: 1;
  text-align: center;
}
.video-wrapper {
  margin: 25px 0;
  border-radius: 8px;
  overflow: hidden;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="navbar-inner">
    <div class="navbar-title">แบบทดสอบวัดความรู้ออนไลน์ออนไลน์</div>
    <div class="navbar-menu">
      <a href="index.php">หน้าแรก</a>
    </div>
  </div>
</div>

<div class="container">

  <h1><?= htmlspecialchars($subject['name']) ?></h1>
  <h3>บทที่ <?= $subject['chapter'] ?> : <?= htmlspecialchars($subject['chapter_title']) ?></h3>

  <?php if (!empty($subject['description'])): ?>
    <p><?= nl2br(htmlspecialchars($subject['description'])) ?></p>
  <?php endif; ?>

  <?php if ($video_id): ?>
    <div class="video-wrapper">
      <iframe
        width="100%"
        height="480"
        src="https://www.youtube.com/embed/<?= htmlspecialchars($video_id) ?>"
        frameborder="0"
        allowfullscreen>
      </iframe>
    </div>
  <?php else: ?>
    <p style="color:#888;">ยังไม่มีวิดีโอประกอบบทเรียน</p>
  <?php endif; ?>

  <div class="lesson-actions">
    <a href="quiz.php?id=<?= $subject['id'] ?>" class="btn">
      📝 ทำแบบทดสอบหน่วยนี้
    </a>

    <a href="chapter.php?id=<?= $subject['chapter'] ?>" class="btn">
      ← กลับไปบทที่ <?= $subject['chapter'] ?>
    </a>
  </div>

</div>

</body>
</html>