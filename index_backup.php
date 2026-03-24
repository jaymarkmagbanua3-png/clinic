<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Campus Bridge - Complete School Management System. Manage classes, students, teachers, and parents with our comprehensive educational platform.">
    <meta name="keywords" content="school management, education system, campus bridge, student portal, teacher dashboard, parent portal, class management, attendance system, grade management">
    <meta name="author" content="Campus Bridge System">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Campus Bridge - School Management System">
    <meta property="og:description" content="Complete school management system for educational institutions">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']; ?>">
    <meta property="og:image" content="assets/images/campus-bridge-logo.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Campus Bridge - School Management System">
    <meta name="twitter:description" content="Complete school management system for educational institutions">
    <meta name="theme-color" content="#667eea">
    <link rel="canonical" href="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST']; ?>">
    <title>Campus Bridge - School Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .hero-content {
            max-width: 800px;
            animation: fadeInUp 1s ease-out;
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
        .feature-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            padding: 30px;
            margin: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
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
        .btn-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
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
            color: white;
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
        .mobile-menu {
            display: none;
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
            .btn-hero, .btn-outline-hero {
                padding: 12px 25px;
                font-size: 1rem;
                margin: 5px;
            }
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
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="hero-content">
            <div class="hero-title">
                <i class="fas fa-graduation-cap me-3"></i>Campus Bridge
            </div>
            <div class="hero-subtitle">
                Complete School Management System
            </div>
            <p class="lead mb-4">
                Empowering education with comprehensive management tools for students, teachers, parents, and administrators.
            </p>
            
            <div class="mb-4">
                <a href="select_role.php" class="btn-hero">
                    <i class="fas fa-sign-in-alt me-2"></i>Get Started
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
                            <div class="stat-number">10+</div>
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
                            <div class="stat-label">Access</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container" id="features">
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center text-white">
                    <div class="feature-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h4>Student Portal</h4>
                    <p>Access grades, attendance, assignments, and communicate with teachers.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center text-white">
                    <div class="feature-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h4>Teacher Dashboard</h4>
                    <p>Manage classes, mark attendance, input grades, and track student progress.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center text-white">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Parent Access</h4>
                    <p>Monitor child's progress, communicate with teachers, and stay informed.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center text-white">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>Admin Control</h4>
                    <p>Complete system management, user administration, and reporting tools.</p>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center text-white">
                    <div class="feature-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h4>Messaging System</h4>
                    <p>Real-time public chat and private messaging for seamless communication.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center text-white">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h4>Event Management</h4>
                    <p>Organize and track school events, holidays, and important dates.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center text-white">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Reports & Analytics</h4>
                    <p>Comprehensive reporting and analytics for data-driven decisions.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center text-white">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h4>Mobile First</h4>
                    <p>Fully responsive design works perfectly on all devices.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container text-center text-white py-5">
        <h2 class="mb-4">Ready to Transform Your School Management?</h2>
        <p class="lead mb-4">
            Join thousands of educational institutions using Campus Bridge for efficient school management.
        </p>
        <a href="select_role.php" class="btn-hero btn-lg">
            <i class="fas fa-rocket me-2"></i>Get Started Now
        </a>
    </div>

    <footer class="text-center text-white py-4">
        <p>&copy; 2024 Campus Bridge. All rights reserved.</p>
        <p>
            <small>
                Built with <i class="fas fa-heart text-danger"></i> for educational institutions worldwide.
            </small>
        </p>
    </footer>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add animation on scroll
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

        document.querySelectorAll('.feature-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>
