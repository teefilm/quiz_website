<?php
session_start();
include '../db.php';
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$result = $conn->query("SELECT * FROM students ORDER BY class_room, fullname");
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายชื่อนักเรียน</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
<h1>📄 รายชื่อนักเรียน</h1>

<table class="table">
<thead>
<tr>
  <th>รหัส</th>
  <th>ชื่อ-นามสกุล</th>
  <th>ห้อง</th>
  <th>แผนก</th>
  <th>จัดการ</th>
</tr>
</thead>
<tbody>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= htmlspecialchars($row['student_code']) ?></td>
  <td><?= htmlspecialchars($row['fullname']) ?></td>
  <td><?= htmlspecialchars($row['class_room']) ?></td>
  <td><?= htmlspecialchars($row['department']) ?></td>
  <td>
    <a href="edit_student.php?id=<?= $row['id'] ?>" class="btn btn-warning">✏️ แก้ไข</a>
    <a href="reset_password.php?id=<?= $row['id'] ?>" class="btn btn-danger">🔄 รีเซ็ต</a>
  </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

</body>
</html>