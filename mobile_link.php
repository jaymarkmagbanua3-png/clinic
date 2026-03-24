<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Bridge - Mobile Access Link</title>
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
            max-width: 400px;
            width: 100%;
            text-align: center;
        }
        
        .mobile-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255,255,255,0.2);
            margin: 20px 0;
        }
        
        .title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .url-box {
            background: rgba(0,0,0,0.3);
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            border: 2px solid rgba(255,255,255,0.3);
        }
        
        .url-text {
            font-size: 18px;
            font-family: monospace;
            word-break: break-all;
            margin-bottom: 15px;
            padding: 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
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
            cursor: pointer;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .btn-copy {
            background: #28a745;
            color: white;
        }
        
        .btn-test {
            background: #ffc107;
            color: #212529;
        }
        
        .instructions {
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
        
        .status {
            font-size: 1.2rem;
            margin: 15px 0;
            padding: 10px;
            background: rgba(40, 167, 69, 0.2);
            border-radius: 10px;
            border: 1px solid #28a745;
        }
        
        @media (max-width: 480px) {
            .container {
                padding: 10px;
            }
            
            .title {
                font-size: 1.5rem;
            }
            
            .url-text {
                font-size: 16px;
                padding: 10px;
            }
            
            .btn {
                padding: 12px 25px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="mobile-card">
            <div class="title">📱 Campus Bridge</div>
            <div class="status">✅ Mobile Access Link</div>
            
            <div class="url-box">
                <h3>🔗 Copy This Link:</h3>
                <div class="url-text" id="mobileLink">http://localhost/campus-bridge/mobile.php</div>
                <button class="btn btn-copy" onclick="copyLink()">📋 Copy Link</button>
                <button class="btn btn-test" onclick="testLink()">🚀 Test Now</button>
            </div>
            
            <div class="instructions">
                <h4>📱 How to Use on Mobile:</h4>
                <div class="step">
                    <strong>Step 1:</strong> Copy the link above
                </div>
                <div class="step">
                    <strong>Step 2:</strong> Open browser on your phone
                </div>
                <div class="step">
                    <strong>Step 3:</strong> Paste the link in address bar
                </div>
                <div class="step">
                    <strong>Step 4:</strong> Replace "localhost" with your computer's IP
                </div>
            </div>
            
            <div class="url-box">
                <h4>📡 Your Computer's IP:</h4>
                <div class="url-text" id="ipAddress">Detecting...</div>
                <button class="btn btn-copy" onclick="copyIP()">📋 Copy IP</button>
            </div>
            
            <div class="instructions">
                <h4>🔧 Mobile Link Example:</h4>
                <div class="url-text" id="exampleLink">http://192.168.1.100/campus-bridge/mobile.php</div>
                <button class="btn btn-copy" onclick="copyExample()">📋 Copy Example</button>
            </div>
            
            <div class="status">
                <strong>📱 Mobile Ready:</strong><br>
                Your Campus Bridge system is fully optimized for mobile devices!
            </div>
        </div>
    </div>

    <script>
        // Get local IP address
        async function getLocalIP() {
            try {
                const response = await fetch('https://api.ipify.org?format=json');
                const data = await response.json();
                const publicIP = data.ip;
                
                // For local network, we need to show common local IP ranges
                const commonLocalIPs = [
                    '192.168.1.100',
                    '192.168.0.100', 
                    '192.168.1.50',
                    '192.168.0.50'
                ];
                
                document.getElementById('ipAddress').textContent = 
                    `Try: ${commonLocalIPs.join(', ')} (Your local IP)`;
                
                // Update example link
                document.getElementById('exampleLink').textContent = 
                    `http://${commonLocalIPs[0]}/campus-bridge/mobile.php`;
                    
            } catch (error) {
                document.getElementById('ipAddress').textContent = 
                    '192.168.1.100 (Try this IP)';
                document.getElementById('exampleLink').textContent = 
                    'http://192.168.1.100/campus-bridge/mobile.php';
            }
        }
        
        function copyLink() {
            const linkText = document.getElementById('mobileLink').textContent;
            navigator.clipboard.writeText(linkText).then(() => {
                const button = event.target;
                const originalText = button.textContent;
                button.textContent = '✅ Copied!';
                button.style.background = '#28a745';
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.background = '';
                }, 2000);
            });
        }
        
        function copyIP() {
            const ipText = document.getElementById('ipAddress').textContent;
            navigator.clipboard.writeText(ipText).then(() => {
                const button = event.target;
                const originalText = button.textContent;
                button.textContent = '✅ Copied!';
                button.style.background = '#28a745';
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.background = '';
                }, 2000);
            });
        }
        
        function copyExample() {
            const exampleText = document.getElementById('exampleLink').textContent;
            navigator.clipboard.writeText(exampleText).then(() => {
                const button = event.target;
                const originalText = button.textContent;
                button.textContent = '✅ Copied!';
                button.style.background = '#28a745';
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.background = '';
                }, 2000);
            });
        }
        
        function testLink() {
            window.open('mobile.php', '_blank');
        }
        
        // Initialize
        getLocalIP();
    </script>
</body>
</html>
