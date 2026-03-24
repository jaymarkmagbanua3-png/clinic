<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Campus Bridge Links</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .link-card {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .link-box {
            display: flex;
            gap: 10px;
            align-items: center;
            margin: 10px 0;
        }
        .link-box input {
            flex: 1;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-family: monospace;
            background: #f9f9f9;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn:hover { transform: translateY(-1px); }
        .status { padding: 10px; border-radius: 5px; margin: 10px 0; }
        .status-online { background: #d4edda; color: #155724; }
        .status-offline { background: #f8d7da; color: #721c24; }
        .alert { padding: 15px; border-radius: 5px; margin: 10px 0; }
        .alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <h1>🔗 Your Campus Bridge Links</h1>
    
    <div class="alert alert-info">
        <h3>📱 Quick Access Links</h3>
        <p>Here are your direct links to access Campus Bridge from any device:</p>
    </div>

    <div class="link-card">
        <h3>📱 Mobile Access Link</h3>
        <p><strong>Perfect for phones and tablets</strong></p>
        <div class="link-box">
            <input type="text" value="http://localhost/campus-bridge/mobile.php" id="mobileLink" readonly>
            <button class="btn btn-primary" onclick="copyLink('mobileLink')">📋 Copy</button>
        </div>
        <a href="mobile.php" target="_blank" class="btn btn-success">🚀 Test Now</a>
    </div>

    <div class="link-card">
        <h3>🏠 Main System Link</h3>
        <p><strong>Full Campus Bridge system</strong></p>
        <div class="link-box">
            <input type="text" value="http://localhost/campus-bridge/" id="mainLink" readonly>
            <button class="btn btn-primary" onclick="copyLink('mainLink')">📋 Copy</button>
        </div>
        <a href="index.php" target="_blank" class="btn btn-success">🚀 Test Now</a>
    </div>

    <div class="link-card">
        <h3>👤 Direct Login Link</h3>
        <p><strong>Go straight to login page</strong></p>
        <div class="link-box">
            <input type="text" value="http://localhost/campus-bridge/select_role.php" id="loginLink" readonly>
            <button class="btn btn-primary" onclick="copyLink('loginLink')">📋 Copy</button>
        </div>
        <a href="select_role.php" target="_blank" class="btn btn-success">🚀 Test Now</a>
    </div>

    <div class="alert alert-warning">
        <h3>⚠️ Important: Google Search Status</h3>
        <p><strong>Current Status:</strong> Your system is on localhost - Google CANNOT search or find localhost links.</p>
        <p><strong>Problem:</strong> Links like "http://localhost/..." only work on your computer.</p>
        <p><strong>Solution:</strong> You need to deploy online first.</p>
    </div>

    <div class="link-card">
        <h3>🌐 How to Make Links Searchable</h3>
        
        <h4>Option 1: Free Hosting (Easiest)</h4>
        <ol>
            <li>Sign up for <a href="https://infinityfree.net" target="_blank">InfinityFree</a> (free)</li>
            <li>Create a free domain (they provide one)</li>
            <li>Upload your campus-bridge files</li>
            <li>Your link becomes: <code>https://yoursite.infinityfree.net</code></li>
            <li>Submit to Google Search Console</li>
        </ol>

        <h4>Option 2: Local Network Access</h4>
        <ol>
            <li>Find your computer's IP address</li>
            <li>Link becomes: <code>http://192.168.x.x/campus-bridge</code></li>
            <li>Works for anyone on same WiFi</li>
            <li>Still NOT searchable by Google</li>
        </ol>

        <h4>Option 3: Global Access</h4>
        <ol>
            <li>Set up port forwarding on your router</li>
            <li>Link becomes: <code>http://YOUR_PUBLIC_IP/campus-bridge</code></li>
            <li>Anyone can access worldwide</li>
            <li>Can be submitted to Google</li>
        </ol>
    </div>

    <div class="link-card">
        <h3>🔍 Search Engine Submission</h3>
        <p>Once your system is online, submit it here:</p>
        
        <h4>Google Search Console:</h4>
        <ol>
            <li>Go to <a href="https://search.google.com/search-console" target="_blank">Google Search Console</a></li>
            <li>Add your website URL</li>
            <li>Verify ownership</li>
            <li>Submit sitemap: <code>yourdomain.com/sitemap.xml</code></li>
        </ol>

        <h4>Bing Webmaster Tools:</h4>
        <ol>
            <li>Go to <a href="https://www.bing.com/webmasters" target="_blank">Bing Webmaster Tools</a></li>
            <li>Add your website</li>
            <li>Submit sitemap</li>
        </ol>
    </div>

    <div class="alert alert-success">
        <h3>🎯 Quick Start Summary</h3>
        <ol>
            <li><strong>Test your system:</strong> Use the localhost links above</li>
            <li><strong>Deploy online:</strong> Use InfinityFree or similar hosting</li>
            <li><strong>Get real domain:</strong> Your system will have a proper URL</li>
            <li><strong>Submit to Google:</strong> Use Search Console</li>
            <li><strong>Wait 2-4 weeks:</strong> Google will index your site</li>
        </ol>
        <p><strong>Result:</strong> Your Campus Bridge will appear in Google search results!</p>
    </div>

    <div class="link-card">
        <h3>📱 Test Your Mobile Access</h3>
        <p>Right now, you can test mobile access on your phone:</p>
        <ol>
            <li>Open this page on your computer: <code>http://localhost/campus-bridge/your_links.php</code></li>
            <li>Copy the "Mobile Access Link"</li>
            <li>On your phone, connect to same WiFi</li>
            <li>Replace "localhost" with your computer's IP address</li>
            <li>Paste in mobile browser - it will work!</li>
        </ol>
        
        <div class="status status-online">
            <strong>✅ Mobile Ready:</strong> Your system is fully optimized for mobile devices
        </div>
    </div>

    <script>
        function copyLink(elementId) {
            const input = document.getElementById(elementId);
            input.select();
            document.execCommand('copy');
            
            const button = event.target;
            const originalText = button.textContent;
            button.textContent = '✅ Copied!';
            button.style.background = '#28a745';
            
            setTimeout(() => {
                button.textContent = originalText;
                button.style.background = '';
            }, 2000);
        }
        
        // Show current IP address for mobile testing
        fetch('https://api.ipify.org?format=json')
            .then(response => response.json())
            .then(data => {
                const ipInfo = document.createElement('div');
                ipInfo.className = 'alert alert-info';
                ipInfo.innerHTML = '<h4>📡 Your IP for Mobile Testing:</h4><p>Replace "localhost" with: <strong>' + data.ip + '</strong> when testing on other devices on your network.</p>';
                document.body.insertBefore(ipInfo, document.body.children[1]);
            })
            .catch(err => console.log('Could not fetch IP'));
    </script>
</body>
</html>
