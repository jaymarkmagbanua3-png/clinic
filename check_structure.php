<?php
$conn = new mysqli('localhost', 'root', '', 'campus_bridge');

echo "=== ATTENDANCE TABLE STRUCTURE ===\n";
$result = $conn->query("DESCRIBE attendance");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " | " . $row['Type'] . " | " . ($row['Null'] == 'YES' ? 'NULL' : 'NOT NULL') . "\n";
}

echo "\n=== GRADES TABLE STRUCTURE ===\n";
$result = $conn->query("DESCRIBE grades");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " | " . $row['Type'] . " | " . ($row['Null'] == 'YES' ? 'NULL' : 'NOT NULL') . "\n";
}

echo "\n=== USERS TABLE STRUCTURE (id column) ===\n";
$result = $conn->query("DESCRIBE users LIKE 'id'");
while ($row = $result->fetch_assoc()) {
    echo "users." . $row['Field'] . " | " . $row['Type'] . "\n";
}

// Check current FK constraints on attendance
echo "\n=== ATTENDANCE FK CONSTRAINTS ===\n";
$result = $conn->query("SELECT CONSTRAINT_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME='attendance' AND TABLE_SCHEMA='campus_bridge' AND REFERENCED_TABLE_NAME IS NOT NULL");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo $row['CONSTRAINT_NAME'] . ": " . $row['COLUMN_NAME'] . " → " . $row['REFERENCED_TABLE_NAME'] . "\n";
    }
} else {
    echo "No FK constraints found\n";
}
?>

