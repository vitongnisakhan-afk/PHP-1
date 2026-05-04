<?php
require "database.php";
require_once "auth_check.php"; 

// Logout handler
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// 1. Get Total Students
$totalStudents = 0;
$studentCountQuery = $conn->query("SELECT COUNT(*) as total FROM tbl_student");
if ($studentCountQuery) {
    $totalStudents = $studentCountQuery->fetch_assoc()['total'];
}

// 2. Get Total Revenue
// We use a fallback logic here to check common column names (Amount or Total)
$totalRevenue = 0;
$checkRevenue = $conn->query("SELECT SUM(Amount) as revenue FROM tbl_payment");
if (!$checkRevenue) {
    $checkRevenue = $conn->query("SELECT SUM(Total) as revenue FROM tbl_payment");
}

if ($checkRevenue) {
    $totalRevenue = $checkRevenue->fetch_assoc()['revenue'] ?? 0;
}

// 3. Get Active Students
$activeStudents = 0;
$activeQuery = $conn->query("SELECT COUNT(*) as total FROM tbl_student WHERE Status='Active'");
if ($activeQuery) {
    $activeStudents = $activeQuery->fetch_assoc()['total'];
}

// 4. Get Recent Students 
// I have simplified this query to avoid the 'Level' column error. 
// It will now safely pull student names first.
$recentQuery = "
    SELECT s.Student_Name, s.Status 
    FROM tbl_student s
    ORDER BY s.Student_ID DESC LIMIT 5
";
$recentResult = $conn->query($recentQuery);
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
            margin-left: 260px;
            padding: 30px 50px;
        }

        .header-search {
            background: #eef2ff;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            width: 400px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            transition: 0.3s;
        }

        .stat-card:hover { transform: translateY(-5px); }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary-blue);
            margin-bottom: 0;
        }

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
            color: white;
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
            <a class="btn enroll-btn w-100 mb-3" href="Add.php"><i class="fas fa-plus me-2"></i> Enroll Student </a>
            <a class="nav-link" href="#"><i class="fas fa-cog"></i> Settings</a>
            <a class="nav-link text-danger" href="?logout=true"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="position-relative">
                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" class="header-search ps-5" placeholder="Search students...">
            </div>

            <div class="profile-section d-flex align-items-center">
                <i class="far fa-bell fs-5 me-4 text-muted"></i>
                <div class="text-end me-3">
                    <div class="fw-bold small"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></div>
                    <div class="text-muted" style="font-size: 11px;">ADMINISTRATOR</div>
                </div>
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name'] ?? 'A'); ?>&background=0D2167&color=fff" alt="Profile">
            </div>
        </div>

        <h1 class="fw-bold mb-1">Dashboard</h1>
        <p class="text-muted mb-5">Institutional overview and performance metrics.</p>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card">
                    <p class="text-muted small fw-bold text-uppercase mb-2">Total Students</p>
                    <h2 class="stat-value"><?php echo $totalStudents; ?></h2>
                    <span class="text-success small fw-bold"><i class="fas fa-user-check me-1"></i> <?php echo $activeStudents; ?> Active</span>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <p class="text-muted small fw-bold text-uppercase mb-2">Revenue</p>
                    <h2 class="stat-value">$<?php echo number_format($totalRevenue, 2); ?></h2>
                    <span class="text-muted small">Total Collections</span>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <p class="text-muted small fw-bold text-uppercase mb-2">Average GPA</p>
                    <h2 class="stat-value">3.8</h2>
                    <span class="text-primary small fw-bold">Distinction Level</span>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <p class="text-muted small fw-bold text-uppercase mb-2">Attendance</p>
                    <h2 class="stat-value">94%</h2>
                    <span class="text-info small">Across All Depts</span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-8">
                <div class="activity-card mb-4" style="min-height: 400px; display: flex; flex-direction: column;">
                    <h5 class="fw-bold mb-4">Recent Students</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Level</th>
                                <th>Start Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $recentResult->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['Student_Name']; ?></td>
                                <td><?php echo $row['Level'] ?? 'N/A'; ?></td>
                                <td><?php echo $row['Start_Date'] ?? 'N/A'; ?></td>
                                <td><span class="badge bg-light text-dark"><?php echo $row['Status']; ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-4">
                <div class="activity-card h-100">
                    <h5 class="fw-bold mb-4">Quick Actions</h5>
                    <div class="activity-item">
                        <div class="small fw-bold text-muted">HAPPENING NOW</div>
                        <div class="fw-bold small">System Update</div>
                        <p class="text-muted small">The database is currently synced with the cloud.</p>
                    </div>
                    <div class="alert alert-primary border-0 rounded-4 mt-3 p-3">
                        <div class="small"><i class="fas fa-info-circle me-2"></i> Monthly reports are ready.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>