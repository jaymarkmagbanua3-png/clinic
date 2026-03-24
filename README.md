# Campus Bridge - School Management System

A PHP-based educational management system for managing students, teachers, parents, and admin operations.

## 🚀 Setup Instructions

### Step 1: Prerequisites
- XAMPP (or any local server with PHP & MySQL)
- Web browser

### Step 2: Database Setup
1. Make sure XAMPP is running (Apache & MySQL)
2. Visit: `http://localhost/campus-bridge/setup.php`
3. This will automatically create:
   - Database: `campus_bridge`
   - Required tables: users, students, attendance, grades
   - Test accounts with credentials below

### Step 3: Login Credentials
Use any of these test accounts to login (Password: `123456`):
- **Admin:** username: `admin`
- **Teacher:** username: `teacher1`
- **Student:** username: `student1`
- **Parent:** username: `parent1`

### Step 4: Access the Application
Visit: `http://localhost/campus-bridge/`

---

## 🔧 What Was Fixed

### Security Fixes
✅ Fixed SQL Injection vulnerabilities in parent dashboard  
✅ Added prepared statements for database queries  
✅ Added htmlspecialchars() for XSS prevention  

### Path & Routing Fixes
✅ Fixed incorrect file paths in login, logout, and index files  
✅ Corrected CSS folder reference (ccs → ccs)  
✅ Fixed session management initialization order  

### HTML & Structure Fixes
✅ Completed incomplete HTML structure in header/footer  
✅ Added proper table headers in attendance and grades tables  
✅ Fixed unclosed div tags in navigation sidebar  

### Feature Enhancements
✅ Database setup script included  
✅ Improved admin dashboard with live statistics  
✅ Enhanced student dashboard with grades and attendance display  
✅ Added recent activity views to teacher pages  
✅ Created auto-dismissing alerts in JavaScript  

---

## 📁 Directory Structure

```
campus-bridge/
├── index.php              # Main landing page with links
├── setup.php              # Database setup (run once)
├── config/
│   └── database.php       # Database connection
├── includes/
│   ├── header.php         # Common header with navigation
│   └── footer.php         # Common footer
├── student/
│   ├── login.php          # Student login
│   ├── dashboard.php      # Student dashboard
│   ├── index.php          # Redirect to login
│   └── logout.php         # Logout handler
├── teacher/
│   ├── dashboard.php      # Teacher dashboard
│   ├── mark_attendance.php # Attendance management
│   └── input_grades.php   # Grade input form
├── admin/
│   └── dashboard.php      # Admin dashboard
├── parent/
│   └── dashboard.php      # Parent dashboard
├── assets/
│   └── ccs/
│       └── style.css      # Custom styles
└── js/
    └── script.js          # JavaScript utilities
```

---

## 🎯 User Roles

### Admin
- View system statistics
- Manage users and settings

### Teacher
- Mark student attendance
- Input grades
- View submitted records

### Student
- View personal dashboard
- Check grades
- View attendance records

### Parent
- Monitor child's progress
- View attendance
- View grades

---

## 📝 Database Schema

### Users Table
- id, username, password, email, role, full_name, created_at

### Students Table
- id, user_id, student_number, grade_level, section, parent_id

### Attendance Table
- id, student_id, teacher_id, attendance_date, status, remarks

### Grades Table
- id, student_id, teacher_id, subject, quarter, score

---

## 🔐 Security Notes
- All passwords are hashed using bcrypt
- SQL queries use prepared statements
- User input is sanitized with htmlspecialchars()
- Session-based authentication

---

## 📞 Support
For issues or questions, ensure:
1. XAMPP is running with both Apache and MySQL
2. Database was properly initialized via setup.php
3. File permissions are correct (777 for directories)
4. Browser cache is cleared if changes don't appear

---

**Version:** 1.0  
**Last Updated:** 2025
