<?php
// SEO Guide for Campus Bridge - How to Make Your System Searchable

echo "<h2>🔍 How to Make Your Campus Bridge System Searchable</h2>";

// Check current system status
$system_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];

echo "<div class='alert alert-info'>";
echo "<h3>🌐 Your System URL:</h3>";
echo "<p><code>$base_url</code></p>";
echo "<p><strong>Current Page:</strong> <code>$system_url</code></p>";
echo "</div>";

// Check if system is online or localhost
$is_localhost = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1', '::1']) || 
                 strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false;

if ($is_localhost) {
    echo "<div class='alert alert-warning'>";
    echo "<h3>⚠️ Important: Your System is on Localhost</h3>";
    echo "<p>Your system is currently running on localhost, which means:</p>";
    echo "<ul>";
    echo "<li>❌ Google cannot index localhost websites</li>";
    echo "<li>❌ Only you can access it on your computer</li>";
    echo "<li>❌ It won't appear in search results</li>";
    echo "</ul>";
    echo "<p><strong>Solution:</strong> You need to deploy your system online first.</p>";
    echo "</div>";
} else {
    echo "<div class='alert alert-success'>";
    echo "<h3>✅ Your System is Online!</h3>";
    echo "<p>Your system is accessible online and can be indexed by search engines.</p>";
    echo "</div>";
}

echo "<h3>📋 Step-by-Step Guide to Make Your System Searchable:</h3>";

// Step 1: Deploy Online
echo "<div class='step-card'>";
echo "<h4>🚀 Step 1: Deploy Your System Online</h4>";
echo "<p>If your system is on localhost, you need to deploy it to a web server:</p>";
echo "<div class='options'>";
echo "<h5>Free Hosting Options:</h5>";
echo "<ul>";
echo "<li><strong>InfinityFree</strong> - Free hosting with PHP/MySQL</li>";
echo "<li><strong>000webhost</strong> - Free hosting with cPanel</li>";
echo "<li><strong>ByetHost</strong> - Free hosting services</li>";
echo "<li><strong>AwardSpace</strong> - Free web hosting</li>";
echo "</ul>";
echo "<h5>Paid Hosting (Better for SEO):</h5>";
echo "<ul>";
echo "<li><strong>Bluehost</strong> - SEO-friendly hosting</li>";
echo "<li><strong>SiteGround</strong> - Fast, reliable hosting</li>";
echo "<li><strong>HostGator</strong> - Popular hosting option</li>";
echo "</ul>";
echo "</div>";
echo "</div>";

// Step 2: Set up Domain
echo "<div class='step-card'>";
echo "<h4>🌐 Step 2: Get a Domain Name</h4>";
echo "<p>A professional domain helps with SEO:</p>";
echo "<div class='domain-tips'>";
echo "<h5>Domain Tips:</h5>";
echo "<ul>";
echo "<li>✅ Use .com, .edu, or .org if possible</li>";
echo "<li>✅ Include keywords like 'campus', 'school', 'education'</li>";
echo "<li>✅ Keep it short and memorable</li>";
echo "<li>✅ Avoid numbers and hyphens if possible</li>";
echo "</ul>";
echo "<h5>Domain Examples:</h5>";
echo "<ul>";
echo "<li>campusbridge.com</li>";
echo "<li>myschoolportal.org</li>";
echo "<li>educationhub.edu</li>";
echo "<li>schoolmanagement.system</li>";
echo "</ul>";
echo "<h5>Where to Buy:</h5>";
echo "<ul>";
echo "<li><strong>Namecheap</strong> - Affordable domains</li>";
echo "<li><strong>GoDaddy</strong> - Popular registrar</li>";
echo "<li><strong>Google Domains</strong> - Simple management</li>";
echo "</ul>";
echo "</div>";
echo "</div>";

// Step 3: Submit to Search Engines
echo "<div class='step-card'>";
echo "<h4>🔍 Step 3: Submit to Search Engines</h4>";
echo "<p>Once your system is online, submit it to search engines:</p>";
echo "<div class='search-engines'>";
echo "<h5>Google Search Console:</h5>";
echo "<ol>";
echo "<li>Go to <a href='https://search.google.com/search-console' target='_blank'>Google Search Console</a></li>";
echo "<li>Sign in with your Google account</li>";
echo "<li>Add your website domain</li>";
echo "<li>Verify ownership (HTML file, DNS, etc.)</li>";
echo "<li>Submit your sitemap</li>";
echo "<li>Monitor indexing status</li>";
echo "</ol>";
echo "<h5>Bing Webmaster Tools:</h5>";
echo "<ol>";
echo "<li>Go to <a href='https://www.bing.com/webmasters' target='_blank'>Bing Webmaster Tools</a></li>";
echo "<li>Add your website</li>";
echo "<li>Verify ownership</li>";
echo "<li>Submit sitemap</li>";
echo "</ol>";
echo "</div>";
echo "</div>";

