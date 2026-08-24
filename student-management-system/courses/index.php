<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();
$search = trim($_GET['q'] ?? '');

if ($search !== '') {
    $stmt = $db->prepare("SELECT * FROM courses WHERE course_code LIKE :q1 OR course_name LIKE :q2 OR department LIKE :q3 ORDER BY course_code");
    $like = "%$search%";
    $stmt->execute(['q1' => $like, 'q2' => $like, 'q3' => $like]);
} else {
    $stmt = $db->query("SELECT * FROM courses ORDER BY course_code");
}
$courses = $stmt->fetchAll();

$pageTitle = 'Courses';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Courses</h1>
    <a href="<?= BASE_URL ?>/courses/create.php" class="btn btn-primary">+ Add Course</a>
</div>

<div class="card">
    <form method="GET" class="search-bar">
        <input type="text" name="q" placeholder="Search by code, name or department..." value="<?= e($search) ?>">
        <button type="submit" class="btn btn-secondary">Search</button>
        <?php if ($search !== ''): ?><a href="<?= BASE_URL ?>/courses/index.php" class="btn btn-secondary">Clear</a><?php endif; ?>
    </form>

    <table>
        <thead><tr><th>Code</th><th>Name</th><th>Credits</th><th>Department</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (empty($courses)): ?>
            <tr><td colspan="5">No courses found.</td></tr>
        <?php else: foreach ($courses as $c): ?>
            <tr>
                <td><?= e($c['course_code']) ?></td>
                <td><?= e($c['course_name']) ?></td>
                <td><?= (int)$c['credits'] ?></td>
                <td><?= e($c['department']) ?></td>
                <td class="actions">
                    <a href="<?= BASE_URL ?>/courses/view.php?id=<?= (int)$c['course_id'] ?>" class="btn btn-secondary btn-sm">View</a>
                    <a href="<?= BASE_URL ?>/courses/edit.php?id=<?= (int)$c['course_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="<?= BASE_URL ?>/courses/delete.php?id=<?= (int)$c['course_id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this course? This will also remove related enrollments.');">Delete</a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
