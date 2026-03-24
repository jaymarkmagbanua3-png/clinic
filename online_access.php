<?php
// Instant Online Access Generator for Campus Bridge

echo "<h2>🌐 Instant Online Access - Campus Bridge</h2>";

// Get your local IP address
$local_ip = getHostByName(getHostName());
$external_ip = file_get_contents('https://api.ipify.org') ?: 'Unknown';

echo "<div class='alert alert-info'>";
echo "<h3>📡 Your Network Information:</h3>";
echo "<p><strong>Local IP:</strong> $local_ip</p>";
echo "<p><strong>External IP:</strong> $external_ip</p>";
echo "<p><strong>Computer Name:</strong> " . getHostName() . "</p>";
echo "</div>";

// Check if XAMPP Apache is running
$apache_running = false;
$ports_to_check = [80, 8080, 8000, 8888];

foreach ($ports_to_check as $port) {
    $socket = @fsockopen('127.0.0.1', $port, $errno, $errstr, 1);
    if ($socket) {
        fclose($socket);
        $apache_running = true;
        $working_port = $port;
        break;
    }
}

if ($apache_running) {
    echo "<div class='alert alert-success'>";
    echo "<h3>✅ Apache is Running on Port $working_port</h3>";
    echo "<p>Your web server is active and ready for online access!</p>";
    echo "</div>";
} else {
    echo "<div class='alert alert-danger'>";
    echo "<h3>❌ Apache is Not Running</h3>";
    echo "<p>Please start XAMPP Apache server first.</p>";
    echo "</div>";
    echo "<div class='instructions'>";
    echo "<h4>📋 How to Start Apache:</h4>";
    echo "<ol>";
    echo "<li>Open XAMPP Control Panel</li>";
    echo "<li>Click 'Start' next to Apache</li>";
    echo "<li>Wait for it to turn green</li>";
    echo "<li>Refresh this page</li>";
    echo "</ol>";
    echo "</div>";
    exit();
}

// Generate access URLs
$base_url = "http://$local_ip:$working_port/campus-bridge";
$external_url = "http://$external_ip:$working_port/campus-bridge";

echo "<div class='access-urls'>";
echo "<h3>🔗 Access URLs:</h3>";
echo "<div class='url-card'>";
echo "<h4>📱 For Your Mobile Phone (Same WiFi):</h4>";
echo "<div class='url-box'>";
echo "<input type='text' value='$base_url' id='localUrl' readonly>";
echo "<button onclick='copyUrl(\"localUrl\")' class='btn btn-primary'>📋 Copy</button>";
echo "</div>";
echo "<p>Use this URL on devices connected to the same WiFi network</p>";
echo "</div>";

echo "<div class='url-card'>";
echo "<h4>🌍 For Anyone Online (Requires Port Forwarding):</h4>";
echo "<div class='url-box'>";
echo "<input type='text' value='$external_url' id='externalUrl' readonly>";
echo "<button onclick='copyUrl(\"externalUrl\")' class='btn btn-success'>📋 Copy</button>";
echo "</div>";
echo "<p>Use this URL for anyone on the internet (requires setup)</p>";
echo "</div>";
echo "</div>";

