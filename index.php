<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include '../db.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ระบบหลังบ้านอาจารย์</title>

<link rel="stylesheet" href="../assets/style.css">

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
  color: var(--blue);
  margin: 0;
}

.admin-buttons a {
  margin-left: 8px;
}

.table-wrap {
  background: #fff;
  border-radius: 8px;
  padding: 20px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  margin-bottom: 40px;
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
  border-bottom: 1px solid #e0e0e0;
}

.admin-table tr:hover {
  background: #f4f6fa;
}

.admin-actions a {
  margin-right: 10px;
  color: var(--blue);
  font-weight: bold;
  text-decoration: none;
}

.btn {
  display: inline-block;
  padding: 10px 16px;
  border-radius: 6px;
  font-weight: bold;
  text-decoration: none;
}

.btn-primary { background: var(--blue); color: #fff; }
.btn-secondary { background: #6c757d; color: #fff; }
.btn-success { background: #28a745; color: #fff; }

.btn-primary:hover { background: var(--blue-dark); }
.btn-secondary:hover { background: #5a6268; }
.btn-success:hover { background: #218838; }
</style>
</head>

<body>

<div class="navbar">
  <div class="navbar-inner">
    <div class="navbar-title">ระบบหลังบ้านอาจารย์</div>
    <div class="navbar-menu">
      <a href="/quiz_website/index.php">กลับหน้าหลัก</a>
      
      <a href="#" onclick="confirmLogout()">ออกจากระบบ</a>
    </div>
  </div>
</div>

<div class="admin-container">

  <div class="admin-header">
    <h1>ระบบจัดการข้อสอบ</h1>
    <div class="admin-buttons">
      <a href="add_chapter.php" class="btn btn-success">➕ เพิ่มเรื่องที่เรียน</a>
      <a href="manage_chapters.php" class="btn btn-secondary">📚 จัดการเรื่องที่เรียน</a>
      <a href="add_subject.php" class="btn btn-secondary">📘 เพิ่มหน่วยการเรียน</a>
      <a href="add_quiz.php" class="btn btn-primary">➕ เพิ่มข้อสอบ</a>
      <a href="manage_students.php" class="btn">🎓 จัดการนักเรียน</a>
    </div>
  </div>

  <h2>หน่วยการเรียน (Subjects)</h2>
  <div class="table-wrap">
    <table class="admin-table">
      <tr>
        <th width="60">ID</th>
        <th>ชื่อหน่วยการเรียน</th>
        <th width="300">เรื่องที่เรียน</th>
        <th width="160">จัดการ</th>
      </tr>

      <?php
      $subjects = $conn->query("
        SELECT s.id, s.name, c.title AS chapter_title
        FROM subjects s
        LEFT JOIN chapters c ON s.chapter = c.id
        ORDER BY s.id ASC
      ");

      if ($subjects && $subjects->num_rows > 0):
        while ($s = $subjects->fetch_assoc()):
      ?>
      <tr>
        <td><?= $s['id'] ?></td>
        <td><?= htmlspecialchars($s['name']) ?></td>
        <td><?= htmlspecialchars($s['chapter_title'] ?? 'ไม่ระบุ') ?></td>
        <td class="admin-actions">
          <a href="edit_subject.php?id=<?= $s['id'] ?>">แก้ไข</a>
          <a href="delete_subject.php?id=<?= $s['id'] ?>"
             onclick="return confirm('ยืนยันการลบหน่วยการเรียนนี้?');">
             ลบ
          </a>
        </td>
      </tr>
      <?php endwhile; else: ?>
      <tr>
        <td colspan="4" style="text-align:center;">ยังไม่มีหน่วยการเรียน</td>
      </tr>
      <?php endif; ?>
    </table>
  </div>

  <h2>ข้อสอบ</h2>
  <div class="table-wrap">
    <table class="admin-table">
      <tr>
        <th width="60">ID</th>
        <th>คำถาม</th>
        <th width="220">หน่วยการเรียน</th>
        <th width="260">เรื่องที่เรียน</th>
        <th width="160">จัดการ</th>
      </tr>

      <?php
      $quizzes = $conn->query("
        SELECT q.id, q.question,
               s.name AS subject_name,
               c.title AS chapter_title
        FROM quizzes q
        LEFT JOIN subjects s ON q.subject_id = s.id
        LEFT JOIN chapters c ON s.chapter = c.id
        ORDER BY q.id DESC
      ");

      if ($quizzes && $quizzes->num_rows > 0):
        while ($q = $quizzes->fetch_assoc()):
      ?>
      <tr>
        <td><?= $q['id'] ?></td>
        <td><?= htmlspecialchars($q['question']) ?></td>
        <td><?= htmlspecialchars($q['subject_name'] ?? 'ไม่ระบุ') ?></td>
        <td><?= htmlspecialchars($q['chapter_title'] ?? 'ไม่ระบุ') ?></td>
        <td class="admin-actions">
          <a href="edit_quiz.php?id=<?= $q['id'] ?>">แก้ไข</a>
          <a href="delete_quiz.php?id=<?= $q['id'] ?>"
             onclick="return confirm('ยืนยันการลบข้อสอบนี้?');">
             ลบ
          </a>
        </td>
      </tr>
      <?php endwhile; else: ?>
      <tr>
        <td colspan="5" style="text-align:center;">ยังไม่มีข้อสอบ</td>
      </tr>
      <?php endif; ?>
    </table>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmLogout() {
  Swal.fire({
    title: 'ออกจากระบบ?',
    text: 'คุณต้องการออกจากระบบหลังบ้านอาจารย์ใช่หรือไม่',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#6c757d',
    confirmButtonText: 'ออกจากระบบ',
    cancelButtonText: 'ยกเลิก'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = 'logout.php';
    }
  });
}
</script>

</body>
</html>