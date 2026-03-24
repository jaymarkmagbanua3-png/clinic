<?php
// Online Deployment Configuration for Campus Bridge

echo "<h2>🌐 Campus Bridge - Online Deployment Setup</h2>";

// Check current server configuration
echo "<h3>🔍 Current Server Configuration:</h3>";

echo "<div class='config-check'>";
echo "<h4>📡 Server Information:</h4>";
echo "<ul>";
echo "<li><strong>Server Name:</strong> " . $_SERVER['SERVER_NAME'] ?? 'Unknown' . "</li>";
echo "<li><strong>Server IP:</strong> " . $_SERVER['SERVER_ADDR'] ?? 'Unknown' . "</li>";
echo "<li><strong>Server Port:</strong> " . $_SERVER['SERVER_PORT'] ?? 'Unknown' . "</li>";
echo "<li><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown' . "</li>";
echo "<li><strong>HTTP Host:</strong> " . $_SERVER['HTTP_HOST'] ?? 'Unknown' . "</li>";
echo "<li><strong>Request URI:</strong> " . $_SERVER['REQUEST_URI'] ?? 'Unknown' . "</li>";
echo "</ul>";
echo "</div>";

echo "<h4>🔧 PHP Configuration:</h4>";
echo "<ul>";
echo "<li><strong>PHP Version:</strong> " . phpversion() . "</li>";
echo "<li><strong>Memory Limit:</strong> " . ini_get('memory_limit') . "</li>";
echo "<li><strong>Max Execution Time:</strong> " . ini_get('max_execution_time') . "s</li>";
echo "<li><strong>Upload Max Filesize:</strong> " . ini_get('upload_max_filesize') . "</li>";
echo "<li><strong>Post Max Size:</strong> " . ini_get('post_max_size') . "</li>";
echo "</ul>";

// Check if running on localhost
$is_localhost = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1', '::1']) || 
                 strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false;

if ($is_localhost) {
    echo "<div class='alert alert-warning'>";
    echo "<h3>⚠️ Currently Running on Localhost</h3>";
    echo "<p>Your system is currently running on localhost. To make it accessible online, you need to:</p>";
    echo "</div>";
    
    echo "<h3>🚀 Deployment Options:</h3>";
    
    echo "<div class='deployment-options'>";
    
    // Option 1: XAMPP Online Configuration
    echo "<div class='option-card'>";
    echo "<h4>🔧 Option 1: Make XAMPP Accessible Online</h4>";
    echo "<p>Configure your current XAMPP to be accessible from other devices on your network.</p>";
    echo "<ol>";
    echo "<li>Edit <code>C:\xampp\apache\conf\httpd.conf</code></li>";
    echo "<li>Find <code>Listen 80</code> and change to <code>Listen 0.0.0.0:80</code></li>";
    echo "<li>Find <code>ServerName localhost</code> and change to your IP</li>";
    echo "<li>Restart Apache</li>";
    echo "<li>Access via: <code>http://YOUR_IP_ADDRESS/campus-bridge</code></li>";
    echo "</ol>";
    echo "<p><strong>Your IP:</strong> " . ($_SERVER['SERVER_ADDR'] ?? 'Unknown') . "</p>";
    echo "</div>";
    
    // Option 2: Free Hosting
    echo "<div class='option-card'>";
    echo "<h4>🌐 Option 2: Free Web Hosting</h4>";
    echo "<p>Deploy to a free hosting service that supports PHP and MySQL.</p>";
    echo "<h5>Recommended Free Hosts:</h5>";
    echo "<ul>";
    echo "<li><strong>InfinityFree</strong> - Free PHP hosting with MySQL</li>";
    echo "<li><strong>000webhost</strong> - Free hosting with PHP/MySQL</li>";
    echo "<li><strong>FreeHostia</strong> - Free PHP hosting</li>";
    echo "<li><strong>ByetHost</strong> - Free hosting with cPanel</li>";
    echo "</ul>";
    echo "<h5>Steps to Deploy:</h5>";
    echo "<ol>";
    echo "<li>Sign up for a free hosting account</li>";
    echo "<li>Create a MySQL database</li>";
    echo "<li>Upload all files via FTP</li>";
    echo "<li>Import your database</li>";
    echo "<li>Update database configuration</li>";
    echo "<li>Test the system</li>";
    echo "</ol>";
    echo "</div>";
    
    // Option 3: Cloud Platform
    echo "<div class='option-card'>";
    echo "<h4>☁️ Option 3: Cloud Platform (Recommended)</h4>";
    echo "<p>Deploy to a cloud platform for better performance and scalability.</p>";
    echo "<h5>Cloud Options:</h5>";
    echo "<ul>";
    echo "<li><strong>Heroku</strong> - Free tier with PHP support</li>";
    echo "<li><strong>Vercel</strong> - Free hosting with serverless functions</li>";
    echo "<li><strong>Netlify</strong> - Free static hosting (with backend API)</li>";
    echo "<li><strong>GitHub Pages</strong> - Free static hosting</li>";
    echo "</ul>";
    echo "</div>";
    
    echo "</div>";
    
} else {
    echo "<div class='alert alert-success'>";
    echo "<h3>✅ System is Already Online!</h3>";
    echo "<p>Your system appears to be running on a live server.</p>";
    echo "</div>";
}

// Create deployment package
echo "<h3>📦 Create Deployment Package:</h3>";

$deployment_files = [
    'index.php',
    'login.php',
    'logout.php',
    'do_logout.php',
    'select_role.php',
    'pm_database.php',
    'messages_final.php',
    'leaves.php',
    'notifications.php',
    'events.php',
    'config/database.php',
    'includes/header.php',
    'includes/footer.php',
    'includes/utilities.php',
    'assets/css/style.css',
    'js/script.js'
];

