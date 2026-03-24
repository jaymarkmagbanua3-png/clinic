<!DOCTYPE html>
<html>
<head>
    <title>Campus Bridge - Working Test</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        
        .card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .title {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .status {
            font-size: 1.5rem;
            margin: 20px 0;
            padding: 15px;
            background: rgba(40, 167, 69, 0.2);
            border-radius: 10px;
            border: 1px solid #28a745;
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
        
        .info {
            background: rgba(255,255,255,0.05);
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            text-align: left;
        }
        
        .step {
            margin: 10px 0;
            padding: 10px;
            background: rgba(255,255,255,0.05);
            border-radius: 8px;
            border-left: 3px solid #28a745;
        }
        
        .mobile-info {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
        }
        
        .url {
            background: rgba(0,0,0,0.3);
            padding: 15px;
            border-radius: 10px;
            font-family: monospace;
            margin: 10px 0;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="title">🎓 Campus Bridge</div>
            <div class="status">✅ THIS PAGE IS WORKING!</div>
            
            <p>If you can see this page, your web server is working!</p>
            
            <div class="info">
                <h3>📋 What This Means:</h3>
                <div class="step">
                    ✅ Apache/XAMPP is running
                </div>
                <div class="step">
                    ✅ PHP is working
                </div>
                <div class="step">
                    ✅ Files are in correct location
                </div>
                <div class="step">
                    ✅ Basic system is functional
                </div>
            </div>
            
            <div class="mobile-info">
                <h3>📱 Mobile Access</h3>
                <p>For mobile phone access, use these links:</p>
                <div class="url">
                    http://192.168.1.100/campus-bridge/working_test.php
                </div>
                <div class="url">
                    http://192.168.0.100/campus-bridge/working_test.php
                </div>
                <p>(Replace with your computer's IP address)</p>
            </div>
            
            <div class="info">
                <h3>🔧 If Other Pages Don't Work:</h3>
                <div class="step">
                    <strong>Problem:</strong> Database connection issues
                </div>
                <div class="step">
                    <strong>Solution:</strong> Start MySQL in XAMPP
                </div>
                <div class="step">
                    <strong>Problem:</strong> Missing files
                </div>
                <div class="step">
                    <strong>Solution:</strong> Check file locations
                </div>
            </div>
            
            <div style="margin: 30px 0;">
                <a href="index.php" class="btn">🏠 Try Main System</a>
                <a href="select_role.php" class="btn">👤 Try Login</a>
                <a href="mobile.php" class="btn">📱 Try Mobile</a>
            </div>
            
            <div class="info">
                <h3>💡 Quick Test:</h3>
                <p>Click the buttons above. If they work, great! If not, we know the specific issue.</p>
            </div>
            
            <div class="status">
                <strong>🎯 SUCCESS:</strong> Basic system is working!<br>
                Now we can fix any remaining issues.
            </div>
        </div>
    </div>
</body>
</html>
