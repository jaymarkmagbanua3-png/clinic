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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            color: white;
        }

        /* Particle Background */
        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
            pointer-events: none;
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding: 20px;
            position: relative;
            z-index: 1;
        }

        .hero-content {
            max-width: 900px;
            position: relative;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 0 0 40px rgba(255,255,255,0.3);
            animation: titleGlow 3s ease-in-out infinite;
            background: linear-gradient(135deg, #fff 0%, #e0e0e0 50%, #fff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% auto;
        }

        @keyframes titleGlow {
            0%, 100% { 
                filter: drop-shadow(0 0 20px rgba(255,255,255,0.3));
                background-position: 0% center;
            }
            50% { 
                filter: drop-shadow(0 0 40px rgba(255,255,255,0.5));
                background-position: 100% center;
            }
        }

        .hero-subtitle {
            font-size: 1.8rem;
            margin-bottom: 30px;
            opacity: 0.95;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        .hero-description {
            font-size: 1.2rem;
            margin-bottom: 40px;
            opacity: 0.9;
            animation: fadeInUp 1s ease-out 0.6s both;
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

        /* Floating Icons */
        .floating-icons {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .floating-icon {
            position: absolute;
            font-size: 2rem;
            opacity: 0.15;
            animation: float 15s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            25% {
                transform: translateY(-30px) rotate(5deg);
            }
            50% {
                transform: translateY(0) rotate(0deg);
            }
            75% {
                transform: translateY(30px) rotate(-5deg);
            }
        }

        /* Buttons */
        .btn-hero {
            background: linear-gradient(135deg, #fff 0%, #f0f0f0 100%);
            color: #667eea;
            padding: 18px 40px;
            border: none;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 10px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease-out 0.9s both;
        }

        .btn-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.6s;
        }

        .btn-hero:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            color: #667eea;
        }

        .btn-hero:hover::before {
            left: 100%;
        }

        .btn-outline-hero {
            background: transparent;
            color: white;
            padding: 18px 40px;
            border: 2px solid white;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 10px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: fadeInUp 1s ease-out 1.2s both;
        }

        .btn-outline-hero:hover {
            background: white;
            color: #667eea;
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }

        /* Stats Section */
        .stats-section {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            margin: 30px 0;
            border: 1px solid rgba(255,255,255,0.2);
            animation: fadeInUp 1s ease-out 1.5s both;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            transition: all 0.3s ease;
            border-radius: 15px;
        }

        .stat-item:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #fff 0%, #e0e0e0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1rem;
            color: rgba(255,255,255,0.8);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Feature Cards */
        .feature-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 40px 30px;
            margin: 15px 0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            transform-style: preserve-3d;
            opacity: 0;
            transform: translateY(50px);
        }

        .feature-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .feature-card:hover {
            transform: perspective(1000px) rotateX(5deg) rotateY(-5deg) translateY(-10px) scale(1.02);
            box-shadow: 0 30px 60px rgba(0,0,0,0.3);
            background: rgba(255,255,255,0.15);
            border-color: rgba(255,255,255,0.3);
        }

        .feature-icon {
            font-size: 3.5rem;
            margin-bottom: 25px;
            color: #fff;
            display: inline-block;
            animation: iconPulse 2s ease-in-out infinite;
        }

        @keyframes iconPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .feature-card h4 {
            font-weight: 600;
            margin-bottom: 15px;
        }

        /* Scroll Reveal */
        .reveal {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Mouse scroll indicator */
        .mouse-scroll {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 50px;
            border: 2px solid white;
            border-radius: 20px;
            animation: fadeInUp 1s ease-out 2s both;
        }

        .mouse-scroll::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 6px;
            height: 6px;
            background: white;
            border-radius: 50%;
            animation: scrollDown 2s infinite;
        }

        @keyframes scrollDown {
            0% {
                top: 10px;
                opacity: 1;
            }
            100% {
                top: 30px;
                opacity: 0;
            }
        }

        /* Testimonial Section */
        .testimonial-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            padding: 30px;
            margin: 15px 0;
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .testimonial-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        /* CTA Section */
        .cta-section {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 60px 40px;
            margin: 40px auto;
            max-width: 800px;
            border: 1px solid rgba(255,255,255,0.2);
            text-align: center;
        }

        /* Footer */
        footer {
            text-align: center;
            color: white;
            padding: 40px 20px;
            position: relative;
            z-index: 1;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }

        .social-link {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .social-link:hover {
            background: white;
            color: #667eea;
            transform: translateY(-5px) scale(1.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            .hero-subtitle {
                font-size: 1.2rem;
            }
            .feature-card {
                margin: 10px 0;
                padding: 30px 20px;
            }
            .btn-hero, .btn-outline-hero {
                padding: 15px 30px;
                font-size: 1rem;
                margin: 5px;
            }
            .stat-number {
                font-size: 2.5rem;
            }
        }

        /* Loading Animation */
        .loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s, visibility 0.5s;
        }

        .loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-content {
            text-align: center;
        }

        .loader-icon {
            font-size: 4rem;
            animation: spin 2s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Toast Notifications */
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 10000;
        }

        .cb-toast {
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 10px;
            transform: translateX(150%);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            color: #333;
        }

        .cb-toast.show {
            transform: translateX(0);
        }

        .cb-toast-success { border-left: 4px solid #28a745; }
        .cb-toast-info { border-left: 4px solid #17a2b8; }

        /* Utility classes */
        .text-white-50 {
            color: rgba(255,255,255,0.6) !important;
        }

        .pulse-icon {
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
    </style>
</head>
<body>
    <!-- Loading Screen -->
    <div class="loader" id="loader">
        <div class="loader-content">
            <i class="fas fa-graduation-cap loader-icon text-white"></i>
            <p class="text-white mt-3">Loading Campus Bridge...</p>
        </div>
    </div>

    <!-- Floating Background Icons -->
    <div class="floating-icons" id="floatingIcons"></div>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">
                <i class="fas fa-graduation-cap me-3"></i>Campus Bridge
            </h1>
            <p class="hero-subtitle">Complete School Management System</p>
            <p class="hero-description">
                Empowering education with comprehensive management tools for students, teachers, parents, and administrators.
            </p>
            
            <div class="mb-4">
                <a href="select_role.php" class="btn-hero">
                    <i class="fas fa-rocket"></i>Get Started
                </a>
                <a href="#features" class="btn-outline-hero">
                    <i class="fas fa-info-circle"></i>Learn More
                </a>
            </div>

            <div class="stats-section">
                <div class="row">
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number" data-count="4">0</div>
                            <div class="stat-label">User Roles</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number" data-count="10">0</div>
                            <div class="stat-label">Features</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number" data-count="100" data-suffix="%">0%</div>
                            <div class="stat-label">Mobile Ready</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-item">
                            <div class="stat-number" data-count="24" data-suffix="/7">0/7</div>
                            <div class="stat-label">Access</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mouse-scroll"></div>
    </div>

    <!-- Features Section -->
    <div class="container" id="features">
        <div class="text-center mb-5 reveal">
            <h2 class="display-4 mb-3">Powerful Features</h2>
            <p class="lead">Everything you need to manage your educational institution</p>
        </div>

        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center text-white">
                    <div class="feature-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h4>Student Portal</h4>
                    <p>Access grades, attendance, assignments, and communicate with teachers seamlessly.</p>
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

        <div class="row">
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

    <!-- Testimonials Section -->
    <div class="container py-5">
        <div class="text-center mb-5 reveal">
            <h2 class="display-4 mb-3">What Users Say</h2>
            <p class="lead">Trusted by educational institutions worldwide</p>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="testimonial-card reveal">
                    <div class="testimonial-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <p>"Campus Bridge has transformed how we manage our school. The interface is intuitive and the features are comprehensive."</p>
                    <small class="text-white-50">- Principal Johnson, Lincoln High School</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card reveal">
                    <div class="testimonial-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <p>"As a teacher, I love how easy it is to track student progress and communicate with parents. Highly recommended!"</p>
                    <small class="text-white-50">- Ms. Smith, Mathematics Teacher</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card reveal">
                    <div class="testimonial-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <p>"The parent portal keeps me informed about my child's progress. It's like having the school in my pocket!"</p>
                    <small class="text-white-50">- Parent of Grade 10 Student</small>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="container">
        <div class="cta-section reveal">
            <h2 class="display-5 mb-3">Ready to Transform Your School?</h2>
            <p class="lead mb-4">Join thousands of educational institutions using Campus Bridge for efficient school management.</p>
            <a href="select_role.php" class="btn-hero btn-lg">
                <i class="fas fa-rocket me-2"></i>Get Started Now
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="social-links">
            <a href="#" class="social-link" onclick="showToast('Facebook page coming soon!', 'info'); return false;">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="social-link" onclick="showToast('Twitter page coming soon!', 'info'); return false;">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="social-link" onclick="showToast('LinkedIn page coming soon!', 'info'); return false;">
                <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="#" class="social-link" onclick="showToast('Instagram page coming soon!', 'info'); return false;">
                <i class="fab fa-instagram"></i>
            </a>
        </div>
        <p>&copy; 2024 Campus Bridge. All rights reserved.</p>
        <p>
            <small>
                Built with <i class="fas fa-heart text-danger pulse-icon"></i> for educational institutions worldwide.
            </small>
        </p>
    </footer>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <script>
        // Hide loader when page loads
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('loader').classList.add('hidden');
            }, 1000);
        });

        // Generate floating icons
        const floatingIconsContainer = document.getElementById('floatingIcons');
        const icons = ['fa-graduation-cap', 'fa-book', 'fa-pencil', 'fa-calculator', 'fa-flask', 'fa-globe', 'fa-atom', 'fa-star'];
        
        for (let i = 0; i < 15; i++) {
            const icon = document.createElement('i');
            icon.className = `fas ${icons[Math.floor(Math.random() * icons.length)]} floating-icon`;
            icon.style.left = `${Math.random() * 100}%`;
            icon.style.top = `${Math.random() * 100}%`;
            icon.style.animationDelay = `${Math.random() * 5}s`;
            icon.style.animationDuration = `${15 + Math.random() * 10}s`;
            floatingIconsContainer.appendChild(icon);
        }

        // Animated counters
        const counters = document.querySelectorAll('[data-count]');
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.dataset.count);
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

        counters.forEach(counter => counterObserver.observe(counter));

        // Scroll reveal animation
        const revealElements = document.querySelectorAll('.reveal, .feature-card');
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('active');
                        entry.target.classList.add('visible');
                    }, index * 100);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

        revealElements.forEach(el => revealObserver.observe(el));

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Toast notification function
        function showToast(message, type = 'info') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `cb-toast cb-toast-${type}`;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}" style="color: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#17a2b8'};"></i>
                <span>${message}</span>
            `;
            
            container.appendChild(toast);
            
            requestAnimationFrame(() => {
                toast.classList.add('show');
            });

            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 400);
            }, 3000);
        }

        // Parallax effect on mouse move for hero section
        const heroSection = document.querySelector('.hero-section');
        heroSection.addEventListener('mousemove', (e) => {
            const x = (e.clientX / window.innerWidth - 0.5) * 20;
            const y = (e.clientY / window.innerHeight - 0.5) * 20;
            
            document.querySelectorAll('.floating-icon').forEach((icon, index) => {
                const speed = (index + 1) * 0.5;
                icon.style.transform = `translate(${x * speed}px, ${y * speed}px)`;
            });
        });

        // Console greeting
        console.log('%c🎓 Welcome to Campus Bridge!', 'color: #667eea; font-size: 24px; font-weight: bold;');
        console.log('%cBuilt with modern web technologies for the best user experience.', 'color: #764ba2; font-size: 14px;');
    </script>
</body>
</html>
