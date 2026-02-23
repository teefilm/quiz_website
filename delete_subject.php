<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

include '../db.php';

$id = intval($_GET['id'] ?? 0);

$check = $conn->query("
  SELECT COUNT(*) AS total FROM quizzes WHERE subject_id = $id
")->fetch_assoc();

if ($check['total'] > 0) {
  die("ไม่สามารถลบได้ เนื่องจากมีข้อสอบใช้งานอยู่");
}

$conn->query("DELETE FROM subjects WHERE id = $id");

header("Location: index.php");
exit;
