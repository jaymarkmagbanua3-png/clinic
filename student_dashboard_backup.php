<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Campus Bridge</title>
    <meta name="description" content="Student portal for viewing grades, assignments, and class information">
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
        
        .grade-item {
            background: rgba(255,255,255,0.05);
            padding: 15px;
            border-radius: 10px;
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .grade-excellent { border-left: 4px solid #28a745; }
        .grade-good { border-left: 4px solid #17a2b8; }
        .grade-average { border-left: 4px solid #ffc107; }
        .grade-poor { border-left: 4px solid #dc3545; }
        
        .assignment-item {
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
        
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 10px;
            }
            
            .welcome-card, .info-card {
                padding: 20px;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="working_system.php">
                <i class="fas fa-graduation-cap me-2"></i>
                <strong>Campus Bridge</strong>
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="working_system.php">🏠 Home</a>
                <a class="nav-link" href="#" onclick="showProfile()">👤 Profile</a>
                <a class="nav-link" href="#" onclick="showMessages()">💬 Messages</a>
                <a class="nav-link" href="#" onclick="logout()">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <!-- Welcome Section -->
        <div class="welcome-card">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2><i class="fas fa-user-graduate me-2"></i>Welcome, Student!</h2>
                    <p class="lead">Your academic dashboard - Track your progress and stay updated!</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="stat-number">A-</div>
                    <div class="stat-label">Current GPA</div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row">
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">6</div>
                    <div class="stat-label">Active Courses</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">95%</div>
                    <div class="stat-label">Attendance</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">12</div>
                    <div class="stat-label">Assignments</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-card text-center">
                    <div class="stat-number">3</div>
                    <div class="stat-label">Upcoming Tests</div>
                </div>
            </div>
        </div>

        <!-- Recent Grades -->
        <div class="info-card">
            <h4><i class="fas fa-chart-line me-2"></i>Recent Grades</h4>
            <div class="grade-item grade-excellent">
                <div>
                    <strong>Mathematics</strong>
                    <div class="text-muted">Quiz #3 - Algebra</div>
                </div>
                <div class="text-end">
                    <div class="stat-number">92%</div>
                    <small>Excellent</small>
                </div>
            </div>
            <div class="grade-item grade-good">
                <div>
                    <strong>Science</strong>
                    <div class="text-muted">Lab Report - Chemistry</div>
                </div>
                <div class="text-end">
                    <div class="stat-number">85%</div>
                    <small>Good</small>
                </div>
            </div>
            <div class="grade-item grade-good">
                <div>
                    <strong>English</strong>
                    <div class="text-muted">Essay - Literature Analysis</div>
                </div>
                <div class="text-end">
                    <div class="stat-number">88%</div>
                    <small>Good</small>
                </div>
            </div>
            <div class="grade-item grade-average">
                <div>
                    <strong>History</strong>
                    <div class="text-muted">Presentation - World War II</div>
                </div>
                <div class="text-end">
                    <div class="stat-number">78%</div>
                    <small>Average</small>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="#" class="btn-custom">📊 View All Grades</a>
            </div>
        </div>

        <!-- Upcoming Assignments -->
        <div class="info-card">
            <h4><i class="fas fa-tasks me-2"></i>Upcoming Assignments</h4>
            <div class="assignment-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Mathematics Homework</strong>
                        <div class="text-muted">Chapter 5 Exercises 1-20</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-warning">Due Tomorrow</span>
                    </div>
                </div>
            </div>
            <div class="assignment-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Science Project</strong>
                        <div class="text-muted">Physics Experiment Report</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-info">Due in 3 days</span>
                    </div>
                </div>
            </div>
            <div class="assignment-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>English Essay</strong>
                        <div class="text-muted">Shakespeare Analysis</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-success">Due in 1 week</span>
                    </div>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="#" class="btn-custom">📝 Submit Assignment</a>
            </div>
        </div>

        <!-- Class Schedule -->
        <div class="info-card">
            <h4><i class="fas fa-calendar-alt me-2"></i>Today's Schedule</h4>
            <div class="assignment-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>08:00 - 09:00</strong>
                        <div class="text-muted">Mathematics - Room 201</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-success">Completed</span>
                    </div>
                </div>
            </div>
            <div class="assignment-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>09:30 - 10:30</strong>
                        <div class="text-muted">Science - Lab 101</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-primary">In Progress</span>
                    </div>
                </div>
            </div>
            <div class="assignment-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>11:00 - 12:00</strong>
                        <div class="text-muted">English - Room 305</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-secondary">Upcoming</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications -->
        <div class="info-card">
            <h4><i class="fas fa-bell me-2"></i>Recent Notifications</h4>
            <div class="assignment-item">
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle me-3 text-info"></i>
                    <div>
                        <strong>Math Test Tomorrow</strong>
                        <div class="text-muted">Study chapters 4-6 for tomorrow's test</div>
                    </div>
                </div>
            </div>
            <div class="assignment-item">
                <div class="d-flex align-items-center">
                    <i class="fas fa-trophy me-3 text-warning"></i>
                    <div>
                        <strong>Congratulations!</strong>
                        <div class="text-muted">You made the Honor Roll this semester</div>
                    </div>
                </div>
            </div>
            <div class="assignment-item">
                <div class="d-flex align-items-center">
                    <i class="fas fa-calendar me-3 text-success"></i>
                    <div>
                        <strong>Field Trip Next Week</strong>
                        <div class="text-muted">Science museum visit - permission slip required</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showProfile() {
            alert('Student Profile:\n\nName: John Doe\nGrade: 10th Section A\nStudent ID: STU001\nEmail: john.doe@school.edu\n\nThis is a demo profile. In the full system, you can edit your personal information, change password, and manage your account settings.');
        }

        function showMessages() {
            alert('Messages:\n\n👩‍🏫 Ms. Smith: "Great work on your math assignment!"\n📚 School Admin: "Remember to submit your science project"\n👨‍🎓 Mike Johnson: "Study group today at 3pm?"\n\nThis is a demo messaging system. In the full system, you can send and receive messages with teachers and classmates.');
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = 'working_system.php';
            }
        }

        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Student Dashboard Loaded Successfully!');
            
            // Simulate real-time updates
            setInterval(() => {
                const badges = document.querySelectorAll('.badge');
                badges.forEach(badge => {
                    badge.style.animation = 'pulse 2s';
                    setTimeout(() => {
                        badge.style.animation = '';
                    }, 2000);
                });
            }, 10000);
        });
    </script>
</body>
</html>
