<?php
$conn = new mysqli('localhost', 'root', '', 'campus_bridge');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$output = "";
$output .= "=== ATTENDANCE TABLE ===\n";
$result = $conn->query("DESCRIBE attendance");
while ($row = $result->fetch_assoc()) {
    $output .= json_encode($row) . "\n";
}

$output .= "\n=== GRADES TABLE ===\n";
$result = $conn->query("DESCRIBE grades");
while ($row = $result->fetch_assoc()) {
    $output .= json_encode($row) . "\n";
}

$output .= "\n=== EXISTING FK CONSTRAINTS ===\n";
$result = $conn->query("SELECT TABLE_NAME, CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA='campus_bridge' AND REFERENCED_TABLE_NAME IS NOT NULL");
while ($row = $result->fetch_assoc()) {
    $output .= json_encode($row) . "\n";
}

file_put_contents('php://stderr', $output);
echo $output;

$conn->close();
?>
