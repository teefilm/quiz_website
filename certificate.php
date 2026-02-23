<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student_id'])) {
  header("Location: login.php");
  exit;
}

$student_id = (int)$_SESSION['student_id'];

$stmtStu = $conn->prepare("SELECT fullname FROM students WHERE id = ?");
$stmtStu->bind_param("i", $student_id);
$stmtStu->execute();
$student = $stmtStu->get_result()->fetch_assoc();
$stmtStu->close();

$thaiDate = date("d/m/Y");
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เกียรติบัตร</title>
<link rel="stylesheet" href="assets/certificate.css">

</head>

<body>

<div class="wrapper">

  <div class="certificate">

    <div class="logo">
      <img src="assets/logo.png" alt="Logo">
    </div>

    <div class="title">เกียรติบัตร</div>

    <div class="subtitle">
      เกียรติบัตรฉบับนี้ออกให้เพื่อรับรองว่า
    </div>
    
    <div class="name">
      <?= htmlspecialchars($student['fullname']) ?>
    </div>

    <div class="content">
      ได้เข้าศึกษาและผ่านการประเมิน<br>
      ในหลักสูตรแบบทดสอบวัดความรู้ออนไลน์วิชาเทคโนโลยีสารสนเทศเพื่องานอาชีพ<br>
      แผนกวิชาเทคโนโลยีสารสนเทศ วิทยาลัยเทคนิคสิงห์บุรี<br><br>

      ให้ไว้เพื่อเป็นหลักฐานแสดงความสำเร็จและความภาคภูมิใจ
    </div>

    <div class="footer">
      <div>
        ให้ไว้ ณ วันที่ <?= $thaiDate ?>
      </div>

      <div class="signature">
        ลงชื่อ<br>
        <div class="signature-line"></div>
        (อาจารย์ผู้รับรองหลักสูตร)
      </div>
    </div>

  </div>

  <button onclick="window.print()" class="btn">พิมพ์เกียรติบัตร</button>

</div>

</body>
</html>