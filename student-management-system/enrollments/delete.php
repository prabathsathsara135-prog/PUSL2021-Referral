<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();
$id = (int)($_GET['id'] ?? 0);
$studentId = (int)($_GET['student_id'] ?? 0);

try {
    $stmt = $db->prepare("DELETE FROM enrollments WHERE enrollment_id = :id");
    $stmt->execute(['id' => $id]);
    if ($stmt->rowCount() > 0) {
        setFlash('success', 'Enrollment removed successfully.');
    } else {
        setFlash('danger', 'Enrollment not found.');
    }
} catch (PDOException $e) {
    setFlash('danger', 'Could not remove enrollment: ' . $e->getMessage());
}

redirect($studentId > 0 ? '/students/view.php?id=' . $studentId : '/enrollments/index.php');