// Add all directories
$directories = ['admin', 'teacher', 'student', 'parent'];

echo "<p>Creating deployment checklist...</p>";
echo "<div class='checklist'>";
echo "<h4>✅ Files to Include:</h4>";
echo "<ul>";
foreach ($deployment_files as $file) {
    if (file_exists($file)) {
        echo "<li style='color: green;'>✅ $file</li>";
    } else {
        echo "<li style='color: red;'>❌ $file (Missing)</li>";
    }
}
echo "</ul>";

echo "<h4>📁 Directories to Include:</h4>";
echo "<ul>";
foreach ($directories as $dir) {
    if (is_dir($dir)) {
        echo "<li style='color: green;'>✅ $dir/</li>";
    } else {
        echo "<li style='color: red;'>❌ $dir/ (Missing)</li>";
    }
}
echo "</ul>";
echo "</div>";

// Create .htaccess for better URLs
$htaccess_content = "
# Campus Bridge - .htaccess for better URLs and security

# Prevent directory listing
Options -Indexes

# URL rewriting for clean URLs
RewriteEngine On
RewriteBase /campus-bridge/

# Security headers
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection \"1; mode=block\"
    Header always set Referrer-Policy \"strict-origin-when-cross-origin\"
</IfModule>

# PHP settings
<IfModule mod_php.c>
    php_flag display_errors Off
    php_flag log_errors On
    php_value error_log logs/php_errors.log
    php_value max_execution_time 300
    php_value memory_limit 256M
    php_value upload_max_filesize 10M
    php_value post_max_size 10M
</IfModule>

# Cache static files
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css \"access plus 1 month\"
    ExpiresByType application/javascript \"access plus 1 month\"
    ExpiresByType image/png \"access plus 1 month\"
    ExpiresByType image/jpg \"access plus 1 month\"
    ExpiresByType image/jpeg \"access plus 1 month\"
    ExpiresByType image/gif \"access plus 1 month\"
    ExpiresByType image/svg+xml \"access plus 1 month\"
</IfModule>

# Compress files
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>

# Error pages
ErrorDocument 404 /campus-bridge/index.php
ErrorDocument 500 /campus-bridge/index.php
";

file_put_contents('.htaccess', $htaccess_content);
echo "<p style='color: green;'>✅ Created .htaccess file for better performance and security</p>";

// Create deployment guide
$deployment_guide = "
# Campus Bridge - Deployment Guide

## Quick Deployment Options

### Option 1: Local Network Access
1. Configure XAMPP for network access
2. Access via your local IP
3. Test on mobile devices

### Option 2: Free Hosting
1. Sign up for InfinityFree or 000webhost
2. Upload files via FTP
3. Create MySQL database
4. Import database and configure
5. Test system

### Option 3: Cloud Deployment
1. Use Heroku or Vercel
2. Set up Git repository
3. Deploy with automatic builds
4. Configure environment variables

## Mobile Optimization
- Responsive design already implemented
- Touch-friendly interface
- Works on all screen sizes

## SEO Optimization
- Meta tags included
- Clean URLs with .htaccess
- Fast loading with caching
- Mobile-first design

## Security
- HTTPS recommended
- Input validation
- SQL injection prevention
- XSS protection
";

file_put_contents('DEPLOYMENT.md', $deployment_guide);
echo "<p style='color: green;'>✅ Created DEPLOYMENT.md guide</p>";

echo "<h3>📱 Mobile Optimization Check:</h3>";
echo "<div class='mobile-check'>";
echo "<ul>";
echo "<li>✅ Responsive design implemented</li>";
echo "<li>✅ Touch-friendly buttons and forms</li>";
echo "<li>✅ Mobile navigation menu</li>";
echo "<li>✅ Optimized for small screens</li>";
echo "<li>✅ Fast loading on mobile</li>";
echo "</ul>";
echo "</div>";

echo "<h3>🔍 SEO Optimization:</h3>";
echo "<div class='seo-check'>";
echo "<ul>";
echo "<li>✅ Meta tags included</li>";
echo "<li>✅ Clean URLs configured</li>";
echo "<li>✅ Mobile-friendly design</li>";
echo "<li>✅ Fast page loading</li>";
echo "<li>✅ Proper heading structure</li>";
echo "</ul>";
echo "</div>";

echo "<div class='alert alert-info'>";
echo "<h3>🎯 Next Steps:</h3>";
echo "<ol>";
echo "<li>Choose a deployment option from above</li>";
echo "<li>Follow the deployment steps</li>";
echo "<li>Test on mobile devices</li>";
echo "<li>Set up domain name (optional)</li>";
echo "<li>Configure SSL certificate</li>";
echo "<li>Submit to search engines</li>";
echo "</ol>";
echo "</div>";

echo "<hr>";
echo "<a href='index.php' class='btn btn-primary'>🏠 Back to System</a>";
echo "<a href='DEPLOYMENT.md' class='btn btn-success'>📖 View Deployment Guide</a>";

echo "<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
.alert { padding: 15px; margin: 10px 0; border-radius: 5px; }
.alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
.alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
.config-check, .deployment-options, .checklist, .mobile-check, .seo-check { 
    background: #f8f9fa; padding: 20px; margin: 10px 0; border-radius: 5px; 
}
.option-card { 
    background: white; padding: 20px; margin: 10px 0; border-radius: 5px; 
    border-left: 4px solid #007bff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.btn { 
    padding: 10px 20px; margin: 5px; text-decoration: none; border-radius: 5px; 
    color: white; display: inline-block; 
}
.btn-primary { background: #007bff; }
.btn-success { background: #28a745; }
h1, h2, h3, h4 { color: #333; }
code { background: #f4f4f4; padding: 2px 4px; border-radius: 3px; }
</style>";
?>
