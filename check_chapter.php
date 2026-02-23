<?php
include 'db.php';

/**
 * ตรวจสอบว่าผ่านทั้งบทหรือยัง
 * @return bool true = ผ่านทั้งบท
 */
function checkChapterCompleted($conn, $student_id, $chapter_id)
{
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total
        FROM subjects
        WHERE chapter = ?
    ");
    $stmt->bind_param("i", $chapter_id);
    $stmt->execute();
    $total = (int)$stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();

    if ($total === 0) {
        return false;
    }

    $stmt = $conn->prepare("
        SELECT COUNT(*) AS passed
        FROM subject_progress
        WHERE student_id = ?
          AND chapter = ?
          AND completed = 1
    ");
    $stmt->bind_param("ii", $student_id, $chapter_id);
    $stmt->execute();
    $passed = (int)$stmt->get_result()->fetch_assoc()['passed'];
    $stmt->close();

    return ($passed >= $total);
}

function updateChapterProgress($conn, $student_id, $chapter_id)
{
    $completed = checkChapterCompleted($conn, $student_id, $chapter_id) ? 1 : 0;

    $stmt = $conn->prepare("
        INSERT INTO progress (student_id, chapter, completed)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE completed = VALUES(completed)
    ");
    $stmt->bind_param("iii", $student_id, $chapter_id, $completed);
    $stmt->execute();
    $stmt->close();
}