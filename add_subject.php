<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

include '../db.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $name        = trim($_POST['name']);
  $description = trim($_POST['description']);
  $video_url   = trim($_POST['video_url']);
  $chapter_id  = intval($_POST['chapter']);

  if ($name === "" || $chapter_id === 0) {
    $error = "กรุณากรอกข้อมูลให้ครบ";
  } else {

    $stmt = $conn->prepare("
      INSERT INTO subjects (name, description, video_url, chapter)
      VALUES (?, ?, ?, ?)
    ");

    if (!$stmt) {
      $error = "เกิดข้อผิดพลาดในการเตรียมคำสั่ง";
    } else {

      $stmt->bind_param(
        "sssi",
        $name,
        $description,
        $video_url,
        $chapter_id
      );

      if ($stmt->execute()) {
        $success = "เพิ่มหน่วยการเรียนเรียบร้อยแล้ว";
      } else {
        $error = "เพิ่มข้อมูลไม่สำเร็จ";
      }

      $stmt->close();
    }
  }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มหน่วยการเรียน | ระบบหลังบ้าน</title>

<link rel="stylesheet" href="../assets/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.admin-container {
  max-width: 720px;
  margin: 50px auto;
}

.form-card {
  background: #ffffff;
  padding: 35px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.form-card h2 {
  color: var(--blue);
  margin-bottom: 10px;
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
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 12px;
  font-size: 16px;
  border-radius: 8px;
  border: 1px solid #ccc;
}

.form-group textarea {
  resize: vertical;
  min-height: 120px;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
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
  text-decoration: none;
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

.btn-back {
  color: var(--blue);
  font-weight: bold;
  text-decoration: none;
}

.alert-error {
  background: #ffe6e6;
  color: #b30000;
  padding: 12px;
  border-radius: 6px;
  margin-bottom: 20px;
}

.alert-success {
  background: #e6ffed;
  color: #1e7e34;
  padding: 12px;
  border-radius: 6px;
  margin-bottom: 20px;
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
    <h2>📘 เพิ่มหน่วยการเรียน</h2>
    <p>กำหนดหน่วยการเรียน คำอธิบาย และสื่อการสอน</p>

    <?php if ($error): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post">

      <div class="form-group">
        <label>ชื่อหน่วยการเรียน</label>
        <input
          type="text"
          name="name"
          placeholder="เช่น ระบบเครือข่ายคอมพิวเตอร์"
          required>
      </div>

      <div class="form-group">
        <label>คำอธิบายบทเรียน</label>
        <textarea
          name="description"
          placeholder="อธิบายเนื้อหาที่นักเรียนจะได้เรียนรู้"></textarea>
      </div>

      <div class="form-group">
        <label>URL วิดีโอ / สื่อการสอน</label>
        <input
          type="text"
          name="video_url"
          placeholder="https://www.youtube.com/watch?v=xxxxxx">
      </div>

      <div class="form-group">
        <label>เลือกเรื่องที่เรียน</label>
        <select name="chapter" required>
          <option value="">-- เลือกบทเรียน --</option>
          <?php
          $chapters = $conn->query("
            SELECT id, title
            FROM chapters
            ORDER BY chapter_no ASC
          ");
          while ($c = $chapters->fetch_assoc()):
          ?>
            <option value="<?= $c['id'] ?>">
              <?= htmlspecialchars($c['title']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-actions">
        <a href="index.php" class="btn-back">← กลับ</a>
        <button type="submit" class="btn btn-save">บันทึกหน่วยการเรียน</button>
      </div>

    </form>
  </div>

</div>

<?php if ($success): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'สำเร็จ',
  text: '<?= addslashes($success) ?>',
  confirmButtonColor: '#1e90ff'
});
</script>
<?php endif; ?>

<?php if ($error): ?>
<script>
Swal.fire({
  icon: 'error',
  title: 'เกิดข้อผิดพลาด',
  text: '<?= addslashes($error) ?>',
  confirmButtonColor: '#d33'
});
</script>
<?php endif; ?>

</body>
</html>