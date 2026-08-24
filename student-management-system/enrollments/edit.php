<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();
$id = (int)($_GET['id'] ?? $_POST['enrollment_id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM enrollments WHERE enrollment_id = :id");
$stmt->execute(['id' => $id]);
$enrollment = $stmt->fetch();

if (!$enrollment) {
    setFlash('danger', 'Enrollment not found.');
    redirect('/enrollments/index.php');
}

$studentStmt = $db->prepare("SELECT index_number, first_name, last_name FROM students WHERE student_id = :id");
$studentStmt->execute(['id' => $enrollment['student_id']]);
$student = $studentStmt->fetch();

$courseStmt = $db->prepare("SELECT course_code, course_name FROM courses WHERE course_id = :id");
$courseStmt->execute(['id' => $enrollment['course_id']]);
$course = $courseStmt->fetch();

$errors = [];
$data = $enrollment;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['enrollment_date'] = trim($_POST['enrollment_date'] ?? '');
    $data['grade'] = trim($_POST['grade'] ?? '');
    $data['status'] = trim($_POST['status'] ?? 'Enrolled');

    if ($data['enrollment_date'] === '') $errors[] = 'Enrollment date is required.';

    if (empty($errors)) {
        try {
            $stmt = $db->prepare("UPDATE enrollments SET enrollment_date = :enrollment_date, grade = :grade, status = :status WHERE enrollment_id = :id");
            $stmt->execute([
                'enrollment_date' => $data['enrollment_date'],
                'grade' => $data['grade'] ?: null,
                'status' => $data['status'],
                'id' => $id,
            ]);
            setFlash('success', 'Enrollment updated successfully.');
            redirect('/students/view.php?id=' . $enrollment['student_id']);
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Edit Enrollment';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Edit Enrollment</h1></div>
<div class="card">
    <?php if ($errors): ?>
        <div class="alert alert-danger"><?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?></div>
    <?php endif; ?>
    <p><strong>Student:</strong> <?= e($student['index_number'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']) ?></p>
    <p><strong>Course:</strong> <?= e($course['course_code'] . ' - ' . $course['course_name']) ?></p>
    <form method="POST" action="">
        <input type="hidden" name="enrollment_id" value="<?= (int)$id ?>">
        <div class="form-row">
            <div class="form-group">
                <label for="enrollment_date">Enrollment Date *</label>
                <input type="date" id="enrollment_date" name="enrollment_date" value="<?= e($data['enrollment_date']) ?>" required>
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <?php foreach (['Enrolled','Completed','Dropped'] as $st): ?>
                        <option value="<?= $st ?>" <?= $data['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="grade">Grade</label>
            <input type="text" id="grade" name="grade" value="<?= e($data['grade']) ?>" placeholder="e.g. A, B+, TBA">
        </div>
        <button type="submit" class="btn btn-primary">Update Enrollment</button>
        <a href="<?= BASE_URL ?>/students/view.php?id=<?= (int)$enrollment['student_id'] ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