// Step 4: Create Sitemap
echo "<div class='step-card'>";
echo "<h4>🗺️ Step 4: Create and Submit Sitemap</h4>";
echo "<p>A sitemap helps search engines find all your pages:</p>";

// Generate sitemap
$sitemap_urls = [
    $base_url => '1.0',
    $base_url . '/index.php' => '0.9',
    $base_url . '/select_role.php' => '0.8',
    $base_url . '/login.php' => '0.8',
    $base_url . '/admin/dashboard.php' => '0.7',
    $base_url . '/teacher/dashboard.php' => '0.7',
    $base_url . '/student/dashboard.php' => '0.7',
    $base_url . '/parent/dashboard.php' => '0.7',
    $base_url . '/messages_final.php' => '0.6',
    $base_url . '/pm_database.php' => '0.6',
    $base_url . '/leaves.php' => '0.6',
    $base_url . '/events.php' => '0.6',
    $base_url . '/notifications.php' => '0.6'
];

echo "<h5>XML Sitemap Content:</h5>";
echo "<textarea style='width: 100%; height: 200px; font-family: monospace;'>";
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($sitemap_urls as $url => $priority) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($url) . "</loc>\n";
    echo "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
    echo "    <priority>$priority</priority>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "  </url>\n";
}
echo "</urlset>";
echo "</textarea>";

echo "<h5>How to Create Sitemap:</h5>";
echo "<ol>";
echo "<li>Create a file named <code>sitemap.xml</code></li>";
echo "<li>Copy the XML content above</li>";
echo "<li>Upload to your website root</li>";
echo "<li>Submit to Google Search Console</li>";
echo "</ol>";
echo "</div>";

// Step 5: Optimize for SEO
echo "<div class='step-card'>";
echo "<h4>🎯 Step 5: SEO Optimization Checklist</h4>";
echo "<div class='seo-checklist'>";
echo "<h5>✅ Technical SEO:</h5>";
echo "<ul>";
echo "<li>✅ Meta tags added to all pages</li>";
echo "<li>✅ Responsive design implemented</li>";
echo "<li>✅ Fast loading speed</li>";
echo "<li>✅ HTTPS/SSL certificate</li>";
echo "<li>✅ Clean URL structure</li>";
echo "<li>✅ XML sitemap created</li>";
echo "</ul>";

echo "<h5>✅ Content SEO:</h5>";
echo "<ul>";
echo "<li>✅ Relevant keywords included</li>";
echo "<li>✅ Quality content descriptions</li>";
echo "<li>✅ Proper heading structure</li>";
echo "<li>✅ Image alt tags</li>";
echo "<li>✅ Internal linking</li>";
echo "</ul>";

echo "<h5>✅ Local SEO (if applicable):</h5>";
echo "<ul>";
echo "<li>✅ Google My Business listing</li>";
echo "<li>✅ Local citations</li>";
echo "<li>✅ Location-based keywords</li>";
echo "<li>✅ Reviews and testimonials</li>";
echo "</ul>";
echo "</div>";
echo "</div>";

// Step 6: Build Backlinks
echo "<div class='step-card'>";
echo "<h4>🔗 Step 6: Build Quality Backlinks</h4>";
echo "<p>Backlinks help your site rank higher:</p>";
echo "<div class='backlink-strategies'>";
echo "<h5>Where to Get Backlinks:</h5>";
echo "<ul>";
echo "<li><strong>Education Directories:</strong> List your school in education directories</li>";
echo "<li><strong>School Forums:</strong> Participate in education forums</li>";
echo "<li><strong>Guest Posts:</strong> Write articles for education blogs</li>";
echo "<li><strong>Social Media:</strong> Share on educational platforms</li>";
echo "<li><strong>Partnerships:</strong> Partner with other schools</li>";
echo "</ul>";

echo "<h5>Backlink Quality:</h5>";
echo "<ul>";
echo "<li>✅ Relevant education websites</li>";
echo "<li>✅ High domain authority sites</li>";
echo "<li>✅ Natural anchor text</li>";
echo "<li>❌ Avoid spammy link farms</li>";
echo "<li>❌ Don't buy low-quality links</li>";
echo "</ul>";
echo "</div>";
echo "</div>";

// Step 7: Monitor and Improve
echo "<div class='step-card'>";
echo "<h4>📊 Step 7: Monitor and Improve</h4>";
echo "<p>Track your SEO progress:</p>";
echo "<div class='monitoring-tools'>";
echo "<h5>SEO Tools:</h5>";
echo "<ul>";
echo "<li><strong>Google Analytics:</strong> Track website traffic</li>";
echo "<li><strong>Google Search Console:</strong> Monitor search performance</li>";
echo "<li><strong>Google PageSpeed Insights:</strong> Check loading speed</li>";
echo "<li><strong>SEMrush:</strong> Keyword research and tracking</li>";
echo "<li><strong>Ahrefs:</strong> Backlink analysis</li>";
echo "</ul>";

