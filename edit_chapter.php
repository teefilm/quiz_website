<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include '../db.php';

$id = (int)($_GET['id'] ?? 0);

$res = $conn->query("SELECT * FROM chapters WHERE id = $id");
$chapter = $res->fetch_assoc();

if (!$chapter) {
  die("ไม่พบข้อมูล");
}

$success = false;
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);

  if ($title === '') {
    $error = true;
  } else {
    $stmt = $conn->prepare("
      UPDATE chapters
      SET title = ?
      WHERE id = ?
    ");
    $stmt->bind_param("si", $title, $id);

    if ($stmt->execute()) {
      $success = true;
    } else {
      $error = true;
    }
    $stmt->close();
  }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขเรื่อง</title>
<link rel="stylesheet" href="../assets/style.css">

<style>
.admin-container {
  max-width: 600px;
  margin: 60px auto;
}

.form-card {
  background: #ffffff;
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
  margin-top: 30px;
}

.btn-save {
  background: var(--blue);
  color: #fff;
  padding: 12px 28px;
  border-radius: 8px;
  border: none;
  font-weight: bold;
  cursor: pointer;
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
      <a href="manage_chapters.php">จัดการเรื่อง</a>
      <a href="logout.php">ออกจากระบบ</a>
    </div>
  </div>
</div>

<div class="admin-container">
  <div class="form-card">
    <h2>✏️ แก้ไขเรื่อง</h2>
    <p>ปรับปรุงชื่อเรื่องที่ต้องเรียน</p>

    <form method="post">
      <div class="form-group">
        <label>ชื่อเรื่อง</label>
        <input
          type="text"
          name="title"
          value="<?= htmlspecialchars($chapter['title']) ?>"
          required
        >
      </div>

      <div class="form-actions">
        <a href="manage_chapters.php" class="btn-cancel">← ยกเลิก</a>
        <button type="submit" class="btn-save">บันทึกการแก้ไข</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($success): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'บันทึกสำเร็จ',
  text: 'แก้ไขชื่อเรื่องเรียบร้อยแล้ว',
  confirmButtonColor: '#1e90ff'
}).then(() => {
  window.location.href = 'manage_chapters.php';
});
</script>
<?php elseif ($error): ?>
<script>
Swal.fire({
  icon: 'error',
  title: 'เกิดข้อผิดพลาด',
  text: 'ไม่สามารถบันทึกข้อมูลได้',
  confirmButtonColor: '#d33'
});
</script>
<?php endif; ?>

</body>
</html>