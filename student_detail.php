
<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$student_id = (int)($_GET['id'] ?? 0);
if ($student_id <= 0) {
  die("ไม่พบนักเรียน");
}

$stmt = $conn->prepare("
  SELECT fullname, class_room, department
  FROM students
  WHERE id = ?
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

$stmt = $conn->prepare("
  SELECT qa.*, s.name AS subject_name
  FROM quiz_attempts qa
  LEFT JOIN subjects s ON qa.subject_id = s.id
  WHERE qa.student_id = ?
  ORDER BY qa.created_at DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$res = $stmt->get_result();
$stmt->close();

$pre_tests = [];
$post_tests = [];

while ($row = $res->fetch_assoc()) {
  ($row['quiz_type'] === 'pre')
    ? $pre_tests[] = $row
    : $post_tests[] = $row;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สถิติการทำแบบทดสอบของนักเรียน</title>
<link rel="stylesheet" href="../assets/style.css">

<style>
.badge {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: bold;
}
.badge-pre { background:#e5e7eb; color:#374151; }
.badge-post { background:#dbeafe; color:#1e40af; }

.note {
  font-size: 13px;
  color: #555;
  margin-bottom: 12px;
}

.divider {
  height: 1px;
  background: #e5e7eb;
  margin: 30px 0;
}

.table-wrap {
  background:#fff;
  padding:20px;
  border-radius:10px;
}
.admin-table {
  width:100%;
  border-collapse:collapse;
}
.admin-table th {
  background:var(--blue);
  color:#fff;
  padding:10px;
}
.admin-table td {
  padding:10px;
  border-bottom:1px solid #e5e7eb;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="navbar-inner">
    <div class="navbar-title">สถิติการทำแบบทดสอบรายบุคคล</div>
    <div class="navbar-menu">
      <a href="index.php">กลับหลังบ้าน</a>
      <a href="logout.php">ออกจากระบบ</a>
    </div>
  </div>
</div>

<div class="container">

  <h1><?= htmlspecialchars($student['fullname']) ?></h1>
  <p>
    ห้องเรียน: <?= htmlspecialchars($student['class_room']) ?> |
    แผนกวิชา: <?= htmlspecialchars($student['department']) ?>
  </p>

  <h3>
    📘 ผลการทดสอบก่อนเรียน
    <span class="badge badge-pre">Pre-test</span>
  </h3>

  <p class="note">
    ใช้เพื่อประเมินความรู้พื้นฐานก่อนเริ่มเรียน
    (ไม่ใช้ตัดสินผ่านรายวิชา)
  </p>

  <div class="table-wrap">
    <table class="admin-table">
      <tr>
        <th>หน่วยการเรียน</th>
        <th width="120">คะแนน</th>
        <th width="160">วันที่ทำ</th>
      </tr>

      <?php if ($pre_tests): foreach ($pre_tests as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['subject_name']) ?></td>
        <td><?= $r['score'] ?> / <?= $r['total'] ?></td>
        <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
      </tr>
      <?php endforeach; else: ?>
      <tr>
        <td colspan="3" style="text-align:center;color:#666;">
          ยังไม่มีข้อมูลการทดสอบก่อนเรียน
        </td>
      </tr>
      <?php endif; ?>
    </table>
  </div>

  <div class="divider"></div>

  <h3>
    📗 ผลการทดสอบหลังเรียน
    <span class="badge badge-post">Post-test</span>
  </h3>

  <p class="note">
    ใช้ผลคะแนนนี้ในการประเมินผลการเรียน
    (ผ่านเมื่อได้คะแนนตั้งแต่ 7 คะแนนขึ้นไป)
  </p>

  <div class="table-wrap">
    <table class="admin-table">
      <tr>
        <th>หน่วยการเรียน</th>
        <th width="120">คะแนน</th>
        <th width="120">สถานะ</th>
        <th width="160">วันที่ทำ</th>
      </tr>

      <?php if ($post_tests): foreach ($post_tests as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['subject_name']) ?></td>
        <td><?= $r['score'] ?> / <?= $r['total'] ?></td>
        <td>
          <?= $r['score'] >= 7
            ? '<span style="color:green;font-weight:bold;">ผ่าน</span>'
            : '<span style="color:red;font-weight:bold;">ไม่ผ่าน</span>' ?>
        </td>
        <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
      </tr>
      <?php endforeach; else: ?>
      <tr>
        <td colspan="4" style="text-align:center;color:#666;">
          ยังไม่มีข้อมูลการทดสอบหลังเรียน
        </td>
      </tr>
      <?php endif; ?>
    </table>
  </div>

</div>

</body>
</html>