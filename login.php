<?php
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');

  if ($username === 'admin' && $password === '1234') {

    $_SESSION['admin'] = true;
    $_SESSION['admin_username'] = $username;

    header("Location: index.php");
    exit;

  } else {
    $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
  }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>เข้าสู่ระบบอาจารย์</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="login-wrapper">
  <div class="login-container">

    <h1>ระบบหลังบ้านอาจารย์</h1>
    <p class="login-desc">
      สำหรับจัดการนักเรียน บทเรียน และข้อสอบ
    </p>

    <?php if ($error): ?>
      <p style="color:red;text-align:center;margin-bottom:15px;">
        <?= htmlspecialchars($error) ?>
      </p>
    <?php endif; ?>

    <form method="post" class="login-box">

      <label>ชื่อผู้ใช้</label>
      <input
        type="text"
        name="username"
        placeholder="กรอกชื่อผู้ใช้อาจารย์"
        required
      >

      <label>รหัสผ่าน</label>
      <input
        type="password"
        name="password"
        placeholder="กรอกรหัสผ่าน"
        required
      >

      <button type="submit">เข้าสู่ระบบ</button>
    </form>

    <p style="margin-top:15px;color:#666;font-size:14px;text-align:center;">
      © ระบบแบบทดสอบวัดความรู้ออนไลน์ 
    </p>

  </div>
</div>

</body>
</html>
