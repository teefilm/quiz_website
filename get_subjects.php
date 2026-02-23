<?php
include '../db.php';

$chapter_id = (int)($_GET['chapter_id'] ?? 0);

$stmt = $conn->prepare("
  SELECT id, name
  FROM subjects
  WHERE chapter = ?
  ORDER BY id
");
$stmt->bind_param("i", $chapter_id);
$stmt->execute();

$res = $stmt->get_result();
$data = [];

while ($row = $res->fetch_assoc()) {
  $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);
