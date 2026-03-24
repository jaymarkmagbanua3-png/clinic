<?php
// Simple System Diagnostic Tool

echo "<h2>🔧 Campus Bridge - System Diagnostic</h2>";

// Check 1: Apache/Server Status
echo "<div class='check-section'>";
echo "<h3>📡 Server Status Check</h3>";

$server_software = $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown';
$server_name = $_SERVER['SERVER_NAME'] ?? 'Unknown';
$request_uri = $_SERVER['REQUEST_URI'] ?? 'Unknown';

echo "<p><strong>Server Software:</strong> $server_software</p>";
echo "<p><strong>Server Name:</strong> $server_name</p>";
echo "<p><strong>Request URI:</strong> $request_uri</p>";

if ($server_name === 'localhost' || $server_name === '127.0.0.1') {
    echo "<p style='color: green;'>✅ Running on localhost</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Not on localhost - may have access issues</p>";
}
echo "</div>";

// Check 2: PHP Version and Extensions
echo "<div class='check-section'>";
echo "<h3>⚙️ PHP Configuration Check</h3>";

$php_version = phpversion();
echo "<p><strong>PHP Version:</strong> $php_version</p>";

$required_extensions = ['mysqli', 'session', 'json'];
$missing_extensions = [];

foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p style='color: green;'>✅ $ext extension loaded</p>";
    } else {
        echo "<p style='color: red;'>❌ $ext extension missing</p>";
        $missing_extensions[] = $ext;
    }
}

if (!empty($missing_extensions)) {
    echo "<p style='color: red;'><strong>Missing extensions will cause system failure!</strong></p>";
}
echo "</div>";

// Check 3: Database Connection
echo "<div class='check-section'>";
echo "<h3>🗄️ Database Connection Check</h3>";

$database_status = 'Not tested';
$database_error = '';

try {
    require_once 'config/database.php';
    if (isset($conn) && $conn->ping()) {
        echo "<p style='color: green;'>✅ Database connection successful</p>";
        
        // Test basic query
        $test_query = $conn->query("SELECT 1");
        if ($test_query) {
            echo "<p style='color: green;'>✅ Database query test passed</p>";
            $database_status = 'Connected';
        } else {
            echo "<p style='color: red;'>❌ Database query failed</p>";
            $database_status = 'Query Failed';
        }
    } else {
        echo "<p style='color: red;'>❌ Database connection failed</p>";
        $database_status = 'Connection Failed';
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
    $database_status = 'Error';
}

echo "<p><strong>Database Status:</strong> $database_status</p>";
echo "</div>";

// Check 4: Required Files
echo "<div class='check-section'>";
echo "<h3>📁 Required Files Check</h3>";

$required_files = [
    'config/database.php' => 'Database configuration',
    'includes/header.php' => 'Header component',
    'includes/footer.php' => 'Footer component',
    'index.php' => 'Main homepage',
    'select_role.php' => 'Role selection',
    'login.php' => 'Login page',
    'admin/dashboard.php' => 'Admin dashboard',
    'teacher/dashboard.php' => 'Teacher dashboard',
    'student/dashboard.php' => 'Student dashboard',
    'parent/dashboard.php' => 'Parent dashboard'
];

$missing_files = [];
$existing_files = [];

foreach ($required_files as $file => $description) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✅ $file - $description</p>";
        $existing_files[] = $file;
    } else {
        echo "<p style='color: red;'>❌ $file - $description (MISSING)</p>";
        $missing_files[] = $file;
    }
}

echo "<p><strong>Files Found:</strong> " . count($existing_files) . "</p>";
echo "<p><strong>Files Missing:</strong> " . count($missing_files) . "</p>";
echo "</div>";

// Check 5: Directory Structure
echo "<div class='check-section'>";
echo "<h3>📂 Directory Structure Check</h3>";

$required_dirs = ['admin', 'teacher', 'student', 'parent', 'includes', 'config', 'assets', 'js'];

foreach ($required_dirs as $dir) {
    if (is_dir($dir)) {
        echo "<p style='color: green;'>✅ $dir/ directory exists</p>";
    } else {
        echo "<p style='color: red;'>❌ $dir/ directory missing</p>";
    }
}
echo "</div>";

// Check 6: Session Status
echo "<div class='check-section'>";
echo "<h3>🔐 Session Check</h3>";

if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<p style='color: green;'>✅ Session is active</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Session not active</p>";
}

echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Session Save Path:</strong> " . session_save_path() . "</p>";
echo "</div>";

// Overall Status
echo "<div class='check-section'>";
echo "<h3>📊 Overall System Status</h3>";

$issues = [];
if (!empty($missing_extensions)) $issues[] = 'Missing PHP extensions';
if ($database_status !== 'Connected') $issues[] = 'Database problems';
if (!empty($missing_files)) $issues[] = 'Missing files';

if (empty($issues)) {
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 8px;'>";
    echo "<h4 style='color: #155724;'>✅ System Status: GOOD</h4>";
    echo "<p>Your system appears to be properly configured!</p>";
    echo "<p><strong>Next steps:</strong></p>";
    echo "<ol>";
    echo "<li>Test your system: <a href='index.php'>Go to Homepage</a></li>";
    echo "<li>Test login: <a href='select_role.php'>Go to Login</a></li>";
    echo "<li>Test mobile: <a href='mobile.php'>Go to Mobile</a></li>";
    echo "</ol>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px;'>";
    echo "<h4 style='color: #721c24;'>❌ System Status: ISSUES FOUND</h4>";
    echo "<p><strong>Issues detected:</strong></p>";
    echo "<ul>";
    foreach ($issues as $issue) {
        echo "<li>$issue</li>";
    }
    echo "</ul>";
    echo "</div>";
}
echo "</div>";

// Quick Fix Buttons
echo "<div class='check-section'>";
echo "<h3>🔧 Quick Fix Actions</h3>";

echo "<div style='text-align: center; margin: 20px 0;'>";

if ($database_status !== 'Connected') {
    echo "<a href='setup.php' class='fix-btn'>🗄️ Run Database Setup</a> ";
}

if (!empty($missing_files)) {
    echo "<a href='create_missing_files.php' class='fix-btn'>📁 Create Missing Files</a> ";
}

echo "<a href='index.php' class='fix-btn'>🏠 Test Homepage</a> ";
echo "<a href='select_role.php' class='fix-btn'>👤 Test Login</a> ";
echo "<a href='mobile.php' class='fix-btn'>📱 Test Mobile</a>";

echo "</div>";
echo "</div>";

// Create missing files fix
if (!empty($missing_files)) {
    echo "<div class='check-section'>";
    echo "<h3>📝 Missing Files Details:</h3>";
    echo "<p>The following files are missing and need to be created:</p>";
    echo "<ul>";
    foreach ($missing_files as $file) {
        echo "<li><code>$file</code></li>";
    }
    echo "</ul>";
    echo "</div>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background: #f5f5f5;
    color: #333;
}

.check-section {
    background: white;
    padding: 20px;
    margin: 15px 0;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border-left: 4px solid #007bff;
}

h2, h3 {
    color: #333;
}

.fix-btn {
    background: #007bff;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    margin: 5px;
    display: inline-block;
    transition: all 0.3s ease;
}

.fix-btn:hover {
    background: #0056b3;
    transform: translateY(-1px);
}

code {
    background: #f4f4f4;
    padding: 2px 4px;
    border-radius: 3px;
    font-family: monospace;
}
</style>
