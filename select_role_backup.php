<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Bridge - Select Role</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .role-btn {
            border-radius: 10px;
            padding: 20px;
            font-size: 18px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-bottom: 15px;
        }
        .role-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
        .role-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body p-5">
                    <h2 class="text-center text-primary mb-2">🎓 Campus Bridge</h2>
                    <h6 class="text-center text-muted mb-5">School Management System</h6>
                    
                    <h5 class="text-center mb-4">Select Your Role</h5>

                    <div class="row">
                        <div class="col-md-6">
                            <a href="student/login.php" class="btn btn-primary role-btn w-100 text-white">
                                <div class="role-icon">👨‍🎓</div>
                                Student
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="teacher/login.php" class="btn btn-success role-btn w-100 text-white">
                                <div class="role-icon">👨‍🏫</div>
                                Teacher
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <a href="parent/login.php" class="btn btn-warning role-btn w-100 text-white">
                                <div class="role-icon">👨‍👩‍👧</div>
                                Parent
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="admin/login.php" class="btn btn-danger role-btn w-100 text-white">
                                <div class="role-icon">⚙️</div>
                                Admin
                            </a>
                        </div>
                    </div>

                    <hr class="my-4">

                    <p class="text-center text-muted">Don't have an account? <br>
                        <a href="student/register.php">Register as Student</a> | 
                        <a href="teacher/register.php">Register as Teacher</a> <br>
                        <a href="parent/register.php">Register as Parent</a> | 
                        <a href="admin/register.php">Register as Admin</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>