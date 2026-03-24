<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Troubleshoot Campus Bridge</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            min-height: 100vh;
            color: white;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .troubleshoot-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .issue-section {
            background: rgba(255,255,255,0.05);
            padding: 20px;
            margin: 15px 0;
            border-radius: 10px;
            border-left: 4px solid #ffc107;
        }
        
        .check-item {
            display: flex;
            align-items: center;
            margin: 10px 0;
            padding: 10px;
            background: rgba(255,255,255,0.05);
            border-radius: 5px;
        }
        
        .check-icon {
            font-size: 1.5rem;
            margin-right: 15px;
            min-width: 30px;
        }
        
        .btn {
            background: white;
            color: #dc3545;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        
        .status-good {
            color: #28a745;
            font-weight: bold;
        }
        
        .status-bad {
            color: #dc3545;
            font-weight: bold;
        }
        
        .code-box {
            background: rgba(0,0,0,0.3);
            padding: 15px;
            border-radius: 8px;
            font-family: monospace;
            margin: 10px 0;
            word-break: break-all;
        }
        
        .step {
            background: rgba(255,255,255,0.05);
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 3px solid #17a2b8;
        }
        
        .error-message {
            background: rgba(220, 53, 69, 0.2);
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            border: 1px solid rgba(220, 53, 69, 0.5);
        }
        
        .success-message {
            background: rgba(40, 167, 69, 0.2);
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            border: 1px solid rgba(40, 167, 69, 0.5);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="troubleshoot-card">
            <div class="title">🔧 Campus Bridge Troubleshooting</div>
            <p>Let's identify and fix the issues with your system.</p>
            
            <div class="issue-section">
                <h3>📡 Step 1: Check Apache Server</h3>
                <div class="check-item">
                    <span class="check-icon">🔍</span>
                    <div>
                        <strong>Is Apache running?</strong><br>
                        Open XAMPP Control Panel and check if Apache is green (running)
                    </div>
                </div>
                <div class="check-item">
                    <span class="check-icon">🌐</span>
                    <div>
                        <strong>Test localhost:</strong><br>
                        Try opening: <a href="http://localhost" target="_blank" style="color: #ffc107;">http://localhost</a>
                    </div>
                </div>
            </div>
            
            <div class="issue-section">
                <h3>📁 Step 2: Check File Structure</h3>
                <div class="check-item">
                    <span class="check-icon">📂</span>
                    <div>
                        <strong>Files in correct location?</strong><br>
                        Make sure all files are in: C:\xampp\htdocs\campus-bridge\
                    </div>
                </div>
                <div class="check-item">
                    <span class="check-icon">🔐</span>
                    <div>
                        <strong>Database connection?</strong><br>
                        Check if config/database.php exists and has correct settings
                    </div>
                </div>
            </div>
            
            <div class="issue-section">
                <h3>🗄️ Step 3: Database Setup</h3>
                <div class="step">
                    <h4>Check Database Connection:</h4>
                    <p>Open this file to test database: <a href="check_database.php" target="_blank" style="color: #ffc107;">check_database.php</a></p>
                </div>
                
                <div class="step">
                    <h4>Create Database Tables:</h4>
                    <p>If database is empty, run this: <a href="setup.php" target="_blank" style="color: #ffc107;">setup.php</a></p>
                </div>
            </div>
            
            <div class="issue-section">
                <h3>👤 Step 4: Test Basic Functionality</h3>
                <div class="step">
                    <h4>Test Index Page:</h4>
                    <p>Try opening: <a href="index.php" target="_blank" style="color: #ffc107;">index.php</a></p>
                </div>
                
                <div class="step">
                    <h4>Test Login System:</h4>
                    <p>Try opening: <a href="select_role.php" target="_blank" style="color: #ffc107;">select_role.php</a></p>
                </div>
                
                <div class="step">
                    <h4>Test Mobile Access:</h4>
                    <p>Try opening: <a href="mobile.php" target="_blank" style="color: #ffc107;">mobile.php</a></p>
                </div>
            </div>
            
            <div class="issue-section">
                <h3>🐛 Common Issues & Solutions</h3>
                
                <div class="error-message">
                    <h4>❌ "Page Not Found" Error:</h4>
                    <p><strong>Cause:</strong> Apache not running or wrong file location</p>
                    <p><strong>Solution:</strong> Start Apache in XAMPP Control Panel</p>
                </div>
                
                <div class="error-message">
                    <h4>❌ "Database Connection Failed":</h4>
                    <p><strong>Cause:</strong> MySQL not running or wrong database settings</p>
                    <p><strong>Solution:</strong> Start MySQL in XAMPP, check database.php settings</p>
                </div>
                
                <div class="error-message">
                    <h4>❌ "500 Internal Server Error":</h4>
                    <p><strong>Cause:</strong> PHP error or permission issue</p>
                    <p><strong>Solution:</strong> Check PHP error logs, file permissions</p>
                </div>
                
                <div class="error-message">
                    <h4>❌ "White Screen" or "Blank Page":</h4>
                    <p><strong>Cause:</strong> PHP syntax error or missing file</p>
                    <p><strong>Solution:</strong> Check PHP error display settings</p>
                </div>
            </div>
            
            <div class="issue-section">
                <h3>🔧 Quick Fix Actions</h3>
                
                <div style="text-align: center; margin: 20px 0;">
                    <a href="check_database.php" target="_blank" class="btn btn-info">🗄️ Test Database</a>
                    <a href="setup.php" target="_blank" class="btn btn-info">⚙️ Run Setup</a>
                    <a href="index.php" target="_blank" class="btn btn-success">🏠 Test Homepage</a>
                    <a href="select_role.php" target="_blank" class="btn btn-success">👤 Test Login</a>
                </div>
            </div>
            
            <div class="issue-section">
                <h3>📱 Mobile Access Issues</h3>
                
                <div class="step">
                    <h4>If localhost doesn't work on mobile:</h4>
                    <ol>
                        <li>Find your computer's IP address</li>
                        <li>Replace "localhost" with your IP in the URL</li>
                        <li>Example: http://192.168.1.100/campus-bridge/mobile.php</li>
                        <li>Make sure phone and computer are on same WiFi</li>
                    </ol>
                </div>
                
                <div class="code-box">
                    Common IP addresses to try:<br>
                    http://192.168.1.100/campus-bridge<br>
                    http://192.168.0.100/campus-bridge<br>
                    http://192.168.1.50/campus-bridge
                </div>
            </div>
            
            <div class="issue-section">
                <h3>📞 Get Help</h3>
                
                <div class="step">
                    <h4>If nothing works, try this:</h4>
                    <ol>
                        <li>Restart XAMPP completely (stop Apache, stop MySQL, close XAMPP, reopen, start both)</li>
                        <li>Clear browser cache</li>
                        <li>Try different browser</li>
                        <li>Check Windows Firewall isn't blocking XAMPP</li>
                        <li>Make sure no other program is using port 80</li>
                    </ol>
                </div>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <h3>🎯 Test These Links in Order:</h3>
                <a href="http://localhost" target="_blank" class="btn">🌐 Test Apache</a>
                <a href="check_database.php" target="_blank" class="btn">🗄️ Check Database</a>
                <a href="index.php" target="_blank" class="btn">🏠 Test Homepage</a>
                <a href="select_role.php" target="_blank" class="btn">👤 Test Login</a>
            </div>
            
            <div class="success-message">
                <h4>💡 Pro Tip:</h4>
                <p>Start with the Apache test. If that works, move to database, then to your system. This helps identify exactly where the problem is.</p>
            </div>
        </div>
    </div>
    
    <script>
        // Auto-detect common issues
        function checkSystemStatus() {
            const issues = [];
            
            // Check if we're on localhost
            if (window.location.hostname === 'localhost') {
                console.log('Running on localhost - good for testing');
            } else {
                console.log('Not on localhost - may have access issues');
            }
            
            // Check if we're in the right directory
            if (window.location.pathname.includes('campus-bridge')) {
                console.log('In correct directory');
            } else {
                console.log('Not in campus-bridge directory');
            }
        }
        
        // Run checks
        checkSystemStatus();
    </script>
</body>
</html>
