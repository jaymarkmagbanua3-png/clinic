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
            overflow-x: hidden;
        }
        
        #particle-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }
        
        .navbar {
            background: rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            z-index: 1000;
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            transition: transform 0.3s;
        }
        
        .navbar-brand:hover {
            transform: scale(1.05);
        }
        
        .nav-link {
            position: relative;
            transition: all 0.3s;
            margin: 0 5px;
            padding: 8px 15px !important;
            border-radius: 20px;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: white;
            transition: all 0.3s;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after {
            width: 70%;
        }
        
        .dashboard-container {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        .welcome-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            margin: 20px 0;
            border: 1px solid rgba(255,255,255,0.2);
            transform-style: preserve-3d;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .welcome-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        
        .welcome-content {
            position: relative;
            z-index: 1;
        }
        
        .info-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 25px;
            margin: 15px 0;
            transform-style: preserve-3d;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
        }
        
        .info-card:hover {
            transform: perspective(1000px) rotateX(2deg) rotateY(-2deg) translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            background: rgba(255,255,255,0.15);
        }
        
        .info-card h4 {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-card h4 i {
            font-size: 1.3em;
        }
        
        .stat-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }
        
        .stat-card:hover::after {
            transform: scaleX(1);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            background: linear-gradient(135deg, #fff 0%, #e0e0e0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .grade-item {
            background: rgba(255,255,255,0.05);
            padding: 18px 20px;
            border-radius: 12px;
            margin: 12px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            cursor: pointer;
        }
        
        .grade-item:hover {
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        
        .grade-excellent { border-left-color: #28a745; }
        .grade-good { border-left-color: #17a2b8; }
        .grade-average { border-left-color: #ffc107; }
        .grade-poor { border-left-color: #dc3545; }
        
        .grade-score {
            font-size: 2rem;
            font-weight: bold;
        }
        
        .assignment-item {
            background: rgba(255,255,255,0.05);
            padding: 18px 20px;
            border-radius: 12px;
            margin: 12px 0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .assignment-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, rgba(102,126,234,0.3), transparent);
            transition: width 0.3s;
        }
        
        .assignment-item:hover {
            transform: translateX(5px);
            background: rgba(255,255,255,0.08);
        }
        
        .assignment-item:hover::before {
            width: 100%;
        }
        
        .btn-custom {
            background: linear-gradient(135deg, #fff 0%, #f0f0f0 100%);
            color: #667eea;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 5px;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }
        
        .btn-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.5s;
        }
        
        .btn-custom:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            color: #667eea;
        }
        
        .btn-custom:hover::before {
            left: 100%;
        }
        
        .btn-custom:active {
            transform: translateY(-1px) scale(1.02);
        }
        
        .badge-pulse {
            animation: badgePulse 2s infinite;
        }
        
        @keyframes badgePulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(255,255,255,0); }
        }
        
        .progress-container {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            overflow: hidden;
            height: 8px;
            margin: 10px 0;
        }
        
        .progress-bar-animated {
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            animation: progressGrow 1.5s ease-out forwards;
            transform-origin: left;
        }
        
        @keyframes progressGrow {
            from { transform: scaleX(0); }
        }
        
        .notification-item {
            background: rgba(255,255,255,0.05);
            padding: 15px 20px;
            border-radius: 12px;
            margin: 10px 0;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .notification-item:hover {
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        
        .notification-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
            animation: iconFloat 3s ease-in-out infinite;
        }
        
        @keyframes iconFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        
        .notification-icon.info { background: rgba(23, 162, 184, 0.2); color: #17a2b8; }
        .notification-icon.success { background: rgba(40, 167, 69, 0.2); color: #28a745; }
        .notification-icon.warning { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
        
        .float-element {
            animation: floating 4s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-10px) rotate(1deg); }
            50% { transform: translateY(-5px) rotate(0deg); }
            75% { transform: translateY(-15px) rotate(-1deg); }
        }
        
        .glow-text {
            text-shadow: 0 0 20px rgba(255,255,255,0.5), 0 0 40px rgba(255,255,255,0.3);
        }
        
        .timeline-item {
            position: relative;
            padding-left: 30px;
            margin: 15px 0;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            bottom: -20px;
            width: 2px;
            background: rgba(255,255,255,0.2);
        }
        
        .timeline-item:last-child::before {
            display: none;
        }
        
        .timeline-dot {
            position: absolute;
            left: 0;
            top: 5px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #667eea;
            border: 3px solid rgba(255,255,255,0.3);
            transition: all 0.3s;
        }
        
        .timeline-item:hover .timeline-dot {
            transform: scale(1.2);
            box-shadow: 0 0 15px rgba(102,126,234,0.5);
        }
        
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }
        
        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 10px;
            }
            
            .welcome-card, .info-card, .stat-card {
                padding: 20px;
                margin: 10px 0;
            }
            
            .stat-number {
                font-size: 2rem;
            }
        }
        .text-white-50 {
            color: rgba(255,255,255,0.6) !important;
        }
    </style>
</head>
<body>
    <canvas id="particle-canvas"></canvas>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="working_system.php">
                <i class="fas fa-graduation-cap me-2 float-element"></i>
                <strong>Campus Bridge</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="working_system.php">
                        <i class="fas fa-home me-1"></i> Home
                    </a>
                    <a class="nav-link" href="#" onclick="showProfileModal()">
                        <i class="fas fa-user me-1"></i> Profile
                    </a>
                    <a class="nav-link" href="#" onclick="showMessagesModal()">
                        <i class="fas fa-comments me-1"></i> Messages
                        <span class="badge bg-danger badge-pulse ms-1">3</span>
                    </a>
                    <a class="nav-link" href="#" onclick="confirmLogout()">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="welcome-card animate-on-scroll" data-delay="0">
            <div class="welcome-content">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="glow-text"><i class="fas fa-user-graduate me-2"></i>Welcome, Student!</h2>
                        <p class="lead mb-3">Your academic dashboard - Track your progress and stay updated!</p>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Active</span>
                            <span class="badge bg-info"><i class="fas fa-clock me-1"></i>Semester 2</span>
                            <span class="badge bg-warning"><i class="fas fa-star me-1"></i>Honor Roll</span>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="position-relative d-inline-block">
                            <svg viewBox="0 0 100 100" class="float-element" style="width: 120px; height: 120px;">
                                <circle cx="50" cy="50" r="45" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="8"/>
                                <circle cx="50" cy="50" r="45" fill="none" stroke="white" stroke-width="8" 
                                    stroke-dasharray="283" stroke-dashoffset="28" stroke-linecap="round"
                                    style="transform: rotate(-90deg); transform-origin: center;"/>
                            </svg>
                            <div class="position-absolute top-50 start-50 translate-middle">
                                <div class="stat-number" style="font-size: 2rem;" data-counter="92" data-suffix="%">0%</div>
                            </div>
                        </div>
                        <div class="stat-label">Current GPA</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card animate-on-scroll" data-delay="100">
                    <div class="stat-number" data-counter="6">0</div>
                    <div class="stat-label">Active Courses</div>
                    <div class="progress-container mt-2">
                        <div class="progress-bar-animated" style="width: 75%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card animate-on-scroll" data-delay="200">
                    <div class="stat-number" data-counter="95" data-suffix="%">0%</div>
                    <div class="stat-label">Attendance</div>
                    <div class="progress-container mt-2">
                        <div class="progress-bar-animated" style="width: 95%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card animate-on-scroll" data-delay="300">
                    <div class="stat-number" data-counter="12">0</div>
                    <div class="stat-label">Assignments</div>
                    <div class="progress-container mt-2">
                        <div class="progress-bar-animated" style="width: 60%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card animate-on-scroll" data-delay="400">
                    <div class="stat-number" data-counter="3">0</div>
                    <div class="stat-label">Upcoming Tests</div>
                    <div class="progress-container mt-2">
                        <div class="progress-bar-animated" style="width: 30%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="info-card animate-on-scroll" data-delay="100">
                    <h4><i class="fas fa-chart-line"></i>Recent Grades</h4>
                    <div class="grade-item grade-excellent" onclick="showGradeDetail('Mathematics', 92, 'Quiz #3 - Algebra')">
                        <div>
                            <strong>Mathematics</strong>
                            <div class="text-white-50 small">Quiz #3 - Algebra</div>
                            <div class="progress-container mt-1" style="height: 4px; width: 150px;">
                                <div class="progress-bar-animated" style="width: 92%"></div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="grade-score">92%</div>
                            <small class="badge bg-success">Excellent</small>
                        </div>
                    </div>
                    <div class="grade-item grade-good" onclick="showGradeDetail('Science', 85, 'Lab Report - Chemistry')">
                        <div>
                            <strong>Science</strong>
                            <div class="text-white-50 small">Lab Report - Chemistry</div>
                            <div class="progress-container mt-1" style="height: 4px; width: 150px;">
                                <div class="progress-bar-animated" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="grade-score">85%</div>
                            <small class="badge bg-info">Good</small>
                        </div>
                    </div>
                    <div class="grade-item grade-good" onclick="showGradeDetail('English', 88, 'Essay - Literature Analysis')">
                        <div>
                            <strong>English</strong>
                            <div class="text-white-50 small">Essay - Literature Analysis</div>
                            <div class="progress-container mt-1" style="height: 4px; width: 150px;">
                                <div class="progress-bar-animated" style="width: 88%"></div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="grade-score">88%</div>
                            <small class="badge bg-info">Good</small>
                        </div>
                    </div>
                    <div class="grade-item grade-average" onclick="showGradeDetail('History', 78, 'Presentation - World War II')">
                        <div>
                            <strong>History</strong>
                            <div class="text-white-50 small">Presentation - World War II</div>
                            <div class="progress-container mt-1" style="height: 4px; width: 150px;">
                                <div class="progress-bar-animated" style="width: 78%"></div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="grade-score">78%</div>
                            <small class="badge bg-warning">Average</small>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <button class="btn-custom" onclick="showToast('Loading all grades...', 'info')">
                            <i class="fas fa-chart-bar"></i> View All Grades
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="info-card animate-on-scroll" data-delay="200">
                    <h4><i class="fas fa-tasks"></i>Upcoming Assignments</h4>
                    <div class="assignment-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong><i class="fas fa-calculator me-2 text-warning"></i>Mathematics Homework</strong>
                                <div class="text-white-50 small">Chapter 5 Exercises 1-20</div>
                                <div class="mt-2">
                                    <span class="badge bg-danger badge-pulse">Due Tomorrow</span>
                                    <small class="ms-2 text-white-50">Priority: High</small>
                                </div>
                            </div>
                            <button class="btn btn-sm btn-outline-light" onclick="showToast('Assignment marked as in progress', 'success')">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                    </div>
                    <div class="assignment-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong><i class="fas fa-flask me-2 text-info"></i>Science Project</strong>
                                <div class="text-white-50 small">Physics Experiment Report</div>
                                <div class="mt-2">
                                    <span class="badge bg-info">Due in 3 days</span>
                                    <small class="ms-2 text-white-50">Priority: Medium</small>
                                </div>
                            </div>
                            <button class="btn btn-sm btn-outline-light" onclick="showToast('Opening project details...', 'info')">
                                <i class="fas fa-info-circle"></i>
                            </button>
                        </div>
                    </div>
                    <div class="assignment-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong><i class="fas fa-book me-2 text-success"></i>English Essay</strong>
                                <div class="text-white-50 small">Shakespeare Analysis</div>
                                <div class="mt-2">
                                    <span class="badge bg-success">Due in 1 week</span>
                                    <small class="ms-2 text-white-50">Priority: Low</small>
                                </div>
                            </div>
                            <button class="btn btn-sm btn-outline-light" onclick="showToast('Essay template downloaded', 'success')">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <button class="btn-custom" onclick="showAssignmentModal()">
                            <i class="fas fa-upload"></i> Submit Assignment
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="info-card animate-on-scroll" data-delay="300">
                    <h4><i class="fas fa-calendar-alt"></i>Today's Schedule</h4>
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background: #28a745;"></div>
                        <div class="assignment-item" style="margin-left: 10px;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><i class="fas fa-check-circle me-2 text-success"></i>08:00 - 09:00</strong>
                                    <div class="text-white-50 small">Mathematics - Room 201</div>
                                </div>
                                <span class="badge bg-success">Completed</span>
                            </div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background: #007bff; animation: badgePulse 2s infinite;"></div>
                        <div class="assignment-item" style="margin-left: 10px;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><i class="fas fa-play-circle me-2 text-primary"></i>09:30 - 10:30</strong>
                                    <div class="text-white-50 small">Science - Lab 101</div>
                                </div>
                                <span class="badge bg-primary">In Progress</span>
                            </div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background: #6c757d;"></div>
                        <div class="assignment-item" style="margin-left: 10px;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><i class="fas fa-clock me-2 text-secondary"></i>11:00 - 12:00</strong>
                                    <div class="text-white-50 small">English - Room 305</div>
                                </div>
                                <span class="badge bg-secondary">Upcoming</span>
                            </div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background: #6c757d;"></div>
                        <div class="assignment-item" style="margin-left: 10px;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><i class="fas fa-clock me-2 text-secondary"></i>13:00 - 14:00</strong>
                                    <div class="text-white-50 small">History - Room 102</div>
                                </div>
                                <span class="badge bg-secondary">Upcoming</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="info-card animate-on-scroll" data-delay="400">
                    <h4><i class="fas fa-bell"></i>Recent Notifications</h4>
                    <div class="notification-item" onclick="showNotificationDetail('math-test')">
                        <div class="notification-icon info">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="flex-grow-1">
                            <strong>Math Test Tomorrow</strong>
                            <div class="text-white-50 small">Study chapters 4-6 for tomorrow's test</div>
                            <small class="text-white-50">2 hours ago</small>
                        </div>
                        <span class="badge bg-danger">New</span>
                    </div>
                    <div class="notification-item" onclick="showNotificationDetail('honor-roll')">
                        <div class="notification-icon success">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="flex-grow-1">
                            <strong>Congratulations!</strong>
                            <div class="text-white-50 small">You made the Honor Roll this semester</div>
                            <small class="text-white-50">Yesterday</small>
                        </div>
                    </div>
                    <div class="notification-item" onclick="showNotificationDetail('field-trip')">
                        <div class="notification-icon warning">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="flex-grow-1">
                            <strong>Field Trip Next Week</strong>
                            <div class="text-white-50 small">Science museum visit - permission slip required</div>
                            <small class="text-white-50">2 days ago</small>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <button class="btn-custom" onclick="showToast('All notifications marked as read', 'success')">
                            <i class="fas fa-check-double"></i> Mark All Read
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="info-card animate-on-scroll" data-delay="500">
            <h4><i class="fas fa-bolt"></i>Quick Actions</h4>
            <div class="row text-center">
                <div class="col-6 col-md-3 mb-3">
                    <button class="btn btn-outline-light w-100 py-3" onclick="showToast('Opening course materials...', 'info')">
                        <i class="fas fa-book fa-2x mb-2 d-block"></i>
                        <small>Course Materials</small>
                    </button>
                </div>
                <div class="col-6 col-md-3 mb-3">
                    <button class="btn btn-outline-light w-100 py-3" onclick="showToast('Opening grade report...', 'info')">
                        <i class="fas fa-file-alt fa-2x mb-2 d-block"></i>
                        <small>Grade Report</small>
                    </button>
                </div>
                <div class="col-6 col-md-3 mb-3">
                    <button class="btn btn-outline-light w-100 py-3" onclick="showToast('Opening attendance record...', 'info')">
                        <i class="fas fa-clipboard-check fa-2x mb-2 d-block"></i>
                        <small>Attendance</small>
                    </button>
                </div>
                <div class="col-6 col-md-3 mb-3">
                    <button class="btn btn-outline-light w-100 py-3" onclick="showToast('Connecting to help desk...', 'info')">
                        <i class="fas fa-headset fa-2x mb-2 d-block"></i>
                        <small>Help Desk</small>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Particle System
        const canvas = document.getElementById('particle-canvas');
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        const particles = [];
        const particleCount = 60;

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 3 + 1;
                this.speedX = Math.random() * 0.5 - 0.25;
                this.speedY = Math.random() * 0.5 - 0.25;
                this.opacity = Math.random() * 0.5 + 0.2;
            }

            update() {
                this.x += this.speedX;
                this.y += this.speedY;

                if (this.x > canvas.width) this.x = 0;
                if (this.x < 0) this.x = canvas.width;
                if (this.y > canvas.height) this.y = 0;
                if (this.y < 0) this.y = canvas.height;
            }

            draw() {
                ctx.fillStyle = `rgba(255, 255, 255, ${this.opacity})`;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        function connectParticles() {
            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const distance = Math.sqrt(dx * dx + dy * dy);

                    if (distance < 120) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(255, 255, 255, ${0.1 * (1 - distance / 120)})`;
                        ctx.lineWidth = 1;
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.stroke();
                    }
                }
            }
        }

        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            connectParticles();
            requestAnimationFrame(animateParticles);
        }

        animateParticles();

        window.addEventListener('resize', () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });

        // Scroll Animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = entry.target.dataset.delay || 0;
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, delay);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });

        // Animated Counters
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.dataset.counter);
                    const suffix = entry.target.dataset.suffix || '';
                    const duration = 2000;
                    const step = target / (duration / 16);
                    let current = 0;

                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            entry.target.textContent = target + suffix;
                            clearInterval(timer);
                        } else {
                            entry.target.textContent = Math.floor(current) + suffix;
                        }
                    }, 16);

                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        document.querySelectorAll('[data-counter]').forEach(counter => {
            counterObserver.observe(counter);
        });

        // Toast Notifications
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `cb-toast cb-toast-${type}`;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            `;
            
            document.body.appendChild(toast);
            
            requestAnimationFrame(() => {
                toast.classList.add('show');
            });

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Modal Functions
        function showProfileModal() {
            const modal = document.createElement('div');
            modal.className = 'cb-modal-overlay';
            modal.innerHTML = `
                <div class="cb-modal">
                    <div class="cb-modal-header">
                        <h5><i class="fas fa-user-circle me-2"></i>Student Profile</h5>
                        <button class="cb-modal-close" onclick="this.closest('.cb-modal-overlay').remove()">&times;</button>
                    </div>
                    <div class="cb-modal-body">
                        <div class="text-center mb-4">
                            <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto; font-size: 3rem; color: white;">
                                <i class="fas fa-user"></i>
                            </div>
                            <h4 class="mt-3">John Doe</h4>
                            <p class="text-muted">Grade 10, Section A</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <tr><td><strong>Student ID:</strong></td><td>STU001</td></tr>
                                <tr><td><strong>Email:</strong></td><td>john.doe@school.edu</td></tr>
                                <tr><td><strong>Phone:</strong></td><td>+1 234 567 8900</td></tr>
                                <tr><td><strong>Enrollment:</strong></td><td>September 2022</td></tr>
                            </table>
                        </div>
                    </div>
                    <div class="cb-modal-footer">
                        <button class="cb-btn cb-btn-secondary" onclick="this.closest('.cb-modal-overlay').remove()">Close</button>
                        <button class="cb-btn cb-btn-primary" onclick="showToast('Profile edit coming soon!', 'info')">Edit Profile</button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            requestAnimationFrame(() => modal.classList.add('show'));
        }

        function showMessagesModal() {
            const modal = document.createElement('div');
            modal.className = 'cb-modal-overlay';
            modal.innerHTML = `
                <div class="cb-modal" style="max-width: 600px;">
                    <div class="cb-modal-header">
                        <h5><i class="fas fa-comments me-2"></i>Messages</h5>
                        <button class="cb-modal-close" onclick="this.closest('.cb-modal-overlay').remove()">&times;</button>
                    </div>
                    <div class="cb-modal-body">
                        <div class="list-group">
                            <div class="list-group-item d-flex align-items-center p-3" style="border-radius: 10px; margin-bottom: 10px; background: rgba(102,126,234,0.1);">
                                <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <i class="fas fa-chalkboard-teacher text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Ms. Smith (Math)</h6>
                                    <p class="mb-1 text-muted">Great work on your math assignment!</p>
                                    <small class="text-muted">2 hours ago</small>
                                </div>
                                <span class="badge bg-primary">New</span>
                            </div>
                            <div class="list-group-item d-flex align-items-center p-3" style="border-radius: 10px; margin-bottom: 10px;">
                                <div style="width: 50px; height: 50px; background: #28a745; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <i class="fas fa-school text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">School Admin</h6>
                                    <p class="mb-1 text-muted">Remember to submit your science project</p>
                                    <small class="text-muted">Yesterday</small>
                                </div>
                            </div>
                            <div class="list-group-item d-flex align-items-center p-3" style="border-radius: 10px; margin-bottom: 10px;">
                                <div style="width: 50px; height: 50px; background: #ffc107; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Mike Johnson</h6>
                                    <p class="mb-1 text-muted">Study group today at 3pm?</p>
                                    <small class="text-muted">3 days ago</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="cb-modal-footer">
                        <button class="cb-btn cb-btn-secondary" onclick="this.closest('.cb-modal-overlay').remove()">Close</button>
                        <button class="cb-btn cb-btn-primary" onclick="showToast('New message feature coming soon!', 'info')">
                            <i class="fas fa-plus me-1"></i> New Message
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            requestAnimationFrame(() => modal.classList.add('show'));
        }

        function confirmLogout() {
            const modal = document.createElement('div');
            modal.className = 'cb-modal-overlay';
            modal.innerHTML = `
                <div class="cb-modal" style="max-width: 400px;">
                    <div class="cb-modal-body text-center pt-4">
                        <div style="width: 80px; height: 80px; background: rgba(220,53,69,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                            <i class="fas fa-sign-out-alt fa-2x text-danger"></i>
                        </div>
                        <h5>Confirm Logout</h5>
                        <p class="text-muted">Are you sure you want to logout?</p>
                    </div>
                    <div class="cb-modal-footer justify-content-center">
                        <button class="cb-btn cb-btn-secondary" onclick="this.closest('.cb-modal-overlay').remove()">Cancel</button>
                        <button class="cb-btn" style="background: #dc3545; color: white;" onclick="window.location.href='working_system.php'">Logout</button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            requestAnimationFrame(() => modal.classList.add('show'));
        }

        function showGradeDetail(subject, score, description) {
            showToast(`${subject}: ${score}% - ${description}`, 'info');
        }

        function showAssignmentModal() {
            const modal = document.createElement('div');
            modal.className = 'cb-modal-overlay';
            modal.innerHTML = `
                <div class="cb-modal" style="max-width: 500px;">
                    <div class="cb-modal-header">
                        <h5><i class="fas fa-upload me-2"></i>Submit Assignment</h5>
                        <button class="cb-modal-close" onclick="this.closest('.cb-modal-overlay').remove()">&times;</button>
                    </div>
                    <div class="cb-modal-body">
                        <div class="mb-3">
                            <label class="form-label">Select Assignment</label>
                            <select class="form-select">
                                <option>Mathematics Homework - Chapter 5</option>
                                <option>Science Project Report</option>
                                <option>English Essay</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload File</label>
                            <div class="border border-dashed rounded p-4 text-center" style="border-style: dashed !important; cursor: pointer;" onclick="showToast('File picker would open here', 'info')">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                                <p class="text-muted mb-0">Click to upload or drag and drop</p>
                                <small class="text-muted">PDF, DOC, DOCX up to 10MB</small>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Comments (Optional)</label>
                            <textarea class="form-control" rows="3" placeholder="Add any comments for your teacher..."></textarea>
                        </div>
                    </div>
                    <div class="cb-modal-footer">
                        <button class="cb-btn cb-btn-secondary" onclick="this.closest('.cb-modal-overlay').remove()">Cancel</button>
                        <button class="cb-btn cb-btn-primary" onclick="showToast('Assignment submitted successfully!', 'success'); this.closest('.cb-modal-overlay').remove()">
                            <i class="fas fa-paper-plane me-1"></i> Submit
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            requestAnimationFrame(() => modal.classList.add('show'));
        }

        function showNotificationDetail(id) {
            const details = {
                'math-test': 'Important: Math test tomorrow covering chapters 4-6. Topics include algebra, linear equations, and graphing.',
                'honor-roll': 'Congratulations! You have achieved Honor Roll status for this semester with a GPA of 3.8 or higher.',
                'field-trip': 'Field trip to the Science Museum next Friday. Please bring your signed permission slip by Wednesday.'
            };
            showToast(details[id] || 'Notification details', 'info');
        }

        // Add CSS for modals and toasts
        const style = document.createElement('style');
        style.textContent = `
            .cb-modal-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.6);
                display: flex;
                align-items: center;
                justify-content: center;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s;
                z-index: 10000;
                backdrop-filter: blur(5px);
            }
            
            .cb-modal-overlay.show {
                opacity: 1;
                pointer-events: auto;
            }
            
            .cb-modal {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 20px;
                max-width: 500px;
                width: 90%;
                transform: scale(0.8) translateY(20px);
                transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                overflow: hidden;
                color: white;
                box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            }
            
            .cb-modal-overlay.show .cb-modal {
                transform: scale(1) translateY(0);
            }
            
            .cb-modal-header {
                padding: 20px 25px;
                border-bottom: 1px solid rgba(255,255,255,0.2);
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .cb-modal-header h5 {
                margin: 0;
                font-weight: 600;
            }
            
            .cb-modal-close {
                background: rgba(255,255,255,0.2);
                border: none;
                font-size: 24px;
                cursor: pointer;
                color: white;
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s;
            }
            
            .cb-modal-close:hover {
                background: rgba(255,255,255,0.3);
                transform: rotate(90deg);
            }
            
            .cb-modal-body {
                padding: 25px;
            }
            
            .cb-modal-footer {
                padding: 20px 25px;
                border-top: 1px solid rgba(255,255,255,0.2);
                display: flex;
                gap: 10px;
                justify-content: flex-end;
            }
            
            .cb-btn {
                padding: 10px 25px;
                border: none;
                border-radius: 25px;
                cursor: pointer;
                font-weight: 500;
                transition: all 0.3s;
            }
            
            .cb-btn-primary {
                background: white;
                color: #667eea;
            }
            
            .cb-btn-secondary {
                background: rgba(255,255,255,0.2);
                color: white;
            }
            
            .cb-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            }
            
            .cb-toast {
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: white;
                padding: 15px 25px;
                border-radius: 12px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.3);
                display: flex;
                align-items: center;
                gap: 12px;
                transform: translateX(150%);
                transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                z-index: 10001;
                color: #333;
                min-width: 300px;
            }
            
            .cb-toast.show {
                transform: translateX(0);
            }
            
            .cb-toast-success { border-left: 4px solid #28a745; }
            .cb-toast-error { border-left: 4px solid #dc3545; }
            .cb-toast-info { border-left: 4px solid #17a2b8; }
            
            .form-select, .form-control {
                background: rgba(255,255,255,0.1);
                border: 1px solid rgba(255,255,255,0.3);
                color: white;
            }
            
            .form-select option {
                background: #667eea;
                color: white;
            }
            
            .form-control::placeholder {
                color: rgba(255,255,255,0.5);
            }
            
            .text-muted {
                color: rgba(255,255,255,0.7) !important;
            }
            
            .table {
                color: white;
            }
            
            .list-group-item {
                background: transparent;
                color: white;
                border: 1px solid rgba(255,255,255,0.1);
            }
        `;
        document.head.appendChild(style);

        console.log('%c🎓 Campus Bridge Student Dashboard', 'color: #667eea; font-size: 20px; font-weight: bold;');
        console.log('%cEnhanced with interactive animations ✨', 'color: #764ba2; font-size: 14px;');
    </script>
</body>
</html>
