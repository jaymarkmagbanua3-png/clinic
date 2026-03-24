<?php 
require_once '../includes/header.php';

// Get statistics
$att_count = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE teacher_id = " . $_SESSION['user_id'])->fetch_assoc()['count'] ?? 0;
$grades_count = $conn->query("SELECT COUNT(*) as count FROM grades WHERE teacher_id = " . $_SESSION['user_id'])->fetch_assoc()['count'] ?? 0;

// Get classes assigned to this teacher
$assigned_classes = $conn->query("
    SELECT c.id, c.name, c.year_level, c.section 
    FROM classes c 
    WHERE c.class_teacher_id = " . $_SESSION['user_id'] . "
    ORDER BY c.year_level, c.section
")->fetch_all(MYSQLI_ASSOC);

// Get all subjects
$subjects = $conn->query("SELECT id, name, code FROM subjects ORDER BY name")->fetch_all(MYSQLI_ASSOC);

// Handle class and subject selection
$selected_class = $_POST['selected_class'] ?? $_SESSION['selected_class'] ?? '';
$selected_subject = $_POST['selected_subject'] ?? $_SESSION['selected_subject'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['selected_class'] = $selected_class;
    $_SESSION['selected_subject'] = $selected_subject;
    
    if (isset($_POST['clear_selection'])) {
        unset($_SESSION['selected_class']);
        unset($_SESSION['selected_subject']);
        $selected_class = '';
        $selected_subject = '';
        echo "<div class='alert alert-info'>Selection cleared!</div>";
    } else {
        echo "<div class='alert alert-success'>Class and Subject selected!</div>";
    }
}
?>

<h2>Teacher Dashboard</h2>
<div class="alert alert-info">
    Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>. Select your class and subject to get started.
</div>

<!-- Class and Subject Selection -->
<div class="card mb-4">
    <div class="card-header">
        <h5>📚 Select Class and Subject</h5>
    </div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-5">
                <label for="selected_class" class="form-label">Choose Class</label>
                <select class="form-select" name="selected_class" id="selected_class">
                    <option value="">Select a class...</option>
                    <?php foreach ($assigned_classes as $class): ?>
                        <option value="<?= $class['id'] ?>" <?= $selected_class == $class['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($class['name']) ?> - Year <?= $class['year_level'] ?> <?= $class['section'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label for="selected_subject" class="form-label">Choose Subject</label>
                <select class="form-select" name="selected_subject" id="selected_subject">
                    <option value="">Select a subject...</option>
                    <?php foreach ($subjects as $subject): ?>
                        <option value="<?= $subject['id'] ?>" <?= $selected_subject == $subject['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($subject['name']) ?> (<?= $subject['code'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <div class="btn-group w-100">
                    <button type="submit" class="btn btn-primary">✅ Select</button>
                    <button type="submit" name="clear_selection" class="btn btn-secondary">🔄 Clear</button>
                </div>
            </div>
        </form>
        
        <?php if ($selected_class && $selected_subject): ?>
            <div class="alert alert-success mt-3">
                <strong>Current Selection:</strong> 
                <?php 
                $class_name = array_values(array_filter($assigned_classes, fn($c) => $c['id'] == $selected_class))[0]['name'] ?? 'Unknown';
                $subject_name = array_values(array_filter($subjects, fn($s) => $s['id'] == $selected_subject))[0]['name'] ?? 'Unknown';
                echo "$class_name - $subject_name";
                ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card p-4">
            <h1 class="text-primary"><?= $att_count ?></h1>
            <p class="text-muted">Attendance Records</p>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card p-4">
            <h1 class="text-success"><?= $grades_count ?></h1>
            <p class="text-muted">Grades Recorded</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card p-4">
            <h5>Quick Actions</h5>
            <?php if ($selected_class && $selected_subject): ?>
                <a href="mark_attendance_enhanced.php?class=<?= $selected_class ?>&subject=<?= $selected_subject ?>" class="btn btn-success w-100 mb-3">✅ Mark Attendance (Enhanced)</a>
                <a href="input_grades_enhanced.php?class=<?= $selected_class ?>&subject=<?= $selected_subject ?>" class="btn btn-primary w-100 mb-3">📝 Input Grades (Enhanced)</a>
            <?php else: ?>
                <button class="btn btn-secondary w-100 mb-3" disabled>✅ Mark Attendance (Select Class & Subject)</button>
                <button class="btn btn-secondary w-100 mb-3" disabled>📝 Input Grades (Select Class & Subject)</button>
            <?php endif; ?>
            <a href="../pm_database.php" class="btn btn-info w-100 mb-3">💌 Private Messages</a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4">
            <h5>📚 Your Classes</h5>
            <?php if (empty($assigned_classes)): ?>
                <p class="text-muted">No classes assigned yet.</p>
            <?php else: ?>
                <?php foreach ($assigned_classes as $class): ?>
                    <div class="alert alert-light">
                        <strong><?= htmlspecialchars($class['name']) ?></strong><br>
                        <small>Year <?= $class['year_level'] ?> - Section <?= $class['section'] ?></small>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>