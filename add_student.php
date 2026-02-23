
<?php
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มนักเรียน | ระบบหลังบ้านอาจารย์</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<?php include 'alert.php'; ?> 

<div class="navbar">
  <div class="navbar-inner">
    <div class="navbar-title">ระบบหลังบ้านอาจารย์</div>
    <div class="navbar-menu">
      <a href="index.php">กลับหลังบ้าน</a>
      <a href="logout.php">ออกจากระบบ</a>
    </div>
  </div>
</div>

<div class="form-container">
  <h1>➕ เพิ่มนักเรียน</h1>

  <form action="add_student_save.php" method="post">

    <div class="form-group">
      <label>ชื่อ - นามสกุล</label>
      <input type="text" name="fullname" 
      placeholder="นายสมชาย ใจดี"required>
    </div>

    <div class="form-group">
      <label>ชั้น / ห้อง</label>
      <input type="text" name="class_room" 
      placeholder="เช่น ปวช.1/1"required>
    </div>

    <div class="form-group">
      <label>แผนกวิชา</label>
      <input type="text" name="department" 
      placeholder="เช่น เทคโนโลียีสารสนเทศ"required>
    </div>

    <div class="form-group">
      <label>รหัสนักเรียน (11 หลัก)</label>
      <input type="text" name="student_code" maxlength="11" 
      placeholder="🔐 รหัสผ่านเริ่มต้นจะใช้เป็นรหัสนักเรียน"required>
    </div>

    <div class="form-actions">
      <a href="manage_students.php" class="btn btn-secondary">← กลับ</a>
      <button type="submit" class="btn btn-primary">💾 บันทึก</button>
    </div>

  </form>
</div>

</body>
</html>

<style>
.form-container {
  max-width: 600px;
  margin: 50px auto;
  background: #fff;
  padding: 40px;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.form-container h1 {
  margin-bottom: 25px;
  color: var(--blue);
  text-align: center;
}

.form-group {
  margin-bottom: 18px;
}

.form-group label {
  display: block;
  margin-bottom: 6px;
  font-weight: bold;
}

.form-group input {
  width: 100%;
  padding: 12px;
  border-radius: 8px;
  border: 1px solid #ccc;
  font-size: 15px;
}

.form-group input:focus {
  outline: none;
  border-color: var(--blue);
  box-shadow: 0 0 0 2px rgba(30,136,229,0.15);
}

.form-note {
  font-size: 14px;
  color: #666;
  margin-top: -10px;
}

.form-actions {
  margin-top: 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.form-actions .btn {
  padding: 12px 20px;
  font-size: 15px;
}
</style>