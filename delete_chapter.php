<?php
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

include '../db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header("Location: manage_chapters.php?status=error");
  exit;
}

$chapter_id = (int)$_GET['id'];

$stmt = $conn->prepare("
  DELETE FROM chapters
  WHERE id = ?
");

if (!$stmt) {
  header("Location: manage_chapters.php?status=error");
  exit;
}

$stmt->bind_param("i", $chapter_id);

if ($stmt->execute()) {
  $stmt->close();
  header("Location: manage_chapters.php?status=success");
  exit;
} else {
  $stmt->close();
  header("Location: manage_chapters.php?status=error");
  exit;
}