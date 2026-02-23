
<?php
session_start();
if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เปลี่ยนรหัสผ่าน | นักเรียน</title>
<link rel="stylesheet" href="assets/style.css">

<style>
.form-container {
  max-width: 420px;
  margin: 60px auto;
  background: #fff;
  padding: 35px;
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.form-container h1 {
  text-align: center;
  margin-bottom: 20px;
}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  font-weight: bold;
  margin-bottom: 6px;
}

.form-group input {
  width: 100%;
  padding: 12px;
  border-radius: 8px;
  border: 1px solid #ccc;
}

.form-actions {
  margin-top: 25px;
  text-align: center;
}
</style>
</head>

<body>

<div class="form-container">
  <h1>🔐 เปลี่ยนรหัสผ่าน</h1>

  <form method="post" action="student_change_password_save.php">

    <div class="form-group">
      <label>รหัสผ่านเดิม</label>
      <input type="password" name="old_password" required>
    </div>

    <div class="form-group">
      <label>รหัสผ่านใหม่</label>
      <input type="password" name="new_password" required>
    </div>

    <div class="form-group">
      <label>ยืนยันรหัสผ่านใหม่</label>
      <input type="password" name="confirm_password" required>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn">💾 บันทึก</button>
      <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
    </div>

  </form>
</div>

</body>
</html>