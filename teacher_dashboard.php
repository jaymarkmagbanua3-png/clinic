<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Campus Bridge</title>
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
        
        .class-item {
            background: rgba(255,255,255,0.05);
            padding: 15px;
            border-radius: 10px;
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
                <a class="nav-link" href="#" onclick="markAttendance()">✅ Mark Attendance</a>
                <a class="nav-link" href="#" onclick="inputGrades()">📝 Input Grades</a>
                <a class="nav-link" href="#" onclick="logout()">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="welcome-card">
            <h2><i class="fas fa-chalkboard-teacher me-2"></i>Welcome, Teacher!</h2>
            <p class="lead">Manage your classes, track student progress, and streamline your teaching.</p>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">4</div>
                    <div class="stat-label">Active Classes</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">120</div>
                    <div class="stat-label">Total Students</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">8</div>
                    <div class="stat-label">Assignments</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">96%</div>
                    <div class="stat-label">Class Avg</div>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h4><i class="fas fa-users me-2"></i>My Classes</h4>
            <div class="class-item">
                <div>
                    <strong>Grade 10 - Mathematics</strong>
                    <div class="text-muted">30 students • Room 201</div>
                </div>
                <a href="#" class="btn-custom">Manage</a>
            </div>
            <div class="class-item">
                <div>
                    <strong>Grade 10 - Science</strong>
                    <div class="text-muted">32 students • Lab 101</div>
                </div>
                <a href="#" class="btn-custom">Manage</a>
            </div>
            <div class="class-item">
                <div>
                    <strong>Grade 11 - Physics</strong>
                    <div class="text-muted">28 students • Room 305</div>
                </div>
                <a href="#" class="btn-custom">Manage</a>
            </div>
            <div class="class-item">
                <div>
                    <strong>Grade 11 - Chemistry</strong>
                    <div class="text-muted">30 students • Lab 102</div>
                </div>
                <a href="#" class="btn-custom">Manage</a>
            </div>
        </div>

        <div class="info-card">
            <h4><i class="fas fa-tasks me-2"></i>Recent Activity</h4>
            <div class="class-item">
                <div>
                    <strong>Grades Submitted</strong>
                    <div class="text-muted">Math Quiz #3 - 30 students graded</div>
                </div>
                <span class="badge bg-success">Completed</span>
            </div>
            <div class="class-item">
                <div>
                    <strong>Assignment Created</strong>
                    <div class="text-muted">Science Project - Due next week</div>
                </div>
                <span class="badge bg-info">Active</span>
            </div>
        </div>
    </div>

    <script>
        function markAttendance() {
            alert('Attendance System:\n\nToday\'s Classes:\n✅ Grade 10 Math - 28/30 Present\n✅ Grade 10 Science - 30/32 Present\n⏳ Grade 11 Physics - Pending\n⏳ Grade 11 Chemistry - Pending\n\nThis is a demo attendance system. In the full system, you can mark attendance for each class and generate reports.');
        }

        function inputGrades() {
            alert('Grade Input System:\n\nRecent Assignments:\n📝 Math Quiz #3 - Grades entered\n📝 Science Lab Report - Pending\n📝 Physics Test - Pending\n📝 Chemistry Homework - Pending\n\nThis is a demo grade system. In the full system, you can input grades for assignments, tests, and generate grade reports.');
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'working_system.php';
            }
        }
    </script>
</body>
</html>
