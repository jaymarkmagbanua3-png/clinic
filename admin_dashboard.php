<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Campus Bridge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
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
        
        .dashboard-container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .welcome-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .info-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            padding: 25px;
            margin: 15px 0;
            transition: transform 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
        }
        
        .btn-custom {
            background: white;
            color: #667eea;
            padding: 10px 20px;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
            transition: all 0.3s ease;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #fff;
        }
        
        .stat-label {
            color: rgba(255,255,255,0.8);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="working_system.php">
                <i class="fas fa-graduation-cap me-2"></i>
                <strong>Campus Bridge</strong>
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="working_system.php">🏠 Home</a>
                <a class="nav-link" href="#" onclick="manageUsers()">👥 Manage Users</a>
                <a class="nav-link" href="#" onclick="viewReports()">📊 Reports</a>
                <a class="nav-link" href="#" onclick="systemSettings()">⚙️ Settings</a>
                <a class="nav-link" href="#" onclick="logout()">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="welcome-card">
            <h2><i class="fas fa-shield-alt me-2"></i>Welcome, Administrator!</h2>
            <p class="lead">Complete control over your school management system. Monitor, manage, and optimize your educational institution.</p>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">485</div>
                    <div class="stat-label">Total Students</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">32</div>
                    <div class="stat-label">Teachers</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">156</div>
                    <div class="stat-label">Parents</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">24</div>
                    <div class="stat-label">Classes</div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h4><i class="fas fa-chart-bar me-2"></i>System Overview</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="info-card">
                        <h5>Academic Performance</h5>
                        <div class="stat-number">87%</div>
                        <div class="stat-label">Overall Pass Rate</div>
                        <div class="stat-number">3.2</div>
                        <div class="stat-label">Average GPA</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-card">
                        <h5>System Usage</h5>
                        <div class="stat-number">94%</div>
                        <div class="stat-label">Daily Active Users</div>
                        <div class="stat-number">1,247</div>
                        <div class="stat-label">Messages Today</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h4><i class="fas fa-tasks me-2"></i>Quick Actions</h4>
            <div class="row">
                <div class="col-md-3">
                    <a href="#" class="btn-custom" onclick="addStudent()">➕ Add Student</a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="btn-custom" onclick="addTeacher()">➕ Add Teacher</a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="btn-custom" onclick="createClass()">➕ Create Class</a>
                </div>
                <div class="col-md-3">
                    <a href="#" class="btn-custom" onclick="generateReport()">📊 Generate Report</a>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h4><i class="fas fa-bell me-2"></i>System Alerts</h4>
            <div class="alert alert-success">
                <strong>✅ System Status:</strong> All systems operational
            </div>
            <div class="alert alert-info">
                <strong>📊 Today's Activity:</strong> 412 active users, 89 messages sent
            </div>
            <div class="alert alert-warning">
                <strong>⚠️ Pending:</strong> 3 teacher approvals, 12 parent registrations
            </div>
        </div>
    </div>

    <script>
        function manageUsers() {
            alert('User Management:\n\nTotal Users: 673\n👥 Students: 485\n👩‍🏫 Teachers: 32\n👨‍👩‍👧‍👦 Parents: 156\n\nRecent Activity:\n✅ 5 new students registered\n⏳ 3 teacher accounts pending approval\n✅ 12 parent accounts activated\n\nThis is a demo user management system. In the full system, you can add, edit, and manage all user accounts.');
        }

        function viewReports() {
            alert('System Reports:\n\n📊 Academic Reports:\n• Grade Distribution Analysis\n• Student Performance Trends\n• Subject-wise Performance\n• Attendance Reports\n\n📈 Administrative Reports:\n• System Usage Statistics\n• User Activity Logs\n• Resource Utilization\n• Financial Reports (if applicable)\n\nThis is a demo reports system. In the full system, you can generate comprehensive reports with charts and analytics.');
        }

        function systemSettings() {
            alert('System Settings:\n\n⚙️ Configuration:\n• School Information\n• Academic Calendar\n• Grade Scales\n• Notification Settings\n\n🔒 Security:\n• User Permissions\n• Password Policies\n• Access Controls\n• Audit Logs\n\n📱 Integration:\n• Email Settings\n• SMS Notifications\n• Third-party Integrations\n\nThis is a demo settings system. In the full system, you can configure all aspects of your school management system.');
        }

        function addStudent() {
            alert('Add New Student:\n\nRequired Information:\n• Student Name\n• Grade/Class\n• Date of Birth\n• Parent/Guardian Information\n• Contact Details\n\nThis is a demo form. In the full system, you can add new students with complete information and automatic account creation.');
        }

        function addTeacher() {
            alert('Add New Teacher:\n\nRequired Information:\n• Teacher Name\n• Subjects to Teach\n• Qualifications\n• Contact Information\n• Employment Details\n\nThis is a demo form. In the full system, you can add new teachers with complete professional information and subject assignments.');
        }

        function createClass() {
            alert('Create New Class:\n\nClass Details:\n• Class Name/Section\n• Grade Level\n• Assigned Teacher\n• Subject\n• Schedule\n• Maximum Capacity\n\nThis is a demo form. In the full system, you can create classes with complete scheduling and teacher assignments.');
        }

        function generateReport() {
            alert('Report Generation:\n\nSelect Report Type:\n📊 Academic Performance Report\n📈 Attendance Report\n👥 User Activity Report\n💰 Financial Report\n📋 Custom Report\n\nThis is a demo report generator. In the full system, you can generate detailed reports with filters, charts, and export options.');
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'working_system.php';
            }
        }
    </script>
</body>
</html>
