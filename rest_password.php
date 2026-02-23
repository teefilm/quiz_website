<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$id = intval($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT student_code FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
  die("ไม่พบข้อมูล");
}

$new_pass = password_hash($student['student_code'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE students SET password = ? WHERE id = ?");
$stmt->bind_param("si", $new_pass, $id);
$stmt->execute();
$stmt->close();
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
  icon: 'success',
  title: 'รีเซ็ตรหัสผ่านแล้ว',
  text: 'รหัสผ่านถูกตั้งกลับเป็นรหัสนักเรียน',
}).then(() => {
  window.location = 'students_list.php';
});
</script>
