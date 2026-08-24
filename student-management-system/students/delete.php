<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();
$id = (int)($_GET['id'] ?? 0);

try {
    $stmt = $db->prepare("DELETE FROM students WHERE student_id = :id");
    $stmt->execute(['id' => $id]);
    if ($stmt->rowCount() > 0) {
        setFlash('success', 'Student deleted successfully.');
    } else {
        setFlash('danger', 'Student not found.');
    }
} catch (PDOException $e) {
    setFlash('danger', 'Could not delete student: ' . $e->getMessage());
}

redirect('/students/index.php');
