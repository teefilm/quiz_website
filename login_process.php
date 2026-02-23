<?php
session_start();
include 'db.php';

$student_code = trim($_POST['student_code'] ?? '');
$password     = trim($_POST['password'] ?? '');

if ($student_code === "" || $password === "") {
  die("กรุณากรอกชื่อผู้ใช้และรหัสผ่าน");
}

if (!preg_match('/^[0-9]{11}$/', $student_code)) {
  die("รหัสนักเรียนต้องเป็นตัวเลข 11 หลัก");
}

$stmt = $conn->prepare("
  SELECT id, fullname, class_room, password
  FROM students
  WHERE student_code = ?
");
if (!$stmt) {
  die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $student_code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  die("❌ ไม่พบรหัสนักเรียนนี้ในระบบ");
}

$student = $result->fetch_assoc();
$stmt->close();

if (!password_verify($password, $student['password'])) {
  die("❌ รหัสผ่านไม่ถูกต้อง");
}

$_SESSION['student_id']   = (int)$student['id'];
$_SESSION['student_name'] = $student['fullname'];
$_SESSION['class_room']   = $student['class_room'];

$log = $conn->prepare("
  INSERT INTO login_logs (student_id)
  VALUES (?)
");
$log->bind_param("i", $_SESSION['student_id']);
$log->execute();
$log->close();

header("Location: index.php");
exit;
