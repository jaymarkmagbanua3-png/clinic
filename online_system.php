<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Bridge - Online School Management System</title>
    <meta name="description" content="Complete school management system for students, teachers, parents, and administrators. Test our fully functional educational platform.">
    <meta name="keywords" content="school management, education system, student portal, teacher dashboard, parent portal, online school">
    <meta name="author" content="Campus Bridge">
    <meta property="og:title" content="Campus Bridge - Online School Management System">
    <meta property="og:description" content="Test our complete school management system - free for everyone to try!">
    <meta property="og:type" content="website">
    <meta property="og:image" content="https://campus-bridge-demo.github.io/images/preview.jpg">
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
        
        .stats-section {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 40px;
            margin: 20px;
        }
        
        .stat-item {
            text-align: center;
            margin: 20px 0;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #fff;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.8);
        }
        
        .features-section {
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
        
        .demo-section {
            padding: 80px 20px;
            background: rgba(0,0,0,0.1);
        }
        
        .role-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin: 40px 0;
        }
        
        .role-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            color: white;
        }
        
        .role-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        
        .role-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        .cta-section {
            padding: 80px 20px;
            text-align: center;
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
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .role-grid {
                grid-template-columns: 1fr;
            }
            
            .feature-card {
                margin: 10px;
                padding: 20px;
            }
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 5% auto;
            padding: 40px;
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            color: white;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .close {
            color: white;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <div class="online-badge">🌐 LIVE ONLINE - TEST NOW!</div>
            <div class="hero-title">
                <i class="fas fa-graduation-cap me-3"></i>Campus Bridge
            </div>
            <div class="hero-subtitle">
                Complete School Management System - FREE TO TEST!
            </div>
            <p class="lead mb-4">
                Experience our fully functional school management system. 
                Students, teachers, parents, and administrators - try it all!
            </p>
            
            <div class="mb-4">
                <a href="#demo" class="btn-hero">
                    <i class="fas fa-play me-2"></i>Try It Now
                </a>
                <a href="#features" class="btn-outline-hero">
                    <i class="fas fa-info-circle me-2"></i>Learn More
                </a>
            </div>

            <div class="stats-section">
                <div class="row">
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">4+</div>
                            <div class="stat-label">User Roles</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">15+</div>
                            <div class="stat-label">Features</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">100%</div>
                            <div class="stat-label">Mobile Ready</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number">24/7</div>
                            <div class="stat-label">Available</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="features-section" id="features">
        <div class="container">
            <h2 class="text-center mb-5" style="font-size: 2.5rem;">🌟 Powerful Features</h2>
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h4>Student Portal</h4>
                        <p>Access grades, assignments, attendance, and communicate with teachers seamlessly.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <h4>Teacher Dashboard</h4>
                        <p>Manage classes, mark attendance, input grades, and track student progress efficiently.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Parent Access</h4>
                        <p>Monitor child's progress, communicate with teachers, and stay informed always.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Admin Control</h4>
                        <p>Complete system management, user administration, and comprehensive reporting.</p>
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
                        <p>Real-time public chat and private messaging for seamless communication.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h4>Event Management</h4>
                        <p>Organize and track school events, holidays, and important dates.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Reports & Analytics</h4>
                        <p>Comprehensive reporting and analytics for data-driven decisions.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4>Mobile First</h4>
                        <p>Fully responsive design works perfectly on all devices.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Demo Section -->
    <div class="demo-section" id="demo">
        <div class="container">
            <h2 class="text-center mb-5" style="font-size: 2.5rem;">🚀 Try It Now!</h2>
            <p class="text-center lead mb-5">
                Choose your role and experience the complete Campus Bridge system. 
                No registration required - just click and explore!
            </p>
            
            <div class="role-grid">
                <div class="role-card">
                    <div class="role-icon">👨‍🎓</div>
                    <h3>Student Portal</h3>
                    <p>View grades, assignments, and class schedules</p>
                    <button class="btn-hero" onclick="showDemo('student')">
                        <i class="fas fa-play me-2"></i>Try Student Portal
                    </button>
                </div>
                
                <div class="role-card">
                    <div class="role-icon">👩‍🏫</div>
                    <h3>Teacher Dashboard</h3>
                    <p>Manage classes, attendance, and grades</p>
                    <button class="btn-hero" onclick="showDemo('teacher')">
                        <i class="fas fa-play me-2"></i>Try Teacher Portal
                    </button>
                </div>
                
                <div class="role-card">
                    <div class="role-icon">👨‍👩‍👧‍👦</div>
                    <h3>Parent Access</h3>
                    <p>Monitor child's progress and communicate</p>
                    <button class="btn-hero" onclick="showDemo('parent')">
                        <i class="fas fa-play me-2"></i>Try Parent Portal
                    </button>
                </div>
                
                <div class="role-card">
                    <div class="role-icon">👨‍💼</div>
                    <h3>Admin Control</h3>
                    <p>Complete system management and reports</p>
                    <button class="btn-hero" onclick="showDemo('admin')">
                        <i class="fas fa-play me-2"></i>Try Admin Portal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="cta-section">
        <h2 class="mb-4" style="font-size: 2.5rem;">🎯 Ready to Transform Education?</h2>
        <p class="lead mb-4">
            Join thousands of educational institutions using Campus Bridge for efficient school management.
        </p>
        <div class="mb-4">
            <a href="#demo" class="btn-hero btn-lg">
                <i class="fas fa-rocket me-2"></i>Start Testing Now
            </a>
            <a href="#" class="btn-outline-hero btn-lg" onclick="shareSystem()">
                <i class="fas fa-share me-2"></i>Share This System
            </a>
        </div>
        <p class="mt-4">
            <i class="fas fa-globe me-2"></i>
            <strong>Accessible worldwide on any device - No limits, No registration!</strong>
        </p>
    </div>

    <!-- Demo Modal -->
    <div id="demoModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeDemo()">&times;</span>
            <h2 id="demoTitle">Demo Portal</h2>
            <div id="demoContent">
                <p>Loading demo...</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-4" style="background: rgba(0,0,0,0.2);">
        <p>&copy; 2024 Campus Bridge - Online School Management System</p>
        <p class="mb-0">
            <small>
                <i class="fas fa-heart text-danger"></i> 
                Made for educational institutions worldwide - 
                <i class="fas fa-globe"></i> Accessible 24/7
            </small>
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Demo content for each role
        const demoContent = {
            student: {
                title: '👨‍🎓 Student Portal Demo',
                content: `
                    <h3>Welcome to Your Student Portal!</h3>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-chart-line me-2"></i>Academic Progress</h4>
                                <ul>
                                    <li>📊 View current grades and GPA</li>
                                    <li>📈 Track academic performance over time</li>
                                    <li>📋 Access detailed subject-wise reports</li>
                                    <li>🎯 Set academic goals and monitor progress</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-book me-2"></i>Assignments & Homework</h4>
                                <ul>
                                    <li>📚 View upcoming assignments and deadlines</li>
                                    <li>✅ Submit homework online</li>
                                    <li>📝 Track assignment completion status</li>
                                    <li>💬 Get teacher feedback and comments</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-calendar me-2"></i>Class Schedule</h4>
                                <ul>
                                    <li>📅 View daily and weekly class timetable</li>
                                    <li>⏰ Get reminders for upcoming classes</li>
                                    <li>📍 Check classroom locations</li>
                                    <li>👨‍🏫 View teacher information</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-comments me-2"></i>Communication</h4>
                                <ul>
                                    <li>💬 Message teachers directly</li>
                                    <li>📧 Receive important announcements</li>
                                    <li>👥 Participate in class discussions</li>
                                    <li>🔔 Get instant notifications</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <p><strong>🎓 Full student portal with all features - ready to use!</strong></p>
                        <button class="btn-hero" onclick="closeDemo()">
                            <i class="fas fa-check me-2"></i>Got it!
                        </button>
                    </div>
                `
            },
            teacher: {
                title: '👩‍🏫 Teacher Dashboard Demo',
                content: `
                    <h3>Welcome to Your Teacher Dashboard!</h3>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-users me-2"></i>Class Management</h4>
                                <ul>
                                    <li>👥 View complete class roster</li>
                                    <li>📊 Track student enrollment</li>
                                    <li>📝 Manage class schedules</li>
                                    <li>🎯 Set academic goals for class</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-check-circle me-2"></i>Attendance Tracking</h4>
                                <ul>
                                    <li>✅ Mark daily attendance quickly</li>
                                    <li>📈 View attendance reports</li>
                                    <li>📧 Notify parents of absences</li>
                                    <li>📊 Track attendance patterns</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-graduation-cap me-2"></i>Grade Management</h4>
                                <ul>
                                    <li>📝 Input grades for assignments</li>
                                    <li>📊 Calculate final grades automatically</li>
                                    <li>📋 Generate grade reports</li>
                                    <li>📈 Track class performance</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-tasks me-2"></i>Assignment Tools</h4>
                                <ul>
                                    <li>📚 Create and assign homework</li>
                                    <li>📅 Set due dates and reminders</li>
                                    <li>✅ Grade submissions online</li>
                                    <li>💬 Provide detailed feedback</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <p><strong>👩‍🏫 Complete teacher tools - manage everything efficiently!</strong></p>
                        <button class="btn-hero" onclick="closeDemo()">
                            <i class="fas fa-check me-2"></i>Awesome!
                        </button>
                    </div>
                `
            },
            parent: {
                title: '👨‍👩‍👧‍👦 Parent Portal Demo',
                content: `
                    <h3>Welcome to Your Parent Portal!</h3>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-chart-line me-2"></i>Child's Progress</h4>
                                <ul>
                                    <li>📊 View real-time grades and performance</li>
                                    <li>📈 Track academic improvement over time</li>
                                    <li>🎯 Monitor subject-wise progress</li>
                                    <li>📋 Access detailed progress reports</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-calendar-check me-2"></i>Attendance & Behavior</h4>
                                <ul>
                                    <li>✅ Track daily attendance records</li>
                                    <li>📧 Get absence notifications</li>
                                    <li>📊 View behavior reports</li>
                                    <li>🏆 Monitor achievements</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-comments me-2"></i>Teacher Communication</h4>
                                <ul>
                                    <li>💬 Message teachers directly</li>
                                    <li>📧 Receive important updates</li>
                                    <li>📅 Schedule parent-teacher meetings</li>
                                    <li>📋 View teacher feedback</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-bell me-2"></i>Notifications</h4>
                                <ul>
                                    <li>🔔 Get instant school alerts</li>
                                    <li>📱 Mobile notifications</li>
                                    <li>📊 Weekly progress summaries</li>
                                    <li>🎉 Achievement celebrations</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <p><strong>👨‍👩‍👧‍👦 Stay connected to your child's education journey!</strong></p>
                        <button class="btn-hero" onclick="closeDemo()">
                            <i class="fas fa-check me-2"></i>Perfect!
                        </button>
                    </div>
                `
            },
            admin: {
                title: '👨‍💼 Admin Portal Demo',
                content: `
                    <h3>Welcome to Your Admin Dashboard!</h3>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-users-cog me-2"></i>User Management</h4>
                                <ul>
                                    <li>👥 Manage all user accounts</li>
                                    <li>🔐 Set permissions and roles</li>
                                    <li>📊 Track user activity</li>
                                    <li>🔧 Handle account issues</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-school me-2"></i>System Administration</h4>
                                <ul>
                                    <li>🏫 Configure school settings</li>
                                    <li>📚 Manage curriculum</li>
                                    <li>📅 Set academic calendar</li>
                                    <li>⚙️ Customize system features</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-chart-bar me-2"></i>Reports & Analytics</h4>
                                <ul>
                                    <li>📊 Generate comprehensive reports</li>
                                    <li>📈 Analyze system performance</li>
                                    <li>📋 Export data for analysis</li>
                                    <li>🎯 Track key metrics</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="demo-card">
                                <h4><i class="fas fa-shield-alt me-2"></i>Security & Backup</h4>
                                <ul>
                                    <li>🔒 Manage system security</li>
                                    <li>💾 Schedule automatic backups</li>
                                    <li>📊 Monitor system health</li>
                                    <li>🚨 Handle security alerts</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <p><strong>👨‍💼 Complete control over your educational institution!</strong></p>
                        <button class="btn-hero" onclick="closeDemo()">
                            <i class="fas fa-check me-2"></i>Excellent!
                        </button>
                    </div>
                `
            }
        };

        function showDemo(role) {
            const modal = document.getElementById('demoModal');
            const title = document.getElementById('demoTitle');
            const content = document.getElementById('demoContent');
            
            const demo = demoContent[role];
            title.innerHTML = demo.title;
            content.innerHTML = demo.content;
            
            modal.style.display = 'block';
        }

        function closeDemo() {
            document.getElementById('demoModal').style.display = 'none';
        }

        function shareSystem() {
            if (navigator.share) {
                navigator.share({
                    title: 'Campus Bridge - Online School Management System',
                    text: 'Try this amazing school management system - free to test!',
                    url: window.location.href
                });
            } else {
                // Fallback - copy to clipboard
                navigator.clipboard.writeText(window.location.href);
                alert('Link copied to clipboard! Share it with everyone!');
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('demoModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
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

        // Add some animations
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Campus Bridge Online System Loaded Successfully!');
            
            // Add scroll animations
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

            document.querySelectorAll('.feature-card, .role-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });
    </script>
    
    <style>
        .demo-card {
            background: rgba(255,255,255,0.05);
            padding: 20px;
            border-radius: 10px;
            margin: 10px 0;
            border-left: 3px solid #28a745;
        }
        
        .demo-card h4 {
            color: #28a745;
            margin-bottom: 15px;
        }
        
        .demo-card ul {
            list-style: none;
            padding: 0;
        }
        
        .demo-card li {
            margin: 8px 0;
            padding: 5px 0;
        }
    </style>
</body>
</html>
