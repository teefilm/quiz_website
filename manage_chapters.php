<?php
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

include '../db.php';

$chapters = $conn->query("
  SELECT id, chapter_no, title
  FROM chapters
  ORDER BY chapter_no ASC
");

$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จัดการเรื่อง | ระบบหลังบ้าน</title>
<link rel="stylesheet" href="../assets/style.css">

<style>
.table-wrap {
  overflow-x: auto;
}

.admin-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
}

.admin-table th,
.admin-table td {
  padding: 12px 14px;
  border-bottom: 1px solid #e0e0e0;
}

.admin-table th {
  background: #1e90ff;
  color: #fff;
  text-align: center;
}

.admin-table tr:nth-child(even) {
  background: #f9f9f9;
}

.admin-table tr:hover {
  background: #eef6ff;
}

.admin-table td {
  vertical-align: middle;
}

.action-btns {
  display: flex;
  justify-content: center;
  gap: 10px;
}

.action-btns a {
  min-width: 80px;
  text-align: center;
}

.page-title {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
}

.page-title h1 {
  margin: 0;
}
</style>
</head>

<body>

<div class="navbar">
  <div class="navbar-inner">
    <div class="navbar-title">ระบบหลังบ้านอาจารย์</div>
    <div class="navbar-menu">
      <a href="add_chapter.php" class="btn">➕ เพิ่มเรื่อง</a>
      <a href="index.php">หน้าหลัก</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="page-title">
    <h1>เรื่องที่ต้องเรียน</h1>
  </div>

  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th width="80">บทที่</th>
          <th>ชื่อเรื่อง</th>
          <th width="200">จัดการ</th>
        </tr>
      </thead>
      <tbody>

        <?php if ($chapters && $chapters->num_rows > 0): ?>
          <?php while ($c = $chapters->fetch_assoc()): ?>
            <tr>
              <td align="center"><?= (int)$c['chapter_no'] ?></td>
              <td><?= htmlspecialchars($c['title']) ?></td>
              <td align="center" class="action-btns">
                <a href="edit_chapter.php?id=<?= (int)$c['id'] ?>" class="btn">
                  ✏️ แก้ไข
                </a>
                <a
                  href="#"
                  class="btn"
                  onclick="confirmDelete(<?= (int)$c['id'] ?>)"
                >
                  🗑 ลบ
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="3" align="center" style="padding:20px;color:#888;">
              ยังไม่มีข้อมูลเรื่อง
            </td>
          </tr>
        <?php endif; ?>

      </tbody>
    </table>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmDelete(id) {
  Swal.fire({
    title: 'ยืนยันการลบ?',
    text: 'เรื่องนี้จะถูกลบออกจากระบบ',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'ลบ',
    cancelButtonText: 'ยกเลิก'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = 'delete_chapter.php?id=' + id;
    }
  });
}
</script>

<?php if ($status === 'success'): ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'ลบสำเร็จ',
  text: 'ลบเรื่องเรียบร้อยแล้ว',
  confirmButtonColor: '#1e90ff'
});
</script>
<?php elseif ($status === 'error'): ?>
<script>
Swal.fire({
  icon: 'error',
  title: 'เกิดข้อผิดพลาด',
  text: 'ไม่สามารถลบข้อมูลได้',
  confirmButtonColor: '#d33'
});
</script>
<?php endif; ?>

</body>
</html>