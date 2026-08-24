<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();
$search = trim($_GET['q'] ?? '');

$sql = "SELECT e.*, s.index_number, s.first_name, s.last_name, c.course_code, c.course_name
        FROM enrollments e
        JOIN students s ON s.student_id = e.student_id
        JOIN courses c ON c.course_id = e.course_id";

if ($search !== '') {
    $sql .= " WHERE s.first_name LIKE :q1 OR s.last_name LIKE :q2 OR s.index_number LIKE :q3 OR c.course_code LIKE :q4 OR c.course_name LIKE :q5";
}
$sql .= " ORDER BY e.enrollment_date DESC";

$stmt = $db->prepare($sql);
if ($search !== '') {
    $like = "%$search%";
    $stmt->execute(['q1' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like, 'q5' => $like]);
} else {
    $stmt->execute();
}
$enrollments = $stmt->fetchAll();

$pageTitle = 'Enrollments';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Enrollments</h1>
    <a href="<?= BASE_URL ?>/enrollments/create.php" class="btn btn-primary">+ Enroll Student</a>
</div>

<div class="card">
    <form method="GET" class="search-bar">
        <input type="text" name="q" placeholder="Search by student or course..." value="<?= e($search) ?>">
        <button type="submit" class="btn btn-secondary">Search</button>
        <?php if ($search !== ''): ?><a href="<?= BASE_URL ?>/enrollments/index.php" class="btn btn-secondary">Clear</a><?php endif; ?>
    </form>

    <table>
        <thead><tr><th>Student</th><th>Course</th><th>Enrolled On</th><th>Grade</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (empty($enrollments)): ?>
            <tr><td colspan="6">No enrollments found.</td></tr>
        <?php else: foreach ($enrollments as $en): ?>
            <tr>
                <td><?= e($en['index_number'] . ' - ' . $en['first_name'] . ' ' . $en['last_name']) ?></td>
                <td><?= e($en['course_code'] . ' - ' . $en['course_name']) ?></td>
                <td><?= e($en['enrollment_date']) ?></td>
                <td><?= e($en['grade'] ?? 'TBA') ?></td>
                <td><span class="badge badge-<?= strtolower($en['status']) ?>"><?= e($en['status']) ?></span></td>
                <td class="actions">
                    <a href="<?= BASE_URL ?>/enrollments/edit.php?id=<?= (int)$en['enrollment_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="<?= BASE_URL ?>/enrollments/delete.php?id=<?= (int)$en['enrollment_id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Remove this enrollment?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
