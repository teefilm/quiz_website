<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit;
}

$student_id = (int)$_SESSION['student_id'];
$old = $_POST['old_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

$error = "";

if ($old === '' || $new === '' || $confirm === '') {
  $error = "กรุณากรอกข้อมูลให้ครบ";
} elseif (strlen($new) < 6) {
  $error = "รหัสผ่านใหม่ต้องอย่างน้อย 6 ตัวอักษร";
} elseif ($new !== $confirm) {
  $error = "รหัสผ่านใหม่ไม่ตรงกัน";
}

if ($error === "") {
  $stmt = $conn->prepare("SELECT password FROM students WHERE id = ?");
  $stmt->bind_param("i", $student_id);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  $stmt->close();

  if (!$row || !password_verify($old, $row['password'])) {
    $error = "รหัสผ่านเดิมไม่ถูกต้อง";
  }
}

if ($error === "") {
  $hash = password_hash($new, PASSWORD_DEFAULT);
  $stmt = $conn->prepare("UPDATE students SET password = ? WHERE id = ?");
  $stmt->bind_param("si", $hash, $student_id);
  $stmt->execute();
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เปลี่ยนรหัสผ่าน</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
<?php if ($error): ?>
Swal.fire({
  icon: 'error',
  title: 'เกิดข้อผิดพลาด',
  text: '<?= $error ?>'
}).then(() => {
  window.history.back();
});
<?php else: ?>
Swal.fire({
  icon: 'success',
  title: 'สำเร็จ',
  text: 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว'
}).then(() => {
  window.location.href = 'index.php';
});
<?php endif; ?>
</script>

</body>
</html>