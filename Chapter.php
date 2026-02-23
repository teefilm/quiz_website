<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit;
}

$chapter_id = (int)($_GET['id'] ?? 0);
if ($chapter_id <= 0) die("ไม่พบบทเรียน");

$stmt = $conn->prepare("SELECT title FROM chapters WHERE id = ?");
$stmt->bind_param("i", $chapter_id);
$stmt->execute();
$chapter = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$chapter) die("ไม่พบบทเรียน");

$stmt = $conn->prepare("
  SELECT id, name, description
  FROM subjects
  WHERE chapter = ?
  ORDER BY id ASC
");
$stmt->bind_param("i", $chapter_id);
$stmt->execute();
$subjects = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($chapter['title']) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="navbar">
  <div class="navbar-inner">
    <div class="navbar-title">แบบทดสอบวัดความรู้วิชาเทคโนโลยีสารสนเทศเพื่องานอาชีพ</div>
    <div class="navbar-menu">
      <a href="index.php">หน้าแรก</a>
      <a href="logout.php">ออกจากระบบ</a>
    </div>
  </div>
</div>

<div class="container">

<h1><?= htmlspecialchars($chapter['title']) ?></h1>
<p>เลือกหน่วยการเรียน</p>

<div class="subjects">
<?php while ($s = $subjects->fetch_assoc()): ?>
<div class="card">

<h2><?= htmlspecialchars($s['name']) ?></h2>

<?php if (!empty($s['description'])): ?>
<p><?= nl2br(htmlspecialchars($s['description'])) ?></p>
<?php endif; ?>

<a href="lesson.php?id=<?= $s['id'] ?>" class="btn">
▶️ ดูวิดีโอบทเรียน
</a>

<a href="quiz.php?id=<?= $s['id'] ?>&mode=pre"
   class="btn btn-outline"
   style="margin-top:8px;">
📝 แบบทดสอบก่อนเรียน
</a>

</div>
<?php endwhile; ?>
</div>

<br>
<a href="index.php" class="btn">← กลับหน้าเลือกเรื่อง</a>

</div>
</body>
</html>