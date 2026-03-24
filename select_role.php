<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Bridge - Select Your Role</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
            animation: float 20s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-50px) scale(1.1); }
        }

        /* Main Card */
        .main-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border: none;
            border-radius: 25px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.3);
            transform-style: preserve-3d;
            animation: cardEntry 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        .main-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.7s;
        }

        .main-card:hover::before {
            left: 100%;
        }

        @keyframes cardEntry {
            from {
                opacity: 0;
                transform: perspective(1000px) rotateX(15deg) translateY(50px);
            }
            to {
                opacity: 1;
                transform: perspective(1000px) rotateX(0) translateY(0);
            }
        }

        /* Logo Section */
        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2.5rem;
            color: white;
            animation: logoPulse 2s ease-in-out infinite;
            box-shadow: 0 10px 30px rgba(102,126,234,0.4);
        }

        @keyframes logoPulse {
            0%, 100% { transform: scale(1); box-shadow: 0 10px 30px rgba(102,126,234,0.4); }
            50% { transform: scale(1.05); box-shadow: 0 15px 40px rgba(102,126,234,0.6); }
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Role Cards */
        .role-container {
            perspective: 1000px;
        }

        .role-card {
            background: white;
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            text-decoration: none;
            display: block;
            margin-bottom: 20px;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .role-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 5px;
            transform: scaleX(0);
            transition: transform 0.3s;
        }

        .role-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .role-card:hover::after {
            transform: scaleX(1);
        }

        .role-card.student {
            color: #667eea;
            box-shadow: 0 5px 20px rgba(102,126,234,0.2);
        }
        .role-card.student:hover {
            border-color: #667eea;
        }
        .role-card.student::after {
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .role-card.teacher {
            color: #28a745;
            box-shadow: 0 5px 20px rgba(40,167,69,0.2);
        }
        .role-card.teacher:hover {
            border-color: #28a745;
        }
        .role-card.teacher::after {
            background: linear-gradient(90deg, #28a745, #20c997);
        }

        .role-card.parent {
            color: #fd7e14;
            box-shadow: 0 5px 20px rgba(253,126,20,0.2);
        }
        .role-card.parent:hover {
            border-color: #fd7e14;
        }
        .role-card.parent::after {
            background: linear-gradient(90deg, #fd7e14, #ffc107);
        }

        .role-card.admin {
            color: #dc3545;
            box-shadow: 0 5px 20px rgba(220,53,69,0.2);
        }
        .role-card.admin:hover {
            border-color: #dc3545;
        }
        .role-card.admin::after {
            background: linear-gradient(90deg, #dc3545, #e74c3c);
        }

        .role-icon-wrapper {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            transition: all 0.3s;
        }

        .role-card:hover .role-icon-wrapper {
            transform: scale(1.1) rotate(5deg);
        }

        .role-card.student .role-icon-wrapper {
            background: linear-gradient(135deg, rgba(102,126,234,0.1), rgba(118,75,162,0.1));
        }
        .role-card.teacher .role-icon-wrapper {
            background: linear-gradient(135deg, rgba(40,167,69,0.1), rgba(32,201,151,0.1));
        }
        .role-card.parent .role-icon-wrapper {
            background: linear-gradient(135deg, rgba(253,126,20,0.1), rgba(255,193,7,0.1));
        }
        .role-card.admin .role-icon-wrapper {
            background: linear-gradient(135deg, rgba(220,53,69,0.1), rgba(231,76,60,0.1));
        }

        .role-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .role-desc {
            font-size: 0.85rem;
            color: #6c757d;
        }

        /* Register Links */
        .register-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid rgba(0,0,0,0.1);
        }

        .register-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            position: relative;
            transition: all 0.3s;
        }

        .register-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            transition: width 0.3s;
        }

        .register-link:hover {
            color: #764ba2;
        }

        .register-link:hover::after {
            width: 100%;
        }

        /* Back Button */
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
            z-index: 10;
        }

        .back-btn:hover {
            transform: translateX(-5px);
            color: #764ba2;
        }

        /* Loading Animation */
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(102,126,234,0.3);
            transform: scale(0);
            animation: ripple 0.6s ease-out;
            pointer-events: none;
        }

        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-card {
                margin: 20px;
            }
            
            .role-card {
                padding: 25px 15px;
            }
            
            .logo-icon {
                width: 60px;
                height: 60px;
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Background Animation -->
    <div class="bg-animation" id="bgAnimation"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card main-card">
                    <a href="index.php" class="back-btn">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    
                    <div class="card-body p-5">
                        <!-- Logo Section -->
                        <div class="logo-section">
                            <div class="logo-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h2 class="logo-text">Campus Bridge</h2>
                            <p class="text-muted">School Management System</p>
                        </div>

                        <h5 class="text-center mb-4 text-muted">Select Your Role</h5>

                        <!-- Role Cards -->
                        <div class="role-container">
                            <div class="row">
                                <div class="col-md-6">
                                    <a href="student/login.php" class="role-card student" onclick="handleRoleClick(event, this)">
                                        <div class="role-icon-wrapper">
                                            <i class="fas fa-user-graduate"></i>
                                        </div>
                                        <div class="role-title">Student</div>
                                        <div class="role-desc">Access grades, assignments, and more</div>
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="teacher/login.php" class="role-card teacher" onclick="handleRoleClick(event, this)">
                                        <div class="role-icon-wrapper">
                                            <i class="fas fa-chalkboard-teacher"></i>
                                        </div>
                                        <div class="role-title">Teacher</div>
                                        <div class="role-desc">Manage classes and track progress</div>
                                    </a>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <a href="parent/login.php" class="role-card parent" onclick="handleRoleClick(event, this)">
                                        <div class="role-icon-wrapper">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <div class="role-title">Parent</div>
                                        <div class="role-desc">Monitor your child's progress</div>
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="admin/login.php" class="role-card admin" onclick="handleRoleClick(event, this)">
                                        <div class="role-icon-wrapper">
                                            <i class="fas fa-cog"></i>
                                        </div>
                                        <div class="role-title">Administrator</div>
                                        <div class="role-desc">System management and control</div>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Register Section -->
                        <div class="register-section text-center">
                            <p class="text-muted mb-3">New to Campus Bridge?</p>
                            <p class="mb-0">
                                <a href="student/register.php" class="register-link">Student</a> <span class="text-muted">|</span>
                                <a href="teacher/register.php" class="register-link">Teacher</a> <span class="text-muted">|</span>
                                <a href="parent/register.php" class="register-link">Parent</a> <span class="text-muted">|</span>
                                <a href="admin/register.php" class="register-link">Admin</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Create animated background circles
        const bgAnimation = document.getElementById('bgAnimation');
        for (let i = 0; i < 5; i++) {
            const circle = document.createElement('div');
            circle.className = 'bg-circle';
            const size = Math.random() * 300 + 100;
            circle.style.width = size + 'px';
            circle.style.height = size + 'px';
            circle.style.left = Math.random() * 100 + '%';
            circle.style.top = Math.random() * 100 + '%';
            circle.style.animationDelay = Math.random() * 5 + 's';
            circle.style.animationDuration = (15 + Math.random() * 10) + 's';
            bgAnimation.appendChild(circle);
        }

        // Ripple effect on click
        function handleRoleClick(e, element) {
            const rect = element.getBoundingClientRect();
            const ripple = document.createElement('span');
            ripple.className = 'ripple';
            
            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            
            element.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        }

        // 3D Tilt effect for main card
        const mainCard = document.querySelector('.main-card');
        document.addEventListener('mousemove', (e) => {
            const x = (e.clientX / window.innerWidth - 0.5) * 10;
            const y = (e.clientY / window.innerHeight - 0.5) * 10;
            mainCard.style.transform = `perspective(1000px) rotateY(${x}deg) rotateX(${-y}deg)`;
        });

        // Console greeting
        console.log('%c🎓 Campus Bridge - Select Role', 'color: #667eea; font-size: 20px; font-weight: bold;');
        console.log('%cChoose your role to continue', 'color: #764ba2; font-size: 14px;');
    </script>
</body>
</html>