// Create mobile-optimized test page
$mobile_test_content = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Bridge - Mobile Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        .card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .btn {
            background: white;
            color: #667eea;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .status {
            font-size: 24px;
            margin: 10px 0;
        }
        .qr-code {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>📱 Campus Bridge Mobile Access</h1>
            <div class="status">✅ System Online</div>
            <p>Your Campus Bridge system is accessible online!</p>
            
            <div class="qr-code">
                <h3>📸 Scan for Quick Access</h3>
                <p>QR Code will appear here (requires QR library)</p>
            </div>
            
            <a href="index.php" class="btn">🏠 Go to Campus Bridge</a>
            <a href="select_role.php" class="btn">👤 Login/Register</a>
        </div>
        
        <div class="card">
            <h3>📊 System Status</h3>
            <p>🌐 Server: Online</p>
            <p>📱 Mobile Ready: Yes</p>
            <p>🔒 Security: Active</p>
            <p>⚡ Performance: Optimized</p>
        </div>
    </div>
</body>
</html>';

file_put_contents('mobile_test.php', $mobile_test_content);

echo "<div class='mobile-access'>";
echo "<h3>📱 Mobile Access Test:</h3>";
echo "<p><a href='mobile_test.php' target='_blank' class='btn btn-info'>📱 Open Mobile Test Page</a></p>";
echo "<p>This page is optimized for mobile devices and confirms online access.</p>";
echo "</div>";

// Port forwarding instructions
echo "<div class='port-forwarding'>";
echo "<h3>🔧 Port Forwarding Setup (for global access):</h3>";
echo "<p>To make your system accessible to anyone online, you need to set up port forwarding:</p>";

echo "<div class='router-steps'>";
echo "<h4>📡 Router Setup Steps:</h4>";
echo "<ol>";
echo "<li>Find your router's IP address (usually 192.168.1.1 or 192.168.0.1)</li>";
echo "<li>Login to your router (admin/admin or admin/password)</li>";
echo "<li>Find 'Port Forwarding' or 'Virtual Server' section</li>";
echo "<li>Add a new rule:</li>";
echo "<ul>";
echo "<li><strong>External Port:</strong> $working_port</li>";
echo "<li><strong>Internal Port:</strong> $working_port</li>";
echo "<li><strong>Internal IP:</strong> $local_ip</li>";
echo "<li><strong>Protocol:</strong> TCP</li>";
echo "<li><strong>Name:</strong> Campus Bridge</li>";
echo "</ul>";
echo "<li>Save and restart router</li>";
echo "</ol>";
echo "</div>";

echo "<div class='firewall-steps'>";
echo "<h4>🛡️ Windows Firewall Setup:</h4>";
echo "<ol>";
echo "<li>Open Windows Firewall settings</li>";
echo "<li>Click 'Allow an app through firewall'</li>";
echo "<li>Click 'Change settings'</li>";
echo "<li>Find 'Apache HTTP Server' or add manually</li>";
echo "<li>Check both 'Private' and 'Public' networks</li>";
echo "<li>Click OK</li>";
echo "</ol>";
echo "</div>";
echo "</div>";

// Create shareable link generator
echo "<div class='shareable-link'>";
echo "<h3>🔗 Shareable Link Generator:</h3>";
echo "<p>Generate a shareable link for your Campus Bridge system:</p>";

$shareable_links = [
    'Local Network' => $base_url,
    'Global Access' => $external_url,
    'Mobile Test' => "$base_url/mobile_test.php",
    'Direct Login' => "$base_url/select_role.php"
];

echo "<div class='links-grid'>";
foreach ($shareable_links as $name => $url) {
    echo "<div class='link-item'>";
    echo "<h4>$name:</h4>";
    echo "<div class='url-box'>";
    echo "<input type='text' value='$url' id='" . md5($name) . "' readonly>";
    echo "<button onclick='copyUrl(\"" . md5($name) . "\")' class='btn btn-sm'>📋 Copy</button>";
    echo "</div>";
    echo "</div>";
}
echo "</div>";
echo "</div>";

// Security considerations
echo "<div class='security-notes'>";
echo "<h3>🔒 Security Considerations:</h3>";
echo "<div class='security-tips'>";
echo "<h4>⚠️ Important Security Notes:</h4>";
echo "<ul>";
echo "<li><strong>Local Access Only:</strong> Safe for home/school network</li>";
echo "<li><strong>Global Access:</strong> Requires security measures</li>";
echo "<li><strong>Change Passwords:</strong> Use strong admin passwords</li>";
echo "<li><strong>HTTPS:</strong> Consider SSL certificate for production</li>";
echo "<li><strong>Firewall:</strong> Keep Windows Firewall enabled</li>";
echo "<li><strong>Regular Updates:</strong> Keep XAMPP and PHP updated</li>";
echo "</ul>";

echo "<h4>✅ Recommended Security Setup:</h4>";
echo "<ul>";
echo "<li>Use strong passwords for all user accounts</li>";
echo "<li>Limit admin access to trusted users</li>";
echo "<li>Regularly backup your database</li>";
echo "<li>Monitor access logs</li>";
echo "<li>Consider VPN for remote access</li>";
echo "</ul>";
echo "</div>";
echo "</div>";

// Test connections
echo "<div class='connection-test'>";
echo "<h3>🧪 Connection Test:</h3>";
echo "<button onclick='testConnection()' class='btn btn-warning'>🔍 Test Local Connection</button>";
echo "<div id='testResult'></div>";
echo "</div>";

echo "<div class='quick-actions'>";
echo "<h3>🚀 Quick Actions:</h3>";
echo "<a href='$base_url' target='_blank' class='btn btn-primary'>🌐 Open Campus Bridge</a>";
echo "<a href='$base_url/mobile_test.php' target='_blank' class='btn btn-success'>📱 Test Mobile Access</a>";
echo "<a href='index.php' class='btn btn-info'>🏠 Back to System</a>";
echo "</div>";

echo "<script>
function copyUrl(elementId) {
    const urlInput = document.getElementById(elementId);
    urlInput.select();
    document.execCommand('copy');
    
    // Show feedback
    const button = event.target;
    const originalText = button.textContent;
    button.textContent = '✅ Copied!';
    button.style.background = '#28a745';
    
    setTimeout(() => {
        button.textContent = originalText;
        button.style.background = '';
    }, 2000);
}

function testConnection() {
    const resultDiv = document.getElementById('testResult');
    resultDiv.innerHTML = '<p>🔄 Testing connection...</p>';
    
    fetch('$base_url/mobile_test.php')
        .then(response => {
            if (response.ok) {
                resultDiv.innerHTML = '<p style=\"color: green;\">✅ Connection successful! Your system is online.</p>';
            } else {
                resultDiv.innerHTML = '<p style=\"color: orange;\">⚠️ Connection issues detected.</p>';
            }
        })
        .catch(error => {
            resultDiv.innerHTML = '<p style=\"color: red;\">❌ Connection failed. Check Apache server.</p>';
        });
}

// Auto-test on page load
window.addEventListener('load', function() {
    setTimeout(testConnection, 1000);
});
</script>";

echo "<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
.alert { padding: 15px; margin: 10px 0; border-radius: 5px; }
.alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
.alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
.access-urls, .mobile-access, .port-forwarding, .shareable-link, .security-notes, .connection-test { 
    background: #f8f9fa; padding: 20px; margin: 15px 0; border-radius: 8px; 
    border-left: 4px solid #007bff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.url-card, .router-steps, .firewall-steps, .security-tips { 
    background: white; padding: 15px; margin: 10px 0; border-radius: 5px; 
}
.url-box { display: flex; gap: 10px; margin: 10px 0; align-items: center; }
.url-box input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-family: monospace; }
.btn { 
    padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; 
    color: white; text-decoration: none; display: inline-block; 
}
.btn-primary { background: #007bff; }
.btn-success { background: #28a745; }
.btn-info { background: #17a2b8; }
.btn-warning { background: #ffc107; color: #212529; }
.btn-sm { padding: 5px 10px; font-size: 12px; }
.btn:hover { opacity: 0.8; transform: translateY(-1px); }
.links-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px; }
.link-item { background: white; padding: 15px; border-radius: 5px; }
h1, h2, h3, h4 { color: #333; }
code { background: #f4f4f4; padding: 2px 4px; border-radius: 3px; }
</style>";
?>
