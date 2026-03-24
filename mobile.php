<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Bridge - Mobile Access</title>
    <meta name="description" content="Access Campus Bridge School Management System from any device">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        
        .logo {
            font-size: 3rem;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .title {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .subtitle {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        
        .access-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin: 20px 0;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .status {
            font-size: 2rem;
            margin: 20px 0;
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
            width: 100%;
            max-width: 250px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn-outline:hover {
            background: white;
            color: #667eea;
        }
        
        .features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 20px 0;
        }
        
        .feature {
            background: rgba(255,255,255,0.05);
            padding: 15px;
            border-radius: 10px;
            font-size: 0.9rem;
        }
        
        .feature-icon {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .info-box {
            background: rgba(255,255,255,0.05);
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            font-size: 0.9rem;
            line-height: 1.4;
        }
        
        .device-info {
            position: fixed;
            bottom: 10px;
            right: 10px;
            background: rgba(0,0,0,0.3);
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 10px;
            }
            
            .title {
                font-size: 1.5rem;
            }
            
            .features {
                grid-template-columns: 1fr;
            }
            
            .btn {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🎓</div>
        <div class="title">Campus Bridge</div>
        <div class="subtitle">School Management System</div>
        
        <div class="access-card">
            <div class="status">✅ Online</div>
            <p>System is accessible and ready for use!</p>
            
            <a href="select_role.php" class="btn">🚀 Get Started</a>
            <a href="index.php" class="btn btn-outline">🏠 Home</a>
        </div>
        
        <div class="features">
            <div class="feature">
                <div class="feature-icon">📱</div>
                <div>Mobile Ready</div>
            </div>
            <div class="feature">
                <div class="feature-icon">👥</div>
                <div>Multi-User</div>
            </div>
            <div class="feature">
                <div class="feature-icon">🔒</div>
                <div>Secure</div>
            </div>
            <div class="feature">
                <div class="feature-icon">⚡</div>
                <div>Fast</div>
            </div>
        </div>
        
        <div class="info-box">
            <strong>📱 Mobile Access:</strong><br>
            This system is optimized for mobile devices. Use your phone or tablet to access all features including dashboard, messaging, and more.
        </div>
        
        <div class="info-box">
            <strong>👤 User Roles:</strong><br>
            • Students - View grades and assignments<br>
            • Teachers - Manage classes and students<br>
            • Parents - Monitor child's progress<br>
            • Admin - Complete system control
        </div>
    </div>
    
    <div class="device-info" id="deviceInfo"></div>
    
    <script>
        // Detect device type
        function detectDevice() {
            const userAgent = navigator.userAgent;
            let deviceType = 'Desktop';
            
            if (/Mobile|Android|iPhone|iPad/.test(userAgent)) {
                deviceType = 'Mobile';
            } else if (/Tablet|iPad/.test(userAgent)) {
                deviceType = 'Tablet';
            }
            
            return deviceType;
        }
        
        // Show device info
        document.getElementById('deviceInfo').textContent = detectDevice() + ' Device';
        
        // Add touch effects for mobile
        if ('ontouchstart' in window) {
            document.querySelectorAll('.btn').forEach(btn => {
                btn.addEventListener('touchstart', function() {
                    this.style.transform = 'scale(0.95)';
                });
                
                btn.addEventListener('touchend', function() {
                    this.style.transform = '';
                });
            });
        }
        
        // Check connection
        function checkConnection() {
            if (navigator.onLine) {
                console.log('Online - System accessible');
            } else {
                console.log('Offline - Some features may be limited');
            }
        }
        
        checkConnection();
        
        // Monitor connection changes
        window.addEventListener('online', checkConnection);
        window.addEventListener('offline', checkConnection);
    </script>
</body>
</html>
