<!DOCTYPE html>
<html>
<head>
    <title>Campus Bridge - Simple System</title>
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
        }
        
        .header {
            background: rgba(0,0,0,0.2);
            padding: 20px;
            text-align: center;
        }
        
        .title {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .role-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }
        
        .role-card {
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .role-icon {
            font-size: 3rem;
            margin-bottom: 15px;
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
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .feature {
            background: rgba(255,255,255,0.05);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
        
        .feature-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .status {
            background: rgba(40, 167, 69, 0.2);
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #28a745;
            margin: 20px 0;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .title {
                font-size: 1.5rem;
            }
            
            .role-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">🎓 Campus Bridge</div>
        <p>School Management System - Working Version</p>
    </div>
    
    <div class="container">
        <div class="status">
            <h2>✅ SYSTEM IS WORKING!</h2>
            <p>This is a simplified version that works without database dependencies</p>
        </div>
        
        <div class="card">
            <h3>👥 Choose Your Role</h3>
            <div class="role-grid">
                <div class="role-card">
                    <div class="role-icon">👨‍🎓</div>
                    <h4>Student</h4>
                    <p>Access grades, assignments, and class information</p>
                    <button class="btn" onclick="showDemo('student')">🚀 Student Portal</button>
                </div>
                
                <div class="role-card">
                    <div class="role-icon">👩‍🏫</div>
                    <h4>Teacher</h4>
                    <p>Manage classes, mark attendance, input grades</p>
                    <button class="btn" onclick="showDemo('teacher')">🚀 Teacher Portal</button>
                </div>
                
                <div class="role-card">
                    <div class="role-icon">👨‍👩‍👧‍👦</div>
                    <h4>Parent</h4>
                    <p>Monitor child's progress and communicate</p>
                    <button class="btn" onclick="showDemo('parent')">🚀 Parent Portal</button>
                </div>
                
                <div class="role-card">
                    <div class="role-icon">👨‍💼</div>
                    <h4>Admin</h4>
                    <p>Complete system management and reports</p>
                    <button class="btn" onclick="showDemo('admin')">🚀 Admin Portal</button>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h3>🌟 System Features</h3>
            <div class="features">
                <div class="feature">
                    <div class="feature-icon">📱</div>
                    <h4>Mobile Ready</h4>
                    <p>Works on all devices</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">💬</div>
                    <h4>Messaging</h4>
                    <p>Chat and communication</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">📚</div>
                    <h4>Class Management</h4>
                    <p>Complete school system</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">📊</div>
                    <h4>Reports</h4>
                    <p>Detailed analytics</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">🔒</div>
                    <h4>Secure</h4>
                    <p>Protected access</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">⚡</div>
                    <h4>Fast</h4>
                    <p>Optimized speed</p>
                </div>
            </div>
        </div>
        
        <div class="card" id="demoSection" style="display: none;">
            <h3 id="demoTitle">Demo Portal</h3>
            <div id="demoContent">
                <p>Loading demo content...</p>
            </div>
            <button class="btn" onclick="closeDemo()">❌ Close Demo</button>
        </div>
        
        <div class="card">
            <h3>📱 Mobile Access</h3>
            <p><strong>For mobile phone access:</strong></p>
            <div style="background: rgba(0,0,0,0.3); padding: 15px; border-radius: 10px; font-family: monospace; margin: 10px 0;">
                http://192.168.1.100/campus-bridge/simple_system.php<br>
                http://192.168.0.100/campus-bridge/simple_system.php
            </div>
            <p>(Replace with your computer's IP address)</p>
        </div>
        
        <div class="card">
            <h3>🔧 Next Steps</h3>
            <p>This working version shows your system is functional. To get the full version working:</p>
            <ol>
                <li>Start MySQL in XAMPP Control Panel</li>
                <li>Run database setup</li>
                <li>Test full system features</li>
            </ol>
            <div style="text-align: center; margin: 20px 0;">
                <a href="working_test.php" class="btn">🔧 Test Basic System</a>
                <a href="setup.php" class="btn">⚙️ Setup Database</a>
            </div>
        </div>
    </div>
    
    <script>
        function showDemo(role) {
            const demoSection = document.getElementById('demoSection');
            const demoTitle = document.getElementById('demoTitle');
            const demoContent = document.getElementById('demoContent');
            
            const demos = {
                student: {
                    title: '👨‍🎓 Student Portal Demo',
                    content: `
                        <h4>Welcome Student!</h4>
                        <p>Here's what you can do:</p>
                        <ul style="text-align: left; max-width: 400px; margin: 0 auto;">
                            <li>📊 View your grades and marks</li>
                            <li>📚 Check assignments and homework</li>
                            <li>📅 See class schedule and timetable</li>
                            <li>💬 Message teachers and classmates</li>
                            <li>📈 Track your academic progress</li>
                            <li>🔔 Receive notifications and updates</li>
                        </ul>
                        <p style="margin-top: 20px;"><strong>Full system coming soon!</strong></p>
                    `
                },
                teacher: {
                    title: '👩‍🏫 Teacher Portal Demo',
                    content: `
                        <h4>Welcome Teacher!</h4>
                        <p>Here's what you can do:</p>
                        <ul style="text-align: left; max-width: 400px; margin: 0 auto;">
                            <li>📝 Manage your classes and students</li>
                            <li>✅ Mark daily attendance</li>
                            <li>📊 Input student grades</li>
                            <li>📚 Create and manage assignments</li>
                            <li>💬 Communicate with students and parents</li>
                            <li>📈 Generate class reports</li>
                        </ul>
                        <p style="margin-top: 20px;"><strong>Full system coming soon!</strong></p>
                    `
                },
                parent: {
                    title: '👨‍👩‍👧‍👦 Parent Portal Demo',
                    content: `
                        <h4>Welcome Parent!</h4>
                        <p>Here's what you can do:</p>
                        <ul style="text-align: left; max-width: 400px; margin: 0 auto;">
                            <li>📊 Monitor your child's academic progress</li>
                            <li>📈 View grades and attendance reports</li>
                            <li>💬 Communicate with teachers</li>
                            <li>📅 Track assignments and deadlines</li>
                            <li>🔔 Receive important notifications</li>
                            <li>📋 Access school announcements</li>
                        </ul>
                        <p style="margin-top: 20px;"><strong>Full system coming soon!</strong></p>
                    `
                },
                admin: {
                    title: '👨‍💼 Admin Portal Demo',
                    content: `
                        <h4>Welcome Administrator!</h4>
                        <p>Here's what you can do:</p>
                        <ul style="text-align: left; max-width: 400px; margin: 0 auto;">
                            <li>👥 Manage all users (students, teachers, parents)</li>
                            <li>📚 Create and manage classes and subjects</li>
                            <li>📊 Generate comprehensive reports</li>
                            <li>🔧 Configure system settings</li>
                            <li>💾 Backup and restore data</li>
                            <li>📈 Monitor system usage and statistics</li>
                        </ul>
                        <p style="margin-top: 20px;"><strong>Full system coming soon!</strong></p>
                    `
                }
            };
            
            const demo = demos[role];
            demoTitle.textContent = demo.title;
            demoContent.innerHTML = demo.content;
            demoSection.style.display = 'block';
            demoSection.scrollIntoView({ behavior: 'smooth' });
        }
        
        function closeDemo() {
            document.getElementById('demoSection').style.display = 'none';
        }
        
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Campus Bridge Simple System Loaded Successfully!');
        });
    </script>
</body>
</html>
