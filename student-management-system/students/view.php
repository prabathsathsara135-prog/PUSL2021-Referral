<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM students WHERE student_id = :id");
$stmt->execute(['id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash('danger', 'Student not found.');
    redirect('/students/index.php');
}

$enrollStmt = $db->prepare("
    SELECT e.*, c.course_code, c.course_name, c.credits
    FROM enrollments e
    JOIN courses c ON c.course_id = e.course_id
    WHERE e.student_id = :id
    ORDER BY e.enrollment_date DESC
");
$enrollStmt->execute(['id' => $id]);
$enrollments = $enrollStmt->fetchAll();

$pageTitle = 'Student Details';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><?= e($student['first_name'] . ' ' . $student['last_name']) ?></h1>
    <div>
        <a href="<?= BASE_URL ?>/students/edit.php?id=<?= (int)$student['student_id'] ?>" class="btn btn-primary">Edit</a>
        <a href="<?= BASE_URL ?>/students/index.php" class="btn btn-secondary">Back to List</a>
    </div>
</div>

<div class="card">
    <h2>Details</h2>
    <table>
        <tr><th style="width:220px;">Index Number</th><td><?= e($student['index_number']) ?></td></tr>
        <tr><th>Email</th><td><?= e($student['email']) ?></td></tr>
        <tr><th>Phone</th><td><?= e($student['phone']) ?></td></tr>
        <tr><th>Date of Birth</th><td><?= e($student['date_of_birth']) ?></td></tr>
        <tr><th>Gender</th><td><?= e($student['gender']) ?></td></tr>
        <tr><th>Address</th><td><?= e($student['address']) ?></td></tr>
        <tr><th>Enrollment Date</th><td><?= e($student['enrollment_date']) ?></td></tr>
        <tr><th>Status</th><td><span class="badge badge-<?= strtolower($student['status']) ?>"><?= e($student['status']) ?></span></td></tr>
    </table>
</div>

<div class="card">
    <div class="page-header">
        <h2>Enrolled Courses</h2>
        <a href="<?= BASE_URL ?>/enrollments/create.php?student_id=<?= (int)$student['student_id'] ?>" class="btn btn-primary btn-sm">+ Enroll in Course</a>
    </div>
    <table>
        <thead><tr><th>Course</th><th>Credits</th><th>Enrolled On</th><th>Grade</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (empty($enrollments)): ?>
            <tr><td colspan="6">Not enrolled in any courses.</td></tr>
        <?php else: foreach ($enrollments as $en): ?>
            <tr>
                <td><?= e($en['course_code'] . ' - ' . $en['course_name']) ?></td>
                <td><?= (int)$en['credits'] ?></td>
                <td><?= e($en['enrollment_date']) ?></td>
                <td><?= e($en['grade'] ?? 'TBA') ?></td>
                <td><span class="badge badge-<?= strtolower($en['status']) ?>"><?= e($en['status']) ?></span></td>
                <td class="actions">
                    <a href="<?= BASE_URL ?>/enrollments/edit.php?id=<?= (int)$en['enrollment_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="<?= BASE_URL ?>/enrollments/delete.php?id=<?= (int)$en['enrollment_id'] ?>&student_id=<?= (int)$student['student_id'] ?>"
                       class="btn btn-danger btn-sm" onclick="return confirm('Remove this enrollment?');">Remove</a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
