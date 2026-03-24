<!DOCTYPE html>
<html>
<head>
    <title>Campus Bridge - Simple Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-section { background: #f0f0f0; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .success { color: green; }
        .error { color: red; }
        .warning { color: orange; }
    </style>
</head>
<body>
    <h1>🔧 Campus Bridge - Simple Test</h1>
    
    <div class="test-section">
        <h2>📡 Server Test</h2>
        <?php
        echo "<p><strong>Current Time:</strong> " . date('Y-m-d H:i:s') . "</p>";
        echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
        echo "<p><strong>Server:</strong> " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "</p>";
        echo "<p><strong>Host:</strong> " . ($_SERVER['HTTP_HOST'] ?? 'Unknown') . "</p>";
        echo "<p><strong>Current Directory:</strong> " . __DIR__ . "</p>";
        ?>
    </div>
    
    <div class="test-section">
        <h2>📁 File Test</h2>
        <?php
        $test_files = ['config/database.php', 'index.php', 'select_role.php'];
        foreach ($test_files as $file) {
            if (file_exists($file)) {
                echo "<p class='success'>✅ $file exists</p>";
            } else {
                echo "<p class='error'>❌ $file missing</p>";
            }
        }
        ?>
    </div>
    
    <div class="test-section">
        <h2>🗄️ Database Test</h2>
        <?php
        try {
            if (file_exists('config/database.php')) {
                require_once 'config/database.php';
                if (isset($conn)) {
                    if ($conn->ping()) {
                        echo "<p class='success'>✅ Database connected</p>";
                        
                        // Test query
                        $result = $conn->query("SHOW TABLES");
                        if ($result) {
                            $tables = $result->num_rows;
                            echo "<p class='success'>✅ Found $tables database tables</p>";
                        } else {
                            echo "<p class='warning'>⚠️ No tables found - need to run setup</p>";
                        }
                    } else {
                        echo "<p class='error'>❌ Database not responding</p>";
                    }
                } else {
                    echo "<p class='error'>❌ Database connection not established</p>";
                }
            } else {
                echo "<p class='error'>❌ Database config file missing</p>";
            }
        } catch (Exception $e) {
            echo "<p class='error'>❌ Database error: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>
    
    <div class="test-section">
        <h2>🔗 Test Links</h2>
        <p><a href="index.php">🏠 Test Homepage</a></p>
        <p><a href="select_role.php">👤 Test Login</a></p>
        <p><a href="mobile.php">📱 Test Mobile</a></p>
        <p><a href="diagnostic.php">🔧 Run Full Diagnostic</a></p>
        <p><a href="setup.php">⚙️ Run Database Setup</a></p>
    </div>
    
    <div class="test-section">
        <h2>📱 Mobile Access Info</h2>
        <p><strong>For mobile access on same WiFi:</strong></p>
        <p>Replace "localhost" with your computer's IP address:</p>
        <p>http://192.168.1.100/campus-bridge/simple_test.php</p>
        <p>http://192.168.0.100/campus-bridge/simple_test.php</p>
    </div>
</body>
</html>
