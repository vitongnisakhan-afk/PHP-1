<?php 
// ១. ពិនិត្យសិទ្ធិចូលប្រើ (ក្នុង auth_check.php ត្រូវតែមាន session_start() រួចជាស្រេច)
require "auth_check.php"; 
require "database.php"; // តភ្ជាប់ទៅ Database

// ២. ផ្នែក Logout Handler
if (isset($_GET['logout'])) {
    // លុប Variable ក្នុង Session ទាំងអស់
    $_SESSION = array();
    
    // បំផ្លាញ Session ទាំងស្រុង
    session_destroy();
    
    // បញ្ជូនទៅកាន់ទំព័រ Login
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier Admin | Institutional Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0d2167;
            --sidebar-bg: #ffffff;
            --body-bg: #f4f7fe;
            --text-main: #334155;
            --text-muted: #64748b;
        }

        body {
            background-color: var(--body-bg);
            font-family: 'Segoe UI', Roboto, sans-serif;
            color: var(--text-main);
        }

        /* Sidebar Customization */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            border-right: 1px solid #eef0f7;
            padding: 30px 20px;
            z-index: 1000;
        }

        .sidebar .brand-name {
            color: var(--primary-blue);
            font-weight: 800;
            margin-bottom: 40px;
            display: block;
            text-decoration: none;
        }

        .nav-link {
            color: var(--text-muted);
            font-weight: 500;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 5px;
            transition: 0.3s;
        }

        .nav-link:hover, .nav-link.active {
            background: #f1f5f9;
            color: var(--primary-blue);
        }

        .nav-link i {
            margin-right: 12px;
            width: 20px;
        }

        .main-content {
    margin-left: 260px; /* This pushes the content to the right of the sidebar */
    padding: 30px 50px;
    min-height: 100vh;
    width: calc(100% - 260px); /* Ensures content takes up remaining width */
}

        /* Top Header */
        .header-search {
            background: #eef2ff;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            width: 400px;
        }

        /* Stats Cards */
        .stat-card {
            background: white;
            border: none;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-blue);
            margin-bottom: 0;
        }

        /* Recent Activity List */
        .activity-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            border: none;
        }

        .activity-item {
            border-left: 2px solid #eef2ff;
            padding-left: 20px;
            padding-bottom: 25px;
            position: relative;
        }

        .activity-item::before {
            content: '';
            position: absolute;
            left: -7px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary-blue);
        }

        .enroll-btn {
            background: var(--primary-blue);
            border: none;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
        }

        .profile-section img {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <div class="sidebar d-flex flex-column">
        <a href="#" class="brand-name h4">
            <i class="fas fa-university me-2"></i> Atelier Admin
            <div style="font-size: 10px; color: #94a3b8; font-weight: 600; letter-spacing: 1px;">INSTITUTIONAL PORTAL</div>
        </a>
        
        <nav class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="Dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
            <a class="nav-link" href="Student_Directory.php"><i class="fas fa-users"></i> Student Directory</a>
            <a class="nav-link" href="StudentProfile.php"><i class="fas fa-user-circle"></i> Student Profile</a>
            <a class="nav-link" href="CourseManagement.php"><i class="fas fa-book"></i> Course Management</a>
            <a class="nav-link" href="AttendanceTracker.php"><i class="fas fa-calendar-check"></i> Attendance Tracker</a>
        </nav>

        <div class="mt-auto">
           <a href="Add.php" class="btn enroll-btn btn-primary w-100 mb-3 text-white text-decoration-none">
    <i class="fas fa-plus me-2"></i> Enroll Student
</a>
            <a class="nav-link" href="#"><i class="fas fa-cog"></i> Settings</a>
            <a class="nav-link text-danger" href="?logout=true"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="position-relative">
                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" class="header-search ps-5" placeholder="Search students, faculty, or courses...">
            </div>
            <div class="profile-section d-flex align-items-center">
                <i class="far fa-bell fs-5 me-4 text-muted"></i>
                <div class="text-end me-3">
                    <div class="fw-bold small">Dr. Aris Thorne</div>
                    <div href="login.php" class="text-muted" style="font-size: 11px;">ADMINISTRATOR</div>
                </div>
                <img src="uploads/profile.jpg" alt="Profile">
            </div>
        </div>

        <h2 class="fw-bold mb-1">Institutional Overview</h2>
        <p class="text-muted mb-5">A curated summary of Academic Atelier's current standing and performance metrics.</p>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card">
                    <p class="text-muted small fw-bold text-uppercase mb-2">Total Students</p>
                    <h2 class="stat-value">1,240</h2>
                    <span class="text-success small fw-bold"><i class="fas fa-arrow-up me-1"></i> +12% from last term</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <p class="text-muted small fw-bold text-uppercase mb-2">Total Faculty</p>
                    <h2 class="stat-value">85</h2>
                    <span class="text-muted small">Active across 12 Depts</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <p class="text-muted small fw-bold text-uppercase mb-2">Average GPA</p>
                    <h2 class="stat-value">3.4</h2>
                    <span class="text-danger small fw-bold">Top 5% regionally</span>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <p class="text-muted small fw-bold text-uppercase mb-2">Today's Attendance</p>
                    <h2 class="stat-value">96%</h2>
                    <span class="text-primary small">Live reporting active</span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-8">
                <div class="activity-card mb-4" style="height: 400px; display: flex; align-items: center; justify-content: center; background: #fff;">
                    <div class="text-center">
                        <i class="fas fa-chart-bar fa-3x text-light mb-3"></i>
                        <p class="text-muted">Enrollment Trends Chart (Visualized here)</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="activity-card h-100">
                    <h5 class="fw-bold mb-4">Recent Activity <span class="float-end text-primary small fw-normal">View All</span></h5>
                    
                    <div class="activity-item">
                        <div class="small fw-bold text-muted mb-1">10:45 AM TODAY</div>
                        <div class="fw-bold small">New student enrolled</div>
                        <p class="text-muted small mb-0">Marcus Thorne admitted into Fine Arts & Modern History.</p>
                    </div>

                    <div class="activity-item">
                        <div class="small fw-bold text-muted mb-1">09:12 AM TODAY</div>
                        <div class="fw-bold small">Grade posted: Math 101</div>
                        <p class="text-muted small mb-0">Mid-term results finalized for Advanced Calculus.</p>
                    </div>

                    <div class="activity-item">
                        <div class="small fw-bold text-muted mb-1">YESTERDAY</div>
                        <div class="fw-bold small">Course Update</div>
                        <p class="text-muted small mb-0">Art History II syllabus revised with new references.</p>
                    </div>

                    <div class="alert alert-primary border-0 rounded-4 p-3" style="background: #eef2ff;">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle me-3"></i>
                            <div style="font-size: 11px;">Student backup completed successfully at 03:00 AM.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>