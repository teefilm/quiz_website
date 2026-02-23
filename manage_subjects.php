<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include '../db.php';

$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จัดการบทเรียน | Admin</title>
<link rel="stylesheet" href="../assets/style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.admin-container {
  max-width: 1100px;
  margin: 40px auto;
}

.admin-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}

.admin-header h1 {
  color: var(--blue);
  margin: 0;
}

.btn-add {
  background-color: var(--blue);
  color: #fff;
  padding: 10px 22px;
  border-radius: 5px;
  text-decoration: none;
  font-weight: bold;
}

.btn-add:hover {
  background-color: var(--blue-dark);
}

.table-wrap {
  background: #fff;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.admin-table {
  width: 100%;
  border-collapse: collapse;
}

.admin-table th {
  background-color: var(--blue);
  color: #fff;
  padding: 12px;
  text-align: left;
}

.admin-table td {
  padding: 12px;
  border-bottom: 1px solid #e0e0e0;
}

.admin-table tr:hover {
  background-color: #f4f6fa;
}

.actions a {
  margin-right: 12px;
  font-weight: bold;
  text-decoration: none;
  color: var(--blue);
}

.actions a:hover {
  text-decoration: underline;
}

.actions .delete {
  color: #c62828;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="navbar-inner">
    <div class="navbar-title">ระบบหลังบ้านอาจารย์</div>
    <div class="navbar-menu">
      <a href="add_subject.php">เพิ่มบทเรียน</a>
      <a href="index.php">จัดการข้อสอบ</a>
      <a href="logout.php">ออกจากระบบ</a>
    </div>
  </div>
</div>

<div class="admin-container">

  <div class="admin-header">
    <h1>จัดการบทเรียน</h1>
    <a href="add_subject.php" class="btn-add">➕ เพิ่มบทเรียน</a>
  </div>

  <div class="table-wrap">
    <table class="admin-table">
      <tr>
        <th style="width:80px;">ID</th>
        <th>ชื่อหน่วยการเรียน</th>
        <th style="width:120px;">บทที่</th>
        <th style="width:200px;">จัดการ</th>
      </tr>

      <?php
      $sql = "
        SELECT id, name, chapter
        FROM subjects
        ORDER BY chapter ASC, id ASC
      ";
      $result = $conn->query($sql);

      if ($result && $result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
      ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td>บทที่ <?= $row['chapter'] ?></td>
        <td class="actions">
          <a href="edit_subject.php?id=<?= $row['id'] ?>">แก้ไข</a>
          <a href="#" class="delete" onclick="confirmDelete(<?= $row['id'] ?>)">
            ลบ
          </a>
        </td>
      </tr>
      <?php
        endwhile;
      else:
      ?>
      <tr>
        <td colspan="4" style="text-align:center;">
          ยังไม่มีบทเรียน
        </td>
      </tr>
      <?php endif; ?>
    </table>
  </div>

</div>

<script>
function confirmDelete(id) {
  Swal.fire({
    title: 'ยืนยันการลบ?',
    text: 'บทเรียนนี้จะถูกลบออกจากระบบ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'ลบ',
    cancelButtonText: 'ยกเลิก'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = 'delete_subject.php?id=' + id;
    }
  });
}
</script>

<?php if ($status === 'success'): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'ลบสำเร็จ',
  text: 'ลบบทเรียนเรียบร้อยแล้ว',
  confirmButtonColor: '#1e90ff'
});
</script>
<?php elseif ($status === 'error'): ?>
<script>
Swal.fire({
  icon: 'error',
  title: 'เกิดข้อผิดพลาด',
  text: 'ไม่สามารถลบบทเรียนได้',
  confirmButtonColor: '#d33'
});
</script>
<?php endif; ?>

</body>
</html>