<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $stmt = $conn->prepare("
    INSERT INTO quizzes
    (subject_id, question, choice1, choice2, choice3, choice4, correct_answer)
    VALUES (?, ?, ?, ?, ?, ?, ?)
  ");

  $stmt->bind_param(
    "isssssi",
    $_POST['subject_id'],
    $_POST['question'],
    $_POST['choice1'],
    $_POST['choice2'],
    $_POST['choice3'],
    $_POST['choice4'],
    $_POST['correct_answer']
  );

  $stmt->execute();
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มข้อสอบ | Admin</title>
<link rel="stylesheet" href="../assets/style.css">

<style>
.admin-form-container {
  max-width: 850px;
  margin: 40px auto;
}
.admin-form-box {
  background: #fff;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.admin-form-box h1 {
  text-align: center;
  margin-bottom: 25px;
  color: var(--blue);
}
.form-group {
  margin-bottom: 18px;
}
.form-group label {
  display: block;
  font-weight: bold;
  margin-bottom: 6px;
}
.form-group input,
.form-group textarea,
.form-group select {
  width: 100%;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 4px;
}
.form-group textarea {
  min-height: 120px;
}
.form-actions {
  text-align: center;
  margin-top: 25px;
}
.form-actions button {
  padding: 12px 40px;
  background: var(--blue);
  color: #fff;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}
.form-actions button:hover {
  background: var(--blue-dark);
}
</style>
</head>

<body>

<div class="navbar">
  <div class="navbar-inner">
    <div class="navbar-title">ระบบหลังบ้านอาจารย์</div>
    <div class="navbar-menu">
      <a href="index.php">หน้าหลัก</a>
    </div>
  </div>
</div>

<div class="admin-form-container">
  <div class="admin-form-box">
    <h1>➕ เพิ่มข้อสอบ</h1>

    <form method="post">

      <div class="form-group">
        <label>บทเรียน</label>
        <select id="chapterSelect" required>
          <option value="">-- เลือกบท --</option>
          <?php
          $chs = $conn->query("SELECT id, title FROM chapters ORDER BY id");
          while ($c = $chs->fetch_assoc()):
          ?>
            <option value="<?= $c['id'] ?>">
              <?= htmlspecialchars($c['title']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label>เรื่อง / หน่วย</label>
        <select name="subject_id" id="subjectSelect" required>
          <option value="">-- กรุณาเลือกบทก่อน --</option>
        </select>
      </div>

      <div class="form-group">
        <label>คำถาม</label>
        <textarea name="question" required></textarea>
      </div>

      <div class="form-group">
        <label>ตัวเลือกที่ 1</label>
        <input type="text" name="choice1" required>
      </div>

      <div class="form-group">
        <label>ตัวเลือกที่ 2</label>
        <input type="text" name="choice2" required>
      </div>

      <div class="form-group">
        <label>ตัวเลือกที่ 3</label>
        <input type="text" name="choice3" required>
      </div>

      <div class="form-group">
        <label>ตัวเลือกที่ 4</label>
        <input type="text" name="choice4" required>
      </div>

      <div class="form-group">
        <label>คำตอบที่ถูก (1–4)</label>
        <input type="number" name="correct_answer" min="1" max="4" required>
      </div>

      <div class="form-actions">
        <button type="submit">บันทึกข้อสอบ</button>
      </div>

    </form>
  </div>
</div>

<script>
document.getElementById('chapterSelect').addEventListener('change', function () {
  const chapterId = this.value;
  const subjectSelect = document.getElementById('subjectSelect');

  subjectSelect.innerHTML = '<option>กำลังโหลด...</option>';

  if (!chapterId) {
    subjectSelect.innerHTML = '<option value="">-- กรุณาเลือกบทก่อน --</option>';
    return;
  }

  fetch('get_subjects.php?chapter_id=' + chapterId)
    .then(res => res.json())
    .then(data => {
      subjectSelect.innerHTML = '<option value="">-- เลือกเรื่อง --</option>';
      data.forEach(s => {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.textContent = s.name;
        subjectSelect.appendChild(opt);
      });
    });
});
</script>

</body>
</html>