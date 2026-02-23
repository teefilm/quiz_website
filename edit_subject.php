<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

include '../db.php';

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM subjects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$subject = $stmt->get_result()->fetch_assoc();

if (!$subject) {
  die("ไม่พบข้อมูลหน่วยการเรียน");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $chapter = intval($_POST['chapter']);
  $video_url = trim($_POST['video_url']);

  $stmt = $conn->prepare("
    UPDATE subjects
    SET name = ?, chapter = ?, video_url = ?
    WHERE id = ?
  ");
  $stmt->bind_param("sisi", $name, $chapter, $video_url, $id);
  $stmt->execute();

  $_SESSION['swal_success'] = true;

  header("Location: edit_subject.php?id=" . $id);
  exit;
}

$chapters = $conn->query("
  SELECT id, title
  FROM chapters
  ORDER BY chapter_no ASC
");
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขหน่วยการเรียน</title>
<link rel="stylesheet" href="../assets/style.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.admin-container {
  max-width: 700px;
  margin: 60px auto;
}

.form-card {
  background: #fff;
  padding: 35px;
  border-radius: 14px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

.form-card h2 {
  margin-bottom: 10px;
  color: var(--blue);
}

.form-card p {
  color: #666;
  margin-bottom: 25px;
}

.form-group {
  margin-bottom: 22px;
}

.form-group label {
  display: block;
  font-weight: bold;
  margin-bottom: 8px;
}

.form-group input,
.form-group select {
  width: 100%;
  padding: 12px;
  font-size: 16px;
  border-radius: 8px;
  border: 1px solid #ccc;
}

.form-group input:focus,
.form-group select:focus {
  outline: none;
  border-color: var(--blue);
}

.form-actions {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 30px;
}

.btn {
  padding: 12px 28px;
  border-radius: 8px;
  font-weight: bold;
  border: none;
  cursor: pointer;
}

.btn-save {
  background: var(--blue);
  color: #fff;
}

.btn-save:hover {
  background: var(--blue-dark);
}

.btn-cancel {
  color: #555;
  text-decoration: none;
  font-weight: bold;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="navbar-inner">
    <div class="navbar-title">ระบบหลังบ้านอาจารย์</div>
    <div class="navbar-menu">
      <a href="index.php">กลับหน้าหลัก</a>
    </div>
  </div>
</div>

<div class="admin-container">

  <div class="form-card">
    <h2>✏️ แก้ไขหน่วยการเรียน</h2>
    <p>แก้ไขชื่อหน่วยการเรียน เลือกบทเรียน และกำหนดคลิปก่อนทำแบบทดสอบ</p>

    <form method="post">

      <div class="form-group">
        <label>ชื่อหน่วยการเรียน</label>
        <input
          type="text"
          name="name"
          value="<?= htmlspecialchars($subject['name']) ?>"
          required
        >
      </div>

      <div class="form-group">
        <label>URL คลิปวิดีโอ (ดูให้จบก่อนทำแบบทดสอบ)</label>
        <input
          type="url"
          name="video_url"
          placeholder="https://www.youtube.com/watch?v=xxxx"
          value="<?= htmlspecialchars($subject['video_url'] ?? '') ?>"
        >
      </div>

      <div class="form-group">
        <label>บทเรียน</label>
        <select name="chapter" required>
          <?php while ($c = $chapters->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>"
              <?= $c['id'] == $subject['chapter'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['title']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-actions">
        <a href="index.php" class="btn-cancel">← ยกเลิก</a>
        <button type="submit" class="btn btn-save">บันทึกการแก้ไข</button>
      </div>

    </form>
  </div>

</div>

<?php if (!empty($_SESSION['swal_success'])): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'บันทึกสำเร็จ',
  text: 'แก้ไขหน่วยการเรียนเรียบร้อยแล้ว',
  confirmButtonColor: '#1976d2'
});
</script>
<?php unset($_SESSION['swal_success']); endif; ?>

</body>
</html>