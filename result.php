
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit;
}

if (!isset($_POST['qid']) || !is_array($_POST['qid'])) {
  die("ข้อมูลไม่ครบ");
}

$student_id = (int)$_SESSION['student_id'];
$subject_id = (int)($_POST['subject_id'] ?? 0);
$mode = $_POST['mode'] ?? 'post'; // pre | post
$is_pretest = ($mode === 'pre');

$score = 0;
$answered = 0;

$stmtSub = $conn->prepare("SELECT chapter FROM subjects WHERE id = ?");
$stmtSub->bind_param("i", $subject_id);
$stmtSub->execute();
$chapter = $stmtSub->get_result()->fetch_assoc()['chapter'];
$stmtSub->close();


$stmtQ = $conn->prepare("SELECT correct_answer FROM quizzes WHERE id = ?");

foreach ($_POST['qid'] as $qid) {
  if (!isset($_POST['ans'][$qid])) continue;

  $answered++;
  $ans = (int)$_POST['ans'][$qid];

  $stmtQ->bind_param("i", $qid);
  $stmtQ->execute();
  $res = $stmtQ->get_result()->fetch_assoc();

  if ($ans === (int)$res['correct_answer']) {
    $score++;
  }
}
$stmtQ->close();

$stmtAttempt = $conn->prepare("
  INSERT INTO quiz_attempts
  (student_id, subject_id, chapter_id, score, total, quiz_type)
  VALUES (?, ?, ?, ?, ?, ?)
");
$stmtAttempt->bind_param(
  "iiiiis",
  $student_id,
  $subject_id,
  $chapter,
  $score,
  $answered,
  $mode
);
$stmtAttempt->execute();
$stmtAttempt->close();

$passed_subject = (!$is_pretest && $score >= 7) ? 1 : 0;

if (!$is_pretest) {
  $stmt = $conn->prepare("
    INSERT INTO subject_progress
    (student_id, subject_id, chapter, completed)
    VALUES (?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE completed = VALUES(completed)
  ");
  $stmt->bind_param("iiii", $student_id, $subject_id, $chapter, $passed_subject);
  $stmt->execute();
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ผลคะแนน</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
<h1>ผล<?= $is_pretest ? "การทดสอบก่อนเรียน" : "การทดสอบหลังเรียน" ?></h1>

<p>คะแนนที่ได้: <strong><?= $score ?></strong> / <?= $answered ?></p>

<?php if ($is_pretest): ?>
<p style="color:#555;">ℹ️ คะแนนนี้ใช้เพื่อวัดความรู้ก่อนเรียน</p>
<?php elseif ($passed_subject): ?>
<p style="color:green;font-weight:bold;">✅ ผ่านหน่วยนี้แล้ว</p>
<?php else: ?>
<p style="color:red;font-weight:bold;">❌ ยังไม่ผ่าน (ต้องได้มากกว่า 7 คะแนน)</p>
<?php endif; ?>

<a href="chapter.php?id=<?= $chapter ?>" class="btn">กลับบทเรียน</a>
<a href="index.php" class="btn">กลับหน้าหลัก</a>
</div>

</body>
</html>