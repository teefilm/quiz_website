<?php
session_start();
include '../db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$sql = "
  SELECT
    s.id,
    s.student_code,
    s.fullname,
    s.class_room,
    s.department,
    COUNT(q.id) AS total_attempts,
    IFNULL(AVG(q.score/q.total)*100, 0) AS avg_score
  FROM students s
  LEFT JOIN quiz_attempts q ON s.id = q.student_id
  GROUP BY s.id
  ORDER BY s.class_room, s.fullname
";
$students = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จัดการนักเรียน | ระบบหลังบ้าน</title>
<link rel="stylesheet" href="../assets/style.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.admin-container {
  max-width: 1200px;
  margin: 40px auto;
}

.admin-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}

.admin-header h1 {
  margin: 0;
  color: var(--blue);
}

.table-wrap {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.admin-table {
  width: 100%;
  border-collapse: collapse;
}

.admin-table th {
  background: var(--blue);
  color: #fff;
  padding: 12px;
  text-align: left;
}

.admin-table td {
  padding: 12px;
  border-bottom: 1px solid #eee;
  vertical-align: top;
}

.admin-table tr:hover {
  background: #f6f8fc;
}

.badge {
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 13px;
  font-weight: bold;
}

.badge-green { background: #e8f5e9; color: #2e7d32; }
.badge-blue  { background: #e3f2fd; color: #1565c0; }
.badge-gray  { background: #eeeeee; color: #555; }

.action-btn a {
  display: block;
  margin-bottom: 6px;
  text-decoration: none;
  font-weight: bold;
  color: var(--blue);
}

.action-btn a.delete {
  color: #d32f2f;
}
</style>
</head>

<body>

<?php include 'alert.php'; ?>

<div class="navbar">
  <div class="navbar-inner">
    <div class="navbar-title">ระบบหลังบ้านอาจารย์</div>
    <div class="navbar-menu">
      <a href="index.php">กลับหน้าหลัก</a>
    </div>
  </div>
</div>

<div class="admin-container">

  <div class="admin-header">
    <h1>🎓 จัดการนักเรียน</h1>
    <a href="add_student.php" class="btn btn-success">
      ➕ เพิ่มนักเรียน
    </a>
  </div>

  <div class="table-wrap">
    <table class="admin-table">
      <tr>
        <th width="40">#</th>
        <th>รหัสนักเรียน</th>
        <th>ชื่อ - นามสกุล</th>
        <th>ห้อง</th>
        <th>แผนก</th>
        <th width="120">จำนวนครั้งทำ</th>
        <th width="140">คะแนนเฉลี่ย</th>
        <th width="160">จัดการ</th>
      </tr>

<?php
if ($students && $students->num_rows > 0):
  $i = 1;
  while ($s = $students->fetch_assoc()):
?>
<tr>
  <td><?= $i++ ?></td>
  <td><?= htmlspecialchars($s['student_code']) ?></td>
  <td><?= htmlspecialchars($s['fullname']) ?></td>
  <td><?= htmlspecialchars($s['class_room']) ?></td>
  <td><?= htmlspecialchars($s['department']) ?></td>
  <td>
    <span class="badge badge-blue">
      <?= (int)$s['total_attempts'] ?> ครั้ง
    </span>
  </td>
  <td>
    <?php if ($s['total_attempts'] > 0): ?>
      <span class="badge badge-green">
        <?= number_format($s['avg_score'], 1) ?>%
      </span>
    <?php else: ?>
      <span class="badge badge-gray">ยังไม่ทำ</span>
    <?php endif; ?>
  </td>
  <td class="action-btn">

    <a href="student_detail.php?id=<?= $s['id'] ?>">
      📊 ดูสถิติ
    </a>

    <a href="#" onclick="resetPassword(<?= $s['id'] ?>)">
      🔑 รีเซ็ตรหัสผ่าน
    </a>

    <a href="#" class="delete" onclick="deleteStudent(<?= $s['id'] ?>)">
      🗑️ ลบนักเรียน
    </a>

  </td>
</tr>
<?php endwhile; else: ?>
<tr>
  <td colspan="8" style="text-align:center;">
    ยังไม่มีข้อมูลนักเรียน
  </td>
</tr>
<?php endif; ?>
    </table>
  </div>
</div>

<script>
function resetPassword(id) {
  Swal.fire({
    icon: 'warning',
    title: 'รีเซ็ตรหัสผ่าน?',
    text: 'รหัสผ่านจะถูกตั้งเป็นรหัสนักเรียน',
    showCancelButton: true,
    confirmButtonText: 'รีเซ็ต',
    cancelButtonText: 'ยกเลิก'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location = 'reset_password.php?id=' + id;
    }
  });
}

function deleteStudent(id) {
  Swal.fire({
    icon: 'error',
    title: 'ยืนยันการลบ',
    text: 'ข้อมูลนักเรียนและสถิติจะถูกลบถาวร',
    showCancelButton: true,
    confirmButtonText: 'ลบ',
    cancelButtonText: 'ยกเลิก',
    confirmButtonColor: '#d32f2f'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location = 'delete_student.php?id=' + id;
    }
  });
}
</script>

</body>
</html>