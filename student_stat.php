<?php
session_start();
include '../db.php';
if (!isset($_SESSION['admin'])) exit;

$id = intval($_GET['id']);

$result = $conn->query("
  SELECT exam_title, score, total, created_at
  FROM exam_results
  WHERE student_id = $id
");
?>
<h2>📊 สถิติการทำแบบทดสอบ</h2>

<table class="table">
<tr>
  <th>แบบทดสอบ</th>
  <th>คะแนน</th>
  <th>วันที่</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= htmlspecialchars($row['exam_title']) ?></td>
  <td><?= $row['score'] ?>/<?= $row['total'] ?></td>
  <td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>