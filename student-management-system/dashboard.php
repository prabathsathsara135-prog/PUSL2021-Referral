<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
requireLogin();

$db = (new Database())->getConnection();

$totalStudents   = $db->query("SELECT COUNT(*) FROM students")->fetchColumn();
$activeStudents  = $db->query("SELECT COUNT(*) FROM students WHERE status = 'Active'")->fetchColumn();
$totalCourses    = $db->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$totalEnrollments = $db->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();

$recentStudents = $db->query("SELECT student_id, index_number, first_name, last_name, status FROM students ORDER BY created_at DESC LIMIT 5")->fetchAll();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="page-header">
    <h1>Welcome, <?= e(currentUserName()) ?></h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="num"><?= (int)$totalStudents ?></div>
        <div class="label">Total Students</div>
    </div>
    <div class="stat-card">
        <div class="num"><?= (int)$activeStudents ?></div>
        <div class="label">Active Students</div>
    </div>
    <div class="stat-card">
        <div class="num"><?= (int)$totalCourses ?></div>
        <div class="label">Courses Offered</div>
    </div>
    <div class="stat-card">
        <div class="num"><?= (int)$totalEnrollments ?></div>
        <div class="label">Total Enrollments</div>
    </div>
</div>

<div class="card">
    <div class="page-header">
        <h2>Recently Added Students</h2>
        <a href="<?= BASE_URL ?>/students/index.php" class="btn btn-primary btn-sm">View All Students</a>
    </div>
    <table>
        <thead>
            <tr><th>Index Number</th><th>Name</th><th>Status</th></tr>
        </thead>
        <tbody>
        <?php if (empty($recentStudents)): ?>
            <tr><td colspan="3">No students found.</td></tr>
        <?php else: foreach ($recentStudents as $s): ?>
            <tr>
                <td><?= e($s['index_number']) ?></td>
                <td><?= e($s['first_name'] . ' ' . $s['last_name']) ?></td>
                <td><span class="badge badge-<?= strtolower($s['status']) ?>"><?= e($s['status']) ?></span></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <a href="<?= BASE_URL ?>/students/create.php" class="btn btn-primary">+ Add Student</a>
    <a href="<?= BASE_URL ?>/courses/create.php" class="btn btn-primary">+ Add Course</a>
    <a href="<?= BASE_URL ?>/enrollments/create.php" class="btn btn-primary">+ Enroll Student</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
