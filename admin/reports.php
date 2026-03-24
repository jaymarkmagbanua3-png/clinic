<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../config/database.php';

$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

// Helper function to calculate class analytics
function calculateClassAnalytics($conn, $class_id, $year) {
    // Total students
    $total_students = $conn->query("
        SELECT COUNT(DISTINCT student_id) as total
        FROM student_class_enrollment
        WHERE class_id = $class_id AND academic_year = $year
    ")->fetch_assoc()['total'];
    
    // Average attendance
    $avg_attendance = $conn->query("
        SELECT AVG(attendance_percentage) as avg_att
        FROM attendance_summary
        WHERE student_id IN (
            SELECT DISTINCT student_id FROM student_class_enrollment 
            WHERE class_id = $class_id AND academic_year = $year
        ) AND academic_year = $year
    ")->fetch_assoc()['avg_att'];
    
    // Average grade
    $avg_grade = $conn->query("
        SELECT AVG(score) as avg_grade
        FROM grades_detailed
        WHERE student_id IN (
            SELECT DISTINCT student_id FROM student_class_enrollment 
            WHERE class_id = $class_id AND academic_year = $year
        ) AND academic_year = $year
    ")->fetch_assoc()['avg_grade'];
    
    // High performers (avg > 80)
    $high_performers = $conn->query("
        SELECT COUNT(DISTINCT student_id) as count
        FROM (
            SELECT student_id, AVG(score) as avg_score
            FROM grades_detailed
            WHERE student_id IN (
                SELECT DISTINCT student_id FROM student_class_enrollment 
                WHERE class_id = $class_id AND academic_year = $year
            ) AND academic_year = $year
            GROUP BY student_id
        ) as stats
        WHERE avg_score >= 80
    ")->fetch_assoc()['count'];
    
    // Low performers (avg < 50)
    $low_performers = $conn->query("
        SELECT COUNT(DISTINCT student_id) as count
        FROM (
            SELECT student_id, AVG(score) as avg_score
            FROM grades_detailed
            WHERE student_id IN (
                SELECT DISTINCT student_id FROM student_class_enrollment 
                WHERE class_id = $class_id AND academic_year = $year
            ) AND academic_year = $year
            GROUP BY student_id
        ) as stats
        WHERE avg_score < 50
    ")->fetch_assoc()['count'];
    
    return [
        'total_students' => $total_students,
        'avg_attendance' => round($avg_attendance, 2),
        'avg_grade' => round($avg_grade, 2),
        'high_performers' => $high_performers,
        'low_performers' => $low_performers
    ];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Advanced Reporting & Analytics</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <style>
        .analytics-container {
            max-width: 1400px;
            margin: 20px auto;
            padding: 20px;
        }
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #ddd;
        }
        .tabs button {
            padding: 10px 20px;
            border: none;
            background: #f0f0f0;
            cursor: pointer;
            font-size: 16px;
        }
        .tabs button.active {
            background: #673AB7;
            color: white;
            border-radius: 4px 4px 0 0;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 20px;
            text-align: center;
        }
        .stat-card h3 {
            margin: 0 0 10px 0;
            color: #666;
            font-size: 14px;
        }
        .stat-card .value {
            font-size: 32px;
            font-weight: bold;
            color: #673AB7;
        }
        .chart-container {
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 30px;
            position: relative;
            height: 400px;
        }
        .chart-container.small {
            height: 300px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
        }
        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #673AB7;
            color: white;
            font-weight: bold;
        }
        table tr:hover {
            background: #f5f5f5;
        }
        .filter-bar {
            background: white;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }
        .filter-bar select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-right: 10px;
        }
        .btn {
            background: #673AB7;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn:hover {
            background: #5e35b1;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="analytics-container">
        <h2>📊 Advanced Reporting & Analytics</h2>
        
        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('overview')">📈 System Overview</button>
            <button class="tab-btn" onclick="switchTab('class')">📚 Class Performance</button>
            <button class="tab-btn" onclick="switchTab('student')">👤 Student Performance</button>
            <button class="tab-btn" onclick="switchTab('attendance')">📋 Attendance Reports</button>
            <button class="tab-btn" onclick="switchTab('grades')">📝 Grade Analytics</button>
        </div>
        
        <!-- SYSTEM OVERVIEW TAB -->
        <div id="overview" class="tab-content active">
            <h3>System Overview - <?php echo $year; ?></h3>
            
            <div class="stats-grid">
                <?php
                // Total students - check if students table exists
                $students_table_check = $conn->query("SHOW TABLES LIKE 'students'");
                if ($students_table_check && $students_table_check->num_rows > 0) {
                    $total_students = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'] ?? 0;
                } else {
                    $total_students = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='student'")->fetch_assoc()['total'] ?? 0;
                }
                echo "<div class='stat-card'><h3>Total Students</h3><div class='value'>$total_students</div></div>";
                
                // Total teachers
                $total_teachers = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'teacher'")->fetch_assoc()['total'];
                echo "<div class='stat-card'><h3>Total Teachers</h3><div class='value'>$total_teachers</div></div>";
                
                // Total classes
                $total_classes = $conn->query("SELECT COUNT(*) as total FROM classes WHERE academic_year = $year")->fetch_assoc()['total'];
                echo "<div class='stat-card'><h3>Active Classes</h3><div class='value'>$total_classes</div></div>";
                
                // Pending leave requests
                $pending_leaves = $conn->query("SELECT COUNT(*) as total FROM leave_requests WHERE status = 'Pending'")->fetch_assoc()['total'];
                echo "<div class='stat-card'><h3>Pending Leaves</h3><div class='value'>$pending_leaves</div></div>";
                
                // Average attendance
                $avg_att = $conn->query("SELECT AVG(attendance_percentage) as avg FROM attendance_summary WHERE academic_year = $year")->fetch_assoc()['avg'];
                echo "<div class='stat-card'><h3>Avg Attendance</h3><div class='value'>" . round($avg_att, 1) . "%</div></div>";
                
                // Average grade
                $avg_grade = $conn->query("SELECT AVG(score) as avg FROM grades_detailed WHERE academic_year = $year")->fetch_assoc()['avg'];
                echo "<div class='stat-card'><h3>Avg Grade</h3><div class='value'>" . round($avg_grade, 1) . "</div></div>";
                ?>
            </div>
            
            <div class="grid-2">
                <div class="chart-container">
                    <canvas id="monthlyAttendanceChart"></canvas>
                </div>
                <div class="chart-container">
                    <canvas id="gradeDistributionChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- CLASS PERFORMANCE TAB -->
        <div id="class" class="tab-content">
            <h3>Class Performance Report</h3>
            
            <div class="filter-bar">
                <label>Select Academic Year:</label>
                <select onchange="location.href='?year=' + this.value;">
                    <?php
                    for ($y = 2024; $y <= date('Y'); $y++) {
                        $selected = ($y == $year) ? 'selected' : '';
                        echo "<option value='$y' $selected>$y</option>";
                    }
                    ?>
                </select>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Class</th>
                        <th>Total Students</th>
                        <th>Avg Attendance</th>
                        <th>Avg Grade</th>
                        <th>High Performers</th>
                        <th>Low Performers</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $classes = $conn->query("SELECT id, name FROM classes WHERE academic_year = $year ORDER BY year_level, section");
                    
                    while ($class = $classes->fetch_assoc()) {
                        $analytics = calculateClassAnalytics($conn, $class['id'], $year);
                        
                        echo "<tr>";
                        echo "<td><strong>{$class['name']}</strong></td>";
                        echo "<td>{$analytics['total_students']}</td>";
                        echo "<td>{$analytics['avg_attendance']}%</td>";
                        echo "<td>" . ($analytics['avg_grade'] ? round($analytics['avg_grade'], 2) : 'N/A') . "</td>";
                        echo "<td><span style='background: #d4edda; padding: 5px 10px; border-radius: 3px;'>{$analytics['high_performers']}</span></td>";
                        echo "<td><span style='background: #f8d7da; padding: 5px 10px; border-radius: 3px;'>{$analytics['low_performers']}</span></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- STUDENT PERFORMANCE TAB -->
        <div id="student" class="tab-content">
            <h3>Student Performance Report</h3>
            
            <div class="filter-bar">
                <select id="performanceFilter" onchange="filterStudentPerformance()">
                    <option value="">All Students</option>
                    <option value="high">High Performers (Avg >= 80)</option>
                    <option value="avg">Average Performers (50-79)</option>
                    <option value="low">Low Performers (Avg < 50)</option>
                </select>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Class</th>
                        <th>Avg Grade</th>
                        <th>Avg Attendance</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Check if students table exists
                    $students_table_check = $conn->query("SHOW TABLES LIKE 'students'");
                    $students_table_exists = $students_table_check && $students_table_check->num_rows > 0;
                    
                    if ($students_table_exists) {
                        $students = $conn->query("
                            SELECT u.full_name, s.id, c.name as class_name,
                                   (SELECT AVG(score) FROM grades_detailed WHERE student_id = s.id AND academic_year = $year) as avg_grade,
                                   (SELECT AVG(attendance_percentage) FROM attendance_summary WHERE student_id = s.id AND academic_year = $year) as avg_att
                            FROM students s
                            JOIN users u ON s.user_id = u.id
                            LEFT JOIN student_class_enrollment sce ON s.id = sce.student_id AND sce.academic_year = $year
                            LEFT JOIN classes c ON sce.class_id = c.id
                            ORDER BY avg_grade DESC
                            LIMIT 50
                        ");
                    } else {
                        // Fallback: use users table directly
                        $students = $conn->query("
                            SELECT u.full_name, u.id, c.name as class_name,
                                   (SELECT AVG(score) FROM grades_detailed WHERE student_id = u.id AND academic_year = $year) as avg_grade,
                                   (SELECT AVG(attendance_percentage) FROM attendance_summary WHERE student_id = u.id AND academic_year = $year) as avg_att
                            FROM users u
                            LEFT JOIN student_class_enrollment sce ON u.id = sce.student_id AND sce.academic_year = $year
                            LEFT JOIN classes c ON sce.class_id = c.id
                            WHERE u.role = 'student'
                            ORDER BY avg_grade DESC
                            LIMIT 50
                        ");
                    }
                    
                    if ($students && $students->num_rows > 0):
                        while ($student = $students->fetch_assoc()) {
                        $status = 'Average';
                        if ($student['avg_grade'] >= 80) $status = '✅ Excellent';
                        elseif ($student['avg_grade'] < 50) $status = '⚠️ At Risk';
                        
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($student['full_name']) . "</td>";
                        echo "<td>" . ($student['class_name'] ?? 'N/A') . "</td>";
                        echo "<td>" . ($student['avg_grade'] ? round($student['avg_grade'], 2) : 'N/A') . "</td>";
                        echo "<td>" . ($student['avg_att'] ? round($student['avg_att'], 1) . "%" : 'N/A') . "</td>";
                        echo "<td>$status</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- ATTENDANCE REPORTS TAB -->
        <div id="attendance" class="tab-content">
            <h3>Attendance Reports</h3>
            
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Month</th>
                        <th>Total Days</th>
                        <th>Present</th>
                        <th>Absent</th>
                        <th>Attendance %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Check if attendance_summary table exists
                    $attendance_table_check = $conn->query("SHOW TABLES LIKE 'attendance_summary'");
                    if ($attendance_table_check && $attendance_table_check->num_rows > 0) {
                        $attendance = $conn->query("
                            SELECT a.*, u.full_name as name, c.name as class_name
                            FROM attendance_summary a
                            JOIN users u ON a.student_id = u.id
                            LEFT JOIN student_class_enrollment sce ON a.student_id = sce.student_id AND a.academic_year = sce.academic_year
                            LEFT JOIN classes c ON sce.class_id = c.id
                            WHERE a.academic_year = $year
                            ORDER BY a.attendance_percentage ASC
                            LIMIT 100
                        ");
                        
                        if ($attendance && $attendance->num_rows > 0) {
                            while ($att = $attendance->fetch_assoc()) {
                                $month_name = date('F', mktime(0, 0, 0, $att['month'], 1));
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($att['name']) . "</td>";
                                echo "<td>" . ($att['class_name'] ? htmlspecialchars($att['class_name']) : 'N/A') . "</td>";
                                echo "<td>$month_name</td>";
                                echo "<td>{$att['total_days']}</td>";
                                echo "<td>{$att['present_days']}</td>";
                                echo "<td>{$att['absent_days']}</td>";
                                echo "<td>";
                                $color = $att['attendance_percentage'] >= 75 ? '#d4edda' : '#f8d7da';
                                echo "<span style='background: $color; padding: 5px 10px; border-radius: 3px;'>{$att['attendance_percentage']}%</span>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center'>No attendance records found</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>Attendance tracking not yet configured</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- GRADES ANALYTICS TAB -->
        <div id="grades" class="tab-content">
            <h3>Grade Analytics</h3>
            
            <div class="chart-container">
                <canvas id="gradesBySubjectChart"></canvas>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Total Grades Entered</th>
                        <th>Average Score</th>
                        <th>Highest Score</th>
                        <th>Lowest Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $subjects = $conn->query("
                        SELECT s.name,
                               COUNT(gd.id) as total_grades,
                               AVG(gd.score) as avg_score,
                               MAX(gd.score) as max_score,
                               MIN(gd.score) as min_score
                        FROM subjects s
                        LEFT JOIN grades_detailed gd ON s.id = gd.subject_id AND gd.academic_year = $year
                        GROUP BY s.id
                        ORDER BY avg_score DESC
                    ");
                    
                    while ($subject = $subjects->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$subject['name']}</td>";
                        echo "<td>{$subject['total_grades']}</td>";
                        echo "<td>" . ($subject['avg_score'] ? round($subject['avg_score'], 2) : 'N/A') . "</td>";
                        echo "<td>" . ($subject['max_score'] ?? 'N/A') . "</td>";
                        echo "<td>" . ($subject['min_score'] ?? 'N/A') . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        function switchTab(tabName) {
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
