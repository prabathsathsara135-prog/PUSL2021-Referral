<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();

$search = trim($_GET['q'] ?? '');

if ($search !== '') {
    $stmt = $db->prepare("SELECT * FROM students
        WHERE index_number LIKE :q1 OR first_name LIKE :q2 OR last_name LIKE :q3 OR email LIKE :q4
        ORDER BY created_at DESC");
    $like = "%$search%";
    $stmt->execute(['q1' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like]);
} else {
    $stmt = $db->query("SELECT * FROM students ORDER BY created_at DESC");
}
$students = $stmt->fetchAll();

$pageTitle = 'Students';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Students</h1>
    <a href="<?= BASE_URL ?>/students/create.php" class="btn btn-primary">+ Add Student</a>
</div>

<div class="card">
    <form method="GET" class="search-bar">
        <input type="text" name="q" placeholder="Search by index no, name or email..." value="<?= e($search) ?>">
        <button type="submit" class="btn btn-secondary">Search</button>
        <?php if ($search !== ''): ?><a href="<?= BASE_URL ?>/students/index.php" class="btn btn-secondary">Clear</a><?php endif; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>Index No.</th><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th>Enrolled</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($students)): ?>
            <tr><td colspan="7">No students found.</td></tr>
        <?php else: foreach ($students as $s): ?>
            <tr>
                <td><?= e($s['index_number']) ?></td>
                <td><?= e($s['first_name'] . ' ' . $s['last_name']) ?></td>
                <td><?= e($s['email']) ?></td>
                <td><?= e($s['phone']) ?></td>
                <td><span class="badge badge-<?= strtolower($s['status']) ?>"><?= e($s['status']) ?></span></td>
                <td><?= e($s['enrollment_date']) ?></td>
                <td class="actions">
                    <a href="<?= BASE_URL ?>/students/view.php?id=<?= (int)$s['student_id'] ?>" class="btn btn-secondary btn-sm">View</a>
                    <a href="<?= BASE_URL ?>/students/edit.php?id=<?= (int)$s['student_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                    <a href="<?= BASE_URL ?>/students/delete.php?id=<?= (int)$s['student_id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this student? This will also remove their enrollments.');">Delete</a>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
