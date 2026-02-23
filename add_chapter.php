<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

include '../db.php';

$result = $conn->query("SELECT MAX(chapter_no) AS max_chapter FROM chapters");
$row = $result->fetch_assoc();
$next_chapter = (int)$row['max_chapter'] + 1;

$swal_error = '';
$swal_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $title = trim($_POST['title']);

  if ($title === '') {
    $swal_error = "กรุณากรอกชื่อเรื่องที่เรียน";
  } else {

    $stmt = $conn->prepare("
      INSERT INTO chapters (chapter_no, title)
      VALUES (?, ?)
    ");

    if (!$stmt) {
      die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("is", $next_chapter, $title);
    $stmt->execute();
    $stmt->close();

    $swal_success = true;
  }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มเรื่องที่เรียน | ระบบหลังบ้าน</title>

<link rel="stylesheet" href="../assets/style.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.admin-container {
  max-width: 700px;
  margin: 50px auto;
}

.form-card {
  background: #ffffff;
  padding: 35px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.form-card h1 {
  color: var(--blue);
  margin-bottom: 10px;
}

.form-card p {
  color: #666;
  margin-bottom: 25px;
}

.form-group {
  margin-bottom: 25px;
}

.form-group label {
  display: block;
  font-weight: bold;
  margin-bottom: 8px;
}

.form-group input {
  width: 100%;
  padding: 12px;
  font-size: 16px;
  border-radius: 8px;
  border: 1px solid #ccc;
}

.form-group input:focus {
  outline: none;
  border-color: var(--blue);
}

.form-actions {
  display: flex;
  justify-content: space-between;
  align-items: center;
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
      <a href="manage_chapters.php">จัดการเรื่องที่เรียน</a>
      <a href="index.php">กลับหน้าหลัก</a>
    </div>
  </div>
</div>

<div class="admin-container">

  <div class="form-card">
    <h1>➕ เพิ่มเรื่องที่เรียน</h1>
    <p>ระบบจะสร้างบทถัดไปให้อัตโนมัติ (บทที่ <?= $next_chapter ?>)</p>

    <form method="post" id="chapterForm">
      <div class="form-group">
        <label>ชื่อเรื่องที่เรียน</label>
        <input
          type="text"
          name="title"
          placeholder="เช่น ความปลอดภัยและเทคโนโลยีสมัยใหม่"
          required>
      </div>

      <div class="form-actions">
        <a href="manage_chapters.php" class="btn-back">← กลับ</a>
        <button type="submit" class="btn btn-save">
          บันทึกบทที่ <?= $next_chapter ?>
        </button>
      </div>
    </form>
  </div>

</div>

<script>
<?php if ($swal_error): ?>
Swal.fire({
  icon: 'error',
  title: 'ข้อมูลไม่ครบ',
  text: '<?= $swal_error ?>',
  confirmButtonText: 'ตกลง'
});
<?php endif; ?>

<?php if ($swal_success): ?>
Swal.fire({
  icon: 'success',
  title: 'บันทึกสำเร็จ',
  text: 'เพิ่มเรื่องที่เรียนเรียบร้อยแล้ว',
  confirmButtonText: 'ไปหน้าจัดการ'
}).then(() => {
  window.location.href = 'manage_chapters.php';
});
<?php endif; ?>
</script>

</body>
</html>