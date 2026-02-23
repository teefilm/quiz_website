<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit;
}

$id = intval($_GET['id'] ?? 0);
$mode = $_GET['mode'] ?? 'post'; 
$is_pretest = ($mode === 'pre');

if ($id <= 0) {
  die("ไม่พบข้อมูลแบบทดสอบ");
}

$subjectResult = $conn->query("
  SELECT id, name, chapter
  FROM subjects
  WHERE id = $id
");
if (!$subjectResult || $subjectResult->num_rows === 0) {
  die("ไม่พบข้อมูลวิชา");
}
$subjectData = $subjectResult->fetch_assoc();

$questions = $conn->query("
  SELECT *
  FROM quizzes
  WHERE subject_id = $id
  ORDER BY RAND()
");
if (!$questions || $questions->num_rows === 0) {
  die("ยังไม่มีคำถาม");
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>
<?= $is_pretest ? "แบบทดสอบก่อนเรียน" : "แบบทดสอบหลังเรียน" ?>
- <?= htmlspecialchars($subjectData['name']); ?>
</title>
<link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="container quiz-container">

<h1>
<?= $is_pretest ? "แบบทดสอบก่อนเรียน" : "แบบทดสอบหลังเรียน" ?>
</h1>

<h2><?= htmlspecialchars($subjectData['name']); ?></h2>

<form method="post" action="result.php">

<input type="hidden" name="subject_id" value="<?= (int)$subjectData['id']; ?>">
<input type="hidden" name="mode" value="<?= htmlspecialchars($mode); ?>">

<?php
$i = 1;
while ($q = $questions->fetch_assoc()):
?>
<div class="question-box">

  <div class="question-title">
    <?= $i; ?>. <?= htmlspecialchars($q['question']); ?>
  </div>

  <input type="hidden" name="qid[]" value="<?= (int)$q['id']; ?>">

  <?php for ($c = 1; $c <= 4; $c++): ?>
    <label class="choice">
      <input
        type="radio"
        name="ans[<?= (int)$q['id']; ?>]"
        value="<?= $c; ?>"
        required
      >
      <span class="choice-text">
        <?= htmlspecialchars($q['choice' . $c]); ?>
      </span>
    </label>
  <?php endfor; ?>

</div>
<?php
$i++;
endwhile;
?>

<div class="quiz-actions">
  <button type="submit" class="btn">ส่งคำตอบ</button>
</div>

</form>
</div>

</body>
</html>