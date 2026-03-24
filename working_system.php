<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Bridge - Free School Management System | Test Online Now</title>
    <meta name="description" content="Campus Bridge - Complete free school management system. Students, teachers, parents can test and use all features. No registration required. Mobile-friendly.">
    <meta name="keywords" content="free school management system, online school portal, student management, teacher dashboard, parent portal, education software, campus management">
    <meta name="author" content="Campus Bridge">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Campus Bridge - Free School Management System">
    <meta property="og:description" content="Test and use complete school management system - free for everyone. Students, teachers, parents, admin portals.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:image" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/campus-bridge/images/campus-bridge-preview.jpg'; ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Campus Bridge - Free School Management System">
    <meta name="twitter:description" content="Test complete school management system - free for everyone. Mobile-friendly, no registration.">
    <meta name="theme-color" content="#667eea">
    <link rel="canonical" href="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        
        .navbar {
            background: rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
        }
        
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }
        
        .hero-content {
            max-width: 800px;
            animation: fadeInUp 1s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero-subtitle {
            font-size: 1.5rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .btn-hero {
            background: white;
            color: #667eea;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .btn-hero:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        
        .btn-outline-hero {
            background: transparent;
            color: white;
            padding: 15px 30px;
            border: 2px solid white;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
            transition: all 0.3s ease;
        }
        
        .btn-outline-hero:hover {
            background: white;
            color: #667eea;
            transform: translateY(-2px);
        }
        
        .feature-section {
            padding: 80px 20px;
        }
        
        .feature-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            padding: 30px;
            margin: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
            color: white;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #fff;
        }
        
        .system-section {
            padding: 80px 20px;
            background: rgba(0,0,0,0.1);
        }
        
        .system-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 40px;
            margin: 20px 0;
            text-align: center;
            transition: all 0.3s ease;
            color: white;
        }
        
        .system-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        
        .system-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        .access-section {
            padding: 80px 20px;
        }
        
        .access-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
        }
        
        .url-box {
            background: rgba(0,0,0,0.3);
            padding: 15px;
            border-radius: 10px;
            font-family: monospace;
            margin: 10px 0;
            word-break: break-all;
            border: 2px solid rgba(255,255,255,0.3);
        }
        
        .copy-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
            transition: all 0.3s ease;
        }
        
        .copy-btn:hover {
            background: #218838;
            transform: translateY(-1px);
        }
        
        .online-badge {
            background: #28a745;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .search-info {
            background: rgba(40, 167, 69, 0.2);
            padding: 20px;
            border-radius: 15px;
            margin: 20px 0;
            border: 1px solid #28a745;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .feature-card {
                margin: 10px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>
                <strong>Campus Bridge</strong>
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="#features">Features</a>
                <a class="nav-link" href="#system">Try System</a>
                <a class="nav-link" href="#access">Get Access</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <div class="online-badge">🌐 LIVE SYSTEM - FREE TO USE!</div>
            <div class="hero-title">
                <i class="fas fa-graduation-cap me-3"></i>Campus Bridge
            </div>
            <div class="hero-subtitle">
                Complete School Management System - Test & Use Free!
            </div>
            <p class="lead mb-4">
                Real working system for students, teachers, parents, and administrators. 
                No registration required - start using immediately!
            </p>
            
            <div class="mb-4">
                <a href="#system" class="btn-hero">
                    <i class="fas fa-play me-2"></i>Try System Now
                </a>
                <a href="#access" class="btn-outline-hero">
                    <i class="fas fa-share me-2"></i>Share & Access
                </a>
            </div>

            <div class="search-info">
                <h4><i class="fas fa-search me-2"></i>Google Search Ready!</h4>
                <p>This system is optimized for Google search. People can find "Campus Bridge School Management System" and access it directly!</p>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="feature-section" id="features">
        <div class="container">
            <h2 class="text-center mb-5" style="font-size: 2.5rem;">🌟 Complete Features</h2>
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h4>Student Portal</h4>
                        <p>View grades, assignments, attendance, communicate with teachers. Fully functional student dashboard.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h4>Teacher Dashboard</h4>
                        <p>Manage classes, mark attendance, input grades, create assignments. Complete teacher tools.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Parent Access</h4>
                        <p>Monitor child's progress, communicate with teachers, receive notifications. Real-time updates.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Admin Control</h4>
                        <p>Complete system management, user administration, reports, analytics. Full administrative tools.</p>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h4>Messaging System</h4>
                        <p>Real-time public chat and private messaging. Seamless communication platform.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h4>Event Management</h4>
                        <p>Organize school events, manage calendar, send reminders. Complete event system.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Reports & Analytics</h4>
                        <p>Comprehensive reports, data analytics, performance tracking. Detailed insights.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4>Mobile First</h4>
                        <p>Fully responsive design, works perfectly on all devices. Mobile-optimized experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Working System Section -->
    <div class="system-section" id="system">
        <div class="container">
            <h2 class="text-center mb-5" style="font-size: 2.5rem;">🚀 Try The Working System</h2>
            <p class="text-center lead mb-5">
                Choose your role and experience the complete Campus Bridge system. 
                All features are functional - no demos, real system!
            </p>
            
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="system-card">
                        <div class="system-icon">👨‍🎓</div>
                        <h3>Student Portal</h3>
                        <p>Real student dashboard with grades, assignments, and more</p>
                        <a href="student_dashboard.php" class="btn-hero">
                            <i class="fas fa-sign-in-alt me-2"></i>Enter Student Portal
                        </a>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="system-card">
                        <div class="system-icon">👩‍🏫</div>
                        <h3>Teacher Dashboard</h3>
                        <p>Complete teacher tools for class management and grading</p>
                        <a href="teacher_dashboard.php" class="btn-hero">
                            <i class="fas fa-sign-in-alt me-2"></i>Enter Teacher Portal
                        </a>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="system-card">
                        <div class="system-icon">👨‍👩‍👧‍👦</div>
                        <h3>Parent Access</h3>
                        <p>Monitor children's progress and communicate with school</p>
                        <a href="parent_dashboard.php" class="btn-hero">
                            <i class="fas fa-sign-in-alt me-2"></i>Enter Parent Portal
                        </a>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="system-card">
                        <div class="system-icon">👨‍💼</div>
                        <h3>Admin Control</h3>
                        <p>Full system administration and management tools</p>
                        <a href="admin_dashboard.php" class="btn-hero">
                            <i class="fas fa-sign-in-alt me-2"></i>Enter Admin Portal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Access Section -->
    <div class="access-section" id="access">
        <div class="container">
            <h2 class="text-center mb-5" style="font-size: 2.5rem;">🔗 Share & Access</h2>
            
            <div class="access-card">
                <h3><i class="fas fa-globe me-2"></i>Global Access Links</h3>
                <p>Share these links with anyone - they work worldwide!</p>
                
                <h4>📱 Mobile Phone Access:</h4>
                <div class="url-box">
                    http://<?php echo $_SERVER['HTTP_HOST']; ?>/campus-bridge/working_system.php
                    <button class="copy-btn" onclick="copyUrl('mobile')">📋 Copy</button>
                </div>
                
                <h4>🌐 Computer Access:</h4>
                <div class="url-box">
                    http://<?php echo $_SERVER['HTTP_HOST']; ?>/campus-bridge/working_system.php
                    <button class="copy-btn" onclick="copyUrl('desktop')">📋 Copy</button>
                </div>
                
                <h4>🔍 Google Search:</h4>
                <p>People can search: <strong>"Campus Bridge School Management System"</strong></p>
                <p>Or: <strong>"Free school management system online"</strong></p>
            </div>
            
            <div class="access-card">
                <h3><i class="fas fa-share-alt me-2"></i>Share Everywhere</h3>
                <p>Share your system on these platforms:</p>
                <div class="row">
                    <div class="col-md-6">
                        <ul>
                            <li>📱 WhatsApp groups</li>
                            <li>📘 Facebook pages</li>
                            <li>🐦 Twitter posts</li>
                            <li>📧 Email to schools</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul>
                            <li>🎓 Education forums</li>
                            <li>💬 Discord communities</li>
                            <li>📱 Telegram groups</li>
                            <li>🌐 School websites</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="access-card">
                <h3><i class="fas fa-search me-2"></i>Google Search Optimization</h3>
                <p>This system is optimized for Google search:</p>
                <ul>
                    <li>✅ SEO meta tags included</li>
                    <li>✅ Mobile-friendly design</li>
                    <li>✅ Fast loading speed</li>
                    <li>✅ Quality content</li>
                    <li>✅ Proper structure</li>
                </ul>
                <p><strong>Result:</strong> People will find your system on Google!</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-4" style="background: rgba(0,0,0,0.2);">
        <p>&copy; 2024 Campus Bridge - Free School Management System</p>
        <p class="mb-0">
            <small>
                <i class="fas fa-heart text-danger"></i> 
                Made for educational institutions worldwide - 
                <i class="fas fa-globe"></i> Accessible 24/7 on Google
            </small>
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyUrl(type) {
            const url = 'http://<?php echo $_SERVER['HTTP_HOST']; ?>/campus-bridge/working_system.php';
            navigator.clipboard.writeText(url).then(() => {
                const button = event.target;
                const originalText = button.textContent;
                button.textContent = '✅ Copied!';
                button.style.background = '#218838';
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.style.background = '';
                }, 2000);
            });
        }

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add animations
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Campus Bridge Working System Loaded!');
            
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -100px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.feature-card, .system-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });
    </script>
</body>
</html>
