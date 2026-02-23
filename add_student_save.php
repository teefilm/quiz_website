
<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}


$fullname = trim($_POST['fullname'] ?? '');
$class_room = trim($_POST['class_room'] ?? '');
$department = trim($_POST['department'] ?? '');
$student_code = trim($_POST['student_code'] ?? '');

if ($fullname === "" || $class_room === "" || $department === "" || $student_code === "") {
  $_SESSION['alert'] = [
    'type' => 'error',
    'title' => 'ข้อมูลไม่ครบ',
    'message' => 'กรุณากรอกข้อมูลให้ครบทุกช่อง'
  ];
  header("Location: add_student.php");
  exit;
}

if (!preg_match('/^[0-9]{11}$/', $student_code)) {
  $_SESSION['alert'] = [
    'type' => 'error',
    'title' => 'รหัสไม่ถูกต้อง',
    'message' => 'รหัสนักเรียนต้องเป็นตัวเลข 11 หลัก'
  ];
  header("Location: add_student.php");
  exit;
}

$stmt = $conn->prepare("SELECT id FROM students WHERE student_code = ?");
$stmt->bind_param("s", $student_code);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
  $_SESSION['alert'] = [
    'type' => 'warning',
    'title' => 'ข้อมูลซ้ำ',
    'message' => 'รหัสนักเรียนนี้มีอยู่ในระบบแล้ว'
  ];
  header("Location: add_student.php");
  exit;
}
$stmt->close();

$password_hash = password_hash($student_code, PASSWORD_DEFAULT);

$stmt = $conn->prepare("
  INSERT INTO students
  (student_code, fullname, class_room, department, password)
  VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("sssss",
  $student_code,
  $fullname,
  $class_room,
  $department,
  $password_hash
);
$stmt->execute();
$stmt->close();

$_SESSION['alert'] = [
  'type' => 'success',
  'title' => 'สำเร็จ',
  'message' => 'เพิ่มนักเรียนเรียบร้อยแล้ว'
];

header("Location: index.php");
exit;