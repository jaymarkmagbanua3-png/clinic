<?php 
require_once '../config/database.php';
require_once '../includes/utilities.php';
require_once '../includes/header.php';

// Check if parent is logged in
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'parent') {
    header("Location: ../login.php");
    exit;
}

$parent_id = $_SESSION['user_id'];

// Get all children for this parent - using new function
$children = getParentChildren($parent_id, $conn);

if (empty($children)) {
    echo "<div class='alert alert-warning'><h3>No children linked to this account.</h3>";
    echo "<p>Please contact the administrator to link your child's account.</p></div>";
    require_once '../includes/footer.php';
    exit;
}

// Get selected child (default to first child)
$selected_child_id = $_GET['child_id'] ?? $children[0]['student_id'];
$selected_child = null;

foreach ($children as $child) {
    if ($child['student_id'] == $selected_child_id) {
        $selected_child = $child;
        break;
    }
}

if (!$selected_child) {
    $selected_child = $children[0];
    $selected_child_id = $selected_child['student_id'];
}

// Get attendance records for current month
$current_month = date('m');
$current_year = date('Y');
$attendance_percentage = calculateAttendancePercentage($selected_child_id, $conn, $current_month, $current_year);

// Get yearly attendance summary
$yearly_attendance = getYearlyAttendance($selected_child_id, $conn, $current_year);

// Get latest attendance records
$stmt = $conn->prepare("
    SELECT attendance_date, status 
    FROM attendance 
    WHERE student_id = ? 
    ORDER BY attendance_date DESC 
    LIMIT 10
");
$stmt->bind_param("i", $selected_child_id);
$stmt->execute();
$recent_attendance = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get grades summary for current semester
$grades_summary = getStudentGradesSummary($selected_child_id, $conn, 1, $current_year);

// Calculate class average
$class_average = 0;
if (!empty($grades_summary)) {
    $total = 0;
    foreach ($grades_summary as $grade) {
        $total += $grade['average_score'];
    }
    $class_average = round($total / count($grades_summary), 2);
}

?>

<style>
    .child-selector { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
    .child-btn { padding: 10px 15px; border: 2px solid #ddd; background: white; border-radius: 5px; cursor: pointer; transition: all 0.3s; text-decoration: none; color: #333; }
    .child-btn.active { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; }
    .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; }
    .stat-value { font-size: 2em; font-weight: bold; margin: 10px 0; }
    .attendance-percentage { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; }
    .grade-average { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    .chart-container { position: relative; height: 300px; margin-bottom: 20px; background: white; padding: 15px; border-radius: 10px; }
</style>

<div class="container mt-4">
    <h2>📊 Parent Dashboard</h2>
    <hr>

    <!-- Child Selector -->
    <div class="card mb-4 p-3">
        <h5>Select Your Child</h5>
        <div class="child-selector">
            <?php foreach ($children as $child): ?>
                <a href="?child_id=<?php echo $child['student_id']; ?>" class="child-btn <?php echo ($child['student_id'] == $selected_child_id) ? 'active' : ''; ?>">
                    👶 <?php echo htmlspecialchars($child['student_name']); ?><br><small>Year <?php echo $child['year_level'] ?? 'N/A'; ?> - <?php echo $child['section'] ?? 'N/A'; ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Key Statistics -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="stat-card attendance-percentage">
                <div class="stat-label">📅 Monthly Attendance</div>
                <div class="stat-value"><?php echo $attendance_percentage; ?>%</div>
                <small><?php echo date('F Y'); ?></small>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card grade-average">
                <div class="stat-label">📈 Class Average</div>
                <div class="stat-value"><?php echo $class_average; ?></div>
                <small><?php echo getGradeRemarks($class_average); ?></small>
            </div>
        </div>
    </div>

    <!-- Grades Table -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📝 Grades by Subject</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr><th>Subject</th><th>Code</th><th>Average</th><th>Assessments</th><th>Remarks</th></tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($grades_summary)): ?>
                                    <?php foreach ($grades_summary as $grade): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($grade['subject_name']); ?></strong></td>
                                            <td><?php echo $grade['subject_code']; ?></td>
                                            <td><span class="badge bg-info"><?php echo round($grade['average_score'], 2); ?>/100</span></td>
                                            <td><?php echo $grade['assessment_count']; ?></td>
                                            <td><?php echo getGradeRemarks($grade['average_score']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted">No grades yet</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance & Messages -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">✅ Recent Attendance</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead><tr><th>Date</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php if (!empty($recent_attendance)): ?>
                                    <?php foreach ($recent_attendance as $att): ?>
                                        <tr>
                                            <td><?php echo date('M d, Y', strtotime($att['attendance_date'])); ?></td>
                                            <td><span class="badge bg-<?php echo ($att['status'] == 'Present') ? 'success' : 'danger'; ?>"><?php echo htmlspecialchars($att['status']); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="2" class="text-center text-muted">No records</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">💬 Communication</h5>
                </div>
                <div class="card-body">
                    <a href="messages.php" class="btn btn-info btn-lg w-100 mb-2">
                        <i class="fas fa-comments"></i> Contact Teachers
                    </a>
                    <p class="text-muted small mt-3">Send messages to your child's teachers for updates and concerns.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<?php require_once '../includes/footer.php'; ?>