echo "<h5>Key Metrics to Track:</h5>";
echo "<ul>";
echo "<li>📈 Organic traffic growth</li>";
echo "<li>🔍 Keyword rankings</li>";
echo "<li>📊 Click-through rates</li>";
echo "<li>🔗 Backlink profile</li>";
echo "<li>⚡ Page loading speed</li>";
echo "</ul>";
echo "</div>";
echo "</div>";

// Timeline
echo "<div class='timeline-card'>";
echo "<h3>⏱️ Expected Timeline for Search Results:</h3>";
echo "<div class='timeline'>";
echo "<div class='timeline-item'>";
echo "<h5>Week 1-2:</h5>";
echo "<p>Deploy website, submit sitemap, set up analytics</p>";
echo "</div>";
echo "<div class='timeline-item'>";
echo "<h5>Week 3-4:</h5>";
echo "<p>Google starts crawling and indexing</p>";
echo "</div>";
echo "<div class='timeline-item'>";
echo "<h5>Month 2-3:</h5>";
echo "<p>Start appearing in search results for brand name</p>";
echo "</div>";
echo "<div class='timeline-item'>";
echo "<h5>Month 3-6:</h5>";
echo "<p>Ranking for educational keywords increases</p>";
echo "</div>";
echo "<div class='timeline-item'>";
echo "<h5>Month 6+:</h5>";
echo "<p>Established presence in search results</p>";
echo "</div>";
echo "</div>";
echo "</div>";

// Create sitemap file
$sitemap_content = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>
<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">
";
foreach ($sitemap_urls as $url => $priority) {
    $sitemap_content .= "
  <url>
    <loc>" . htmlspecialchars($url) . "</loc>
    <lastmod>" . date('Y-m-d') . "</lastmod>
    <priority>$priority</priority>
    <changefreq>weekly</changefreq>
  </url>";
}
$sitemap_content .= "
</urlset>";

file_put_contents('sitemap.xml', $sitemap_content);
echo "<p style='color: green;'>✅ Created sitemap.xml file</p>";

// Create robots.txt
$robots_content = "User-agent: *
Allow: /
Sitemap: $base_url/sitemap.xml

# Block access to sensitive files
Disallow: /config/
Disallow: /includes/
Disallow: /admin/
Disallow: /teacher/
Disallow: /parent/
Disallow: /student/
Disallow: /*.php$
Disallow: /private/

# Allow important pages
Allow: /index.php
Allow: /select_role.php
Allow: /login.php
Allow: /messages_final.php
Allow: /leaves.php
Allow: /events.php
Allow: /notifications.php
";

file_put_contents('robots.txt', $robots_content);
echo "<p style='color: green;'>✅ Created robots.txt file</p>";

echo "<div class='alert alert-success'>";
echo "<h3>🎯 Quick Start Summary:</h3>";
echo "<ol>";
echo "<li><strong>Deploy Online:</strong> Move your system to a web server</li>";
echo "<li><strong>Get Domain:</strong> Purchase a professional domain name</li>";
echo "<li><strong>Submit to Google:</strong> Use Google Search Console</li>";
echo "<li><strong>Build Backlinks:</strong> Get links from education sites</li>";
echo "<li><strong>Monitor Progress:</strong> Track your SEO performance</li>";
echo "</ol>";
echo "</div>";

echo "<div class='action-buttons'>";
echo "<a href='index.php' class='btn btn-primary'>🏠 Back to System</a>";
echo "<a href='sitemap.xml' class='btn btn-success'>🗺️ View Sitemap</a>";
echo "<a href='robots.txt' class='btn btn-info'>🤖 View Robots.txt</a>";
echo "</div>";

echo "<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
.alert { padding: 15px; margin: 10px 0; border-radius: 5px; }
.alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
.alert-info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
.alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.step-card, .timeline-card { 
    background: #f8f9fa; padding: 20px; margin: 15px 0; border-radius: 8px; 
    border-left: 4px solid #007bff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.options, .domain-tips, .search-engines, .seo-checklist, .backlink-strategies, .monitoring-tools { 
    background: white; padding: 15px; margin: 10px 0; border-radius: 5px; 
}
.timeline { margin: 20px 0; }
.timeline-item { 
    background: white; padding: 15px; margin: 10px 0; border-radius: 5px; 
    border-left: 3px solid #28a745; 
}
.timeline-item h5 { color: #28a745; margin: 0 0 5px 0; }
.btn { 
    padding: 10px 20px; margin: 5px; text-decoration: none; border-radius: 5px; 
    color: white; display: inline-block; 
}
.btn-primary { background: #007bff; }
.btn-success { background: #28a745; }
.btn-info { background: #17a2b8; }
h1, h2, h3, h4, h5 { color: #333; }
code { background: #f4f4f4; padding: 2px 4px; border-radius: 3px; }
textarea { font-family: monospace; font-size: 12px; }
</style>";
?>
