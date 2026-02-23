<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
  $_SESSION['alert'] = [
    'type' => 'error',
    'title' => 'เกิดข้อผิดพลาด',
    'text' => 'ไม่พบข้อมูลนักเรียน'
  ];
  header("Location: manage_students.php");
  exit;
}

$conn->begin_transaction();

try {

  $stmt = $conn->prepare("DELETE FROM quiz_attempts WHERE student_id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();

  if ($conn->query("SHOW TABLES LIKE 'subject_progress'")->num_rows > 0) {
    $stmt = $conn->prepare("DELETE FROM subject_progress WHERE student_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
  }

  $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();

  if ($stmt->affected_rows <= 0) {
    throw new Exception("ไม่พบข้อมูลนักเรียน");
  }

  $stmt->close();

  $conn->commit();

  $_SESSION['alert'] = [
    'type' => 'success',
    'title' => 'ลบสำเร็จ',
    'text' => 'ลบข้อมูลนักเรียนเรียบร้อยแล้ว'
  ];

} catch (Exception $e) {

  $conn->rollback();

  $_SESSION['alert'] = [
    'type' => 'error',
    'title' => 'ลบไม่สำเร็จ',
    'text' => $e->getMessage()
  ];
}

header("Location: manage_students.php");
exit;