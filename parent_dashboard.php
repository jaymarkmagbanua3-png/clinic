<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Dashboard - Campus Bridge</title>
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
        
        .child-item {
            background: rgba(255,255,255,0.05);
            padding: 15px;
            border-radius: 10px;
            margin: 10px 0;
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
                <a class="nav-link" href="#" onclick="viewProgress()">📊 View Progress</a>
                <a class="nav-link" href="#" onclick="messageTeacher()">💬 Message Teacher</a>
                <a class="nav-link" href="#" onclick="logout()">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="welcome-card">
            <h2><i class="fas fa-users me-2"></i>Welcome, Parent!</h2>
            <p class="lead">Monitor your children's academic progress and stay connected with their school.</p>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">2</div>
                    <div class="stat-label">Children</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">A-</div>
                    <div class="stat-label">Avg Grade</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">96%</div>
                    <div class="stat-label">Attendance</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">5</div>
                    <div class="stat-label">Messages</div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h4><i class="fas fa-child me-2"></i>My Children</h4>
            <div class="child-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>John Doe</strong>
                        <div class="text-muted">Grade 10 • Section A • Student ID: STU001</div>
                    </div>
                    <div class="text-end">
                        <div class="stat-number">A-</div>
                        <small>GPA</small>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="badge bg-success">Excellent Progress</span>
                    <span class="badge bg-info">Math Club</span>
                </div>
            </div>
            <div class="child-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Jane Doe</strong>
                        <div class="text-muted">Grade 8 • Section B • Student ID: STU002</div>
                    </div>
                    <div class="text-end">
                        <div class="stat-number">B+</div>
                        <small>GPA</small>
                    </div>
                </div>
                <div class="mt-2">
                    <span class="badge bg-warning">Needs Improvement</span>
                    <span class="badge bg-success">Science Club</span>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h4><i class="fas fa-bell me-2"></i>Recent Notifications</h4>
            <div class="child-item">
                <div class="d-flex align-items-center">
                    <i class="fas fa-trophy me-3 text-warning"></i>
                    <div>
                        <strong>John made Honor Roll!</strong>
                        <div class="text-muted">Congratulations - John achieved Honor Roll status this semester</div>
                    </div>
                </div>
            </div>
            <div class="child-item">
                <div class="d-flex align-items-center">
                    <i class="fas fa-calendar me-3 text-info"></i>
                    <div>
                        <strong>Parent-Teacher Meeting</strong>
                        <div class="text-muted">Scheduled for next Tuesday at 3:00 PM</div>
                    </div>
                </div>
            </div>
            <div class="child-item">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-3 text-warning"></i>
                    <div>
                        <strong>Jane - Math Test</strong>
                        <div class="text-muted">Upcoming math test on Friday - encourage studying</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function viewProgress() {
            alert('Academic Progress:\n\nJohn Doe (Grade 10):\n📊 Mathematics: 92% (Excellent)\n📊 Science: 88% (Good)\n📊 English: 85% (Good)\n📊 History: 78% (Average)\n\nJane Doe (Grade 8):\n📊 Mathematics: 82% (Good)\n📊 Science: 90% (Excellent)\n📊 English: 78% (Average)\n📊 History: 85% (Good)\n\nThis is a demo progress report. In the full system, you can view detailed progress reports and trends.');
        }

        function messageTeacher() {
            alert('Teacher Messages:\n\n📩 Ms. Smith (Math): "John is doing excellently in class!"\n📩 Mr. Johnson (Science): "Jane shows great potential in science"\n📩 Ms. Davis (English): "Both children are active participants"\n\nThis is a demo messaging system. In the full system, you can send and receive messages with teachers.');
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'working_system.php';
            }
        }
    </script>
</body>
</html>
