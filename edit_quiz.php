<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include '../db.php';

$id = (int)$_GET['id'];

$quiz = $conn->query("SELECT * FROM quizzes WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $stmt = $conn->prepare("
    UPDATE quizzes SET
    question=?, choice1=?, choice2=?, choice3=?, choice4=?, correct_answer=?
    WHERE id=?
  ");

  $stmt->bind_param(
    "sssssii",
    $_POST['question'],
    $_POST['choice1'],
    $_POST['choice2'],
    $_POST['choice3'],
    $_POST['choice4'],
    $_POST['correct_answer'],
    $id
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
<title>แก้ไขข้อสอบ | Admin</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
.admin-form-container {
  max-width: 800px;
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
  color: var(--blue);
  margin-bottom: 25px;
}

.form-group {
  margin-bottom: 18px;
}

.form-group label {
  display: block;
  font-weight: bold;
  margin-bottom: 6px;
  color: #333;
}

.form-group input,
.form-group textarea {
  width: 100%;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 15px;
}

.form-group textarea {
  min-height: 120px;
  resize: vertical;
}

.form-actions {
  text-align: center;
  margin-top: 30px;
}

.form-actions button {
  padding: 12px 35px;
  font-size: 16px;
  background-color: var(--blue);
  color: #fff;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.form-actions button:hover {
  background-color: var(--blue-dark);
}

.back-link {
  display: block;
  text-align: center;
  margin-top: 20px;
  color: var(--blue);
  text-decoration: none;
}

.back-link:hover {
  text-decoration: underline;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="navbar-inner">
    <div class="navbar-title">ระบบหลังบ้านอาจารย์</div>
    <div class="navbar-menu">
      <a href="index.php">จัดการข้อสอบ</a>
      <a href="logout.php">ออกจากระบบ</a>
    </div>
  </div>
</div>

<div class="admin-form-container">
  <div class="admin-form-box">
    <h1>แก้ไขข้อสอบ</h1>

    <form method="post">

      <div class="form-group">
        <label>คำถาม</label>
        <textarea name="question" required>
<?= htmlspecialchars($quiz['question']) ?>
        </textarea>
      </div>

      <div class="form-group">
        <label>ตัวเลือกที่ 1</label>
        <input type="text" name="choice1"
               value="<?= htmlspecialchars($quiz['choice1']) ?>" required>
      </div>

      <div class="form-group">
        <label>ตัวเลือกที่ 2</label>
        <input type="text" name="choice2"
               value="<?= htmlspecialchars($quiz['choice2']) ?>" required>
      </div>

      <div class="form-group">
        <label>ตัวเลือกที่ 3</label>
        <input type="text" name="choice3"
               value="<?= htmlspecialchars($quiz['choice3']) ?>" required>
      </div>

      <div class="form-group">
        <label>ตัวเลือกที่ 4</label>
        <input type="text" name="choice4"
               value="<?= htmlspecialchars($quiz['choice4']) ?>" required>
      </div>

      <div class="form-group">
        <label>คำตอบที่ถูก (1–4)</label>
        <input type="number" name="correct_answer"
               value="<?= $quiz['correct_answer'] ?>"
               min="1" max="4" required>
      </div>

      <div class="form-actions">
        <button type="submit">บันทึกการแก้ไข</button>
      </div>

    </form>

    <a href="index.php" class="back-link">← กลับหน้าจัดการข้อสอบ</a>
  </div>
</div>

</body>
</html>
