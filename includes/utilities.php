<?php
/**
 * Campus Bridge - Educational Utilities
 * Functions for attendance calculation, grading, etc.
 */

/**
 * Calculate attendance percentage for a student
 */
function calculateAttendancePercentage($student_id, $conn, $month = null, $year = null) {
    if (!$month) $month = date('m');
    if (!$year) $year = date('Y');
    
    // Get number of days in the month
    $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    
    // Count present days (exclude weekends and holidays)
    $stmt = $conn->prepare("
        SELECT COUNT(*) as present_days 
        FROM attendance 
        WHERE student_id = ? 
        AND MONTH(attendance_date) = ? 
        AND YEAR(attendance_date) = ? 
        AND status = 'Present'
    ");
    
    $stmt->bind_param("iii", $student_id, $month, $year);
    $stmt->execute();
    $present_days = $stmt->get_result()->fetch_assoc()['present_days'] ?? 0;
    $stmt->close();
    
    // Count total days marked (school days only)
    $stmt = $conn->prepare("
        SELECT COUNT(*) as total_days 
        FROM attendance 
        WHERE student_id = ? 
        AND MONTH(attendance_date) = ? 
        AND YEAR(attendance_date) = ?
    ");
    
    $stmt->bind_param("iii", $student_id, $month, $year);
    $stmt->execute();
    $total_days = $stmt->get_result()->fetch_assoc()['total_days'] ?? 0;
    $stmt->close();
    
    if ($total_days == 0) return 0;
    
    $percentage = round(($present_days / $total_days) * 100, 2);
    
    // Update or insert into attendance_summary
    $stmt = $conn->prepare("
        INSERT INTO attendance_summary (student_id, academic_year, month, total_days, present_days, absent_days, attendance_percentage)
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
        total_days = VALUES(total_days),
        present_days = VALUES(present_days),
        absent_days = VALUES(absent_days),
        attendance_percentage = VALUES(attendance_percentage)
    ");
    
    $absent_days = $total_days - $present_days;
    $stmt->bind_param("iiiiiii", $student_id, $year, $month, $total_days, $present_days, $absent_days, $percentage);
    $stmt->execute();
    $stmt->close();
    
    return $percentage;
}

/**
 * Get yearly attendance summary
 */
function getYearlyAttendance($student_id, $conn, $year = null) {
    if (!$year) $year = date('Y');
    
    $stmt = $conn->prepare("
        SELECT month, total_days, present_days, attendance_percentage
        FROM attendance_summary
        WHERE student_id = ? AND academic_year = ?
        ORDER BY month ASC
    ");
    
    $stmt->bind_param("ii", $student_id, $year);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    return $result;
}

/**
 * Calculate weighted final grade for a student
 */
function calculateWeightedGrade($student_id, $subject_id, $teacher_id, $conn, $semester = 1, $year = null) {
    if (!$year) $year = date('Y');
    
    // Get grade weights for this subject
    $stmt = $conn->prepare("
        SELECT assessment_type, weight_percentage
        FROM grade_weights
        WHERE teacher_id = ? AND subject_id = ? AND semester = ? AND academic_year = ?
    ");
    
    $stmt->bind_param("iiii", $teacher_id, $subject_id, $semester, $year);
    $stmt->execute();
    $weights = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    if (empty($weights)) {
        // If no weights defined, calculate simple average
        $stmt = $conn->prepare("
            SELECT AVG(score) as average
            FROM grades_detailed
            WHERE student_id = ? AND subject_id = ? AND teacher_id = ? AND semester = ? AND academic_year = ?
        ");
        
        $stmt->bind_param("iiiii", $student_id, $subject_id, $teacher_id, $semester, $year);
        $stmt->execute();
        $avg = $stmt->get_result()->fetch_assoc()['average'] ?? 0;
        $stmt->close();
        
        return round($avg, 2);
    }
    
    // Calculate weighted average
    $weighted_total = 0;
    $weight_sum = 0;
    
    foreach ($weights as $weight) {
        $stmt = $conn->prepare("
            SELECT AVG(score) as type_average
            FROM grades_detailed
            WHERE student_id = ? AND subject_id = ? AND teacher_id = ? 
            AND assessment_type = ? AND semester = ? AND academic_year = ?
        ");
        
        $stmt->bind_param("iiisii", $student_id, $subject_id, $teacher_id, $weight['assessment_type'], $semester, $year);
        $stmt->execute();
        $type_avg = $stmt->get_result()->fetch_assoc()['type_average'] ?? 0;
        $stmt->close();
        
        $weighted_total += ($type_avg * ($weight['weight_percentage'] / 100));
        $weight_sum += $weight['weight_percentage'];
    }
    
    if ($weight_sum == 0) return 0;
    
    return round($weighted_total, 2);
}

/**
 * Get all subjects for a grade/section
 */
function getSubjectsForClass($grade_level, $section, $conn) {
    // Default subjects for all grades
    $stmt = $conn->prepare("SELECT id, name, code FROM subjects ORDER BY name");
    $stmt->execute();
    $subjects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    return $subjects;
}

/**
 * Get student's all grades for reporting
 */
function getStudentGradesSummary($student_id, $conn, $semester = 1, $year = null) {
    if (!$year) $year = date('Y');
    
    $stmt = $conn->prepare("
        SELECT 
            s.name as subject_name,
            s.code as subject_code,
            AVG(gd.score) as average_score,
            COUNT(DISTINCT gd.assessment_type) as assessment_count,
            GROUP_CONCAT(DISTINCT gd.assessment_type) as assessment_types
        FROM grades_detailed gd
        JOIN subjects s ON gd.subject_id = s.id
        WHERE gd.student_id = ? AND gd.semester = ? AND gd.academic_year = ?
        GROUP BY gd.subject_id, s.name, s.code
        ORDER BY s.name
    ");
    
    $stmt->bind_param("iii", $student_id, $semester, $year);
    $stmt->execute();
    $grades = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    return $grades;
}

/**
 * Get grade remarks
 */
function getGradeRemarks($score) {
    if ($score >= 90) return 'Excellent';
    if ($score >= 80) return 'Very Good';
    if ($score >= 70) return 'Good';
    if ($score >= 60) return 'Satisfactory';
    if ($score >= 50) return 'Needs Improvement';
    return 'Failing';
}

/**
 * Get all children for a parent
 */
function getParentChildren($parent_id, $conn) {
    if (!$parent_id || $parent_id <= 0) {
        return array();
    }
    
    try {
        $stmt = $conn->prepare("
            SELECT DISTINCT
                psl.student_id,
                u.id as user_id,
                u.full_name as student_name,
                c.year_level,
                c.section
            FROM parent_student_link psl
            JOIN users u ON psl.student_id = u.id
            LEFT JOIN student_class_enrollment sce ON psl.student_id = sce.student_id AND sce.academic_year = YEAR(NOW())
            LEFT JOIN classes c ON sce.class_id = c.id
            WHERE psl.parent_id = ?
            ORDER BY u.full_name
        ");
        
        if (!$stmt) {
            return array();
        }
        
        $stmt->bind_param("i", $parent_id);
        if (!$stmt->execute()) {
            return array();
        }
        
        $result = $stmt->get_result();
        $children = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        
        return $children ?? array();
    } catch (Exception $e) {
        error_log("Error in getParentChildren: " . $e->getMessage());
        return array();
    }
}

/**
 * Log audit trail
 */
function logAudit($user_id, $action, $table_name, $record_id, $old_value, $new_value, $conn) {
    $stmt = $conn->prepare("
        INSERT INTO audit_log (user_id, action, table_name, record_id, old_value, new_value)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $old_val_json = json_encode($old_value);
    $new_val_json = json_encode($new_value);
    
    $stmt->bind_param("isisis", $user_id, $action, $table_name, $record_id, $old_val_json, $new_val_json);
    return $stmt->execute();
}

// ============ ENHANCED VALIDATION FUNCTIONS ============

/**
 * Validate email format
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number
 */
function validate_phone($phone) {
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return strlen($phone) >= 7;
}

/**
 * Validate date range
 */
function validate_date_range($start_date, $end_date) {
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    return $start <= $end;
}

/**
 * Validate grade score
 */
function validate_grade($score, $max_score = 100) {
    $score = floatval($score);
    $max_score = floatval($max_score);
    return $score >= 0 && $score <= $max_score;
}

/**
 * Get performance rating
 */
function get_performance_rating($average_grade) {
    if ($average_grade >= 85) return "Excellent";
    if ($average_grade >= 70) return "Good";
    if ($average_grade >= 50) return "Average";
    return "Low";
}

/**
 * Send notification
 */
function send_notification($conn, $recipient_id, $title, $message, $notification_type = 'General', $sender_id = null) {
    $stmt = $conn->prepare("
        INSERT INTO notifications (recipient_id, sender_id, title, message, notification_type)
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $stmt->bind_param("iisss", $recipient_id, $sender_id, $title, $message, $notification_type);
    return $stmt->execute();
}

/**
 * Check if device is mobile
 */
function is_mobile() {
    return preg_match('/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wii|windows ce)/i', $_SERVER['HTTP_USER_AGENT']);
}

?>
