<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = (new Database())->getConnection();
$students = $db->query("SELECT student_id, index_number, first_name, last_name FROM students ORDER BY first_name")->fetchAll();
$courses  = $db->query("SELECT course_id, course_code, course_name FROM courses ORDER BY course_code")->fetchAll();

$errors = [];
$data = [
    'student_id' => (int)($_GET['student_id'] ?? 0),
    'course_id' => 0,
    'enrollment_date' => date('Y-m-d'),
    'grade' => '',
    'status' => 'Enrolled',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['student_id'] = (int)($_POST['student_id'] ?? 0);
    $data['course_id']  = (int)($_POST['course_id'] ?? 0);
    $data['enrollment_date'] = trim($_POST['enrollment_date'] ?? '');
    $data['grade'] = trim($_POST['grade'] ?? '');
    $data['status'] = trim($_POST['status'] ?? 'Enrolled');

    if ($data['student_id'] <= 0) $errors[] = 'Please select a student.';
    if ($data['course_id'] <= 0) $errors[] = 'Please select a course.';
    if ($data['enrollment_date'] === '') $errors[] = 'Enrollment date is required.';

    if (empty($errors)) {
        $check = $db->prepare("SELECT COUNT(*) FROM enrollments WHERE student_id = :sid AND course_id = :cid");
        $check->execute(['sid' => $data['student_id'], 'cid' => $data['course_id']]);
        if ($check->fetchColumn() > 0) {
            $errors[] = 'This student is already enrolled in this course.';
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $db->prepare("INSERT INTO enrollments (student_id, course_id, enrollment_date, grade, status)
                VALUES (:student_id, :course_id, :enrollment_date, :grade, :status)");
            $stmt->execute([
                'student_id' => $data['student_id'],
                'course_id'  => $data['course_id'],
                'enrollment_date' => $data['enrollment_date'],
                'grade' => $data['grade'] ?: null,
                'status' => $data['status'],
            ]);
            setFlash('success', 'Enrollment created successfully.');
            redirect('/enrollments/index.php');
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Enroll Student';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Enroll Student in Course</h1></div>
<div class="card">
    <?php if ($errors): ?>
        <div class="alert alert-danger"><?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="form-row">
            <div class="form-group">
                <label for="student_id">Student *</label>
                <select id="student_id" name="student_id" required>
                    <option value="">-- Select Student --</option>
                    <?php foreach ($students as $s): ?>
                        <option value="<?= (int)$s['student_id'] ?>" <?= $data['student_id'] == $s['student_id'] ? 'selected' : '' ?>>
                            <?= e($s['index_number'] . ' - ' . $s['first_name'] . ' ' . $s['last_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="course_id">Course *</label>
                <select id="course_id" name="course_id" required>
                    <option value="">-- Select Course --</option>
                    <?php foreach ($courses as $c): ?>
                        <option value="<?= (int)$c['course_id'] ?>" <?= $data['course_id'] == $c['course_id'] ? 'selected' : '' ?>>
                            <?= e($c['course_code'] . ' - ' . $c['course_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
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
            <label for="grade">Grade (optional)</label>
            <input type="text" id="grade" name="grade" value="<?= e($data['grade']) ?>" placeholder="e.g. A, B+, TBA">
        </div>
        <button type="submit" class="btn btn-primary">Save Enrollment</button>
        <a href="<?= BASE_URL ?>/enrollments/index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
