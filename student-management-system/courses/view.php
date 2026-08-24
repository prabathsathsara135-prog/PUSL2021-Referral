<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM courses WHERE course_id = :id");
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    setFlash('danger', 'Course not found.');
    redirect('/courses/index.php');
}

$studStmt = $db->prepare("
    SELECT s.student_id, s.index_number, s.first_name, s.last_name, e.grade, e.status, e.enrollment_id
    FROM enrollments e JOIN students s ON s.student_id = e.student_id
    WHERE e.course_id = :id ORDER BY s.first_name
");
$studStmt->execute(['id' => $id]);
$enrolledStudents = $studStmt->fetchAll();

$pageTitle = 'Course Details';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1><?= e($course['course_code'] . ' - ' . $course['course_name']) ?></h1>
    <div>
        <a href="<?= BASE_URL ?>/courses/edit.php?id=<?= (int)$course['course_id'] ?>" class="btn btn-primary">Edit</a>
        <a href="<?= BASE_URL ?>/courses/index.php" class="btn btn-secondary">Back to List</a>
    </div>
</div>

<div class="card">
    <table>
        <tr><th style="width:220px;">Course Code</th><td><?= e($course['course_code']) ?></td></tr>
        <tr><th>Credits</th><td><?= (int)$course['credits'] ?></td></tr>
        <tr><th>Department</th><td><?= e($course['department']) ?></td></tr>
        <tr><th>Description</th><td><?= nl2br(e($course['description'])) ?></td></tr>
    </table>
</div>

<div class="card">
    <h2>Enrolled Students (<?= count($enrolledStudents) ?>)</h2>
    <table>
        <thead><tr><th>Index No.</th><th>Name</th><th>Grade</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (empty($enrolledStudents)): ?>
            <tr><td colspan="4">No students enrolled in this course yet.</td></tr>
        <?php else: foreach ($enrolledStudents as $es): ?>
            <tr>
                <td><?= e($es['index_number']) ?></td>
                <td><a href="<?= BASE_URL ?>/students/view.php?id=<?= (int)$es['student_id'] ?>"><?= e($es['first_name'] . ' ' . $es['last_name']) ?></a></td>
                <td><?= e($es['grade'] ?? 'TBA') ?></td>
                <td><span class="badge badge-<?= strtolower($es['status']) ?>"><?= e($es['status']) ?></span></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
