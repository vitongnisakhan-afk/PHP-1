<?php
require "database.php";

// ១. ចាប់យកព័ត៌មានថ្នាក់សិក្សា (ឧទាហរណ៍៖ Physics 101)
$course_name = "Physics 101";
$section = "Section B • Monday Lecture";
$instructor = "Dr. Aris Thorne";
$date_today = date('m/d/Y');

// ២. ទាញបញ្ជីសិស្សក្នុងថ្នាក់ (ឧទាហរណ៍ពី tbl_student)
$sql = "SELECT * FROM tbl_student LIMIT 4"; 
$result = $conn->query($sql);
// $query = "SELECT User_ID, Full_Name, Username, Role, Created_At FROM tbl_users ORDER BY Created_At DESC";
// $result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Tracking | Atelier Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-blue: #0d2167; --bg-light: #f4f7fe; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; color: #334155; }
        
        /* Layout */
        .sidebar { width: 260px; height: 100vh; background: #fff; position: fixed; border-right: 1px solid #eef0f7; padding: 30px 20px; }
        .main-content { margin-left: 260px; padding: 40px; }
        
        /* Attendance Specific Style */
        .attendance-card { background: #fff; border-radius: 20px; padding: 15px 25px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.02); margin-bottom: 15px; transition: 0.3s; }
        .attendance-card:hover { transform: scale(1.01); }
        
        .btn-status { border-radius: 8px; font-size: 10px; font-weight: 800; padding: 8px 20px; border: 1px solid #e2e8f0; background: #fff; color: #64748b; }
        .btn-status.present.active { background: var(--primary-blue); color: #fff; border-color: var(--primary-blue); }
        .btn-status.absent.active { background: #dc3545; color: #fff; border-color: #dc3545; }
        
        .stat-box { background: #fff; border-radius: 15px; padding: 15px 25px; min-width: 120px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .stat-number { font-size: 1.5rem; font-weight: 800; color: var(--primary-blue); }
        
        .medical-leave { color: #dc3545; font-size: 10px; font-weight: 800; text-transform: uppercase; }
        .insight-card { background: #fff; border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; position: relative; }
        .insight-card::after { content: '✦'; position: absolute; top: 15px; right: 20px; color: var(--primary-blue); }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="mb-5 px-2">
        <h4 class="fw-bold text-primary"><i class="fas fa-university me-2"></i> Atelier Admin</h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link text-muted mb-2" href="Dashboard.php"><i class="fas fa-th-large me-3"></i> Dashboard</a>
        <a class="nav-link text-muted mb-2" href="Student_Directory.php"><i class="fas fa-users me-3"></i> Student Directory</a>
        <a class="nav-link active fw-bold text-primary mb-2" href="AttendanceTracker.php"><i class="fas fa-calendar-check me-3"></i> Attendance Tracker</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="small fw-bold text-muted">
            Course Session: <span class="text-dark"><?= $course_name ?></span> 
            <span class="badge bg-info-subtle text-info ms-2 px-3 py-2 rounded-pill" style="font-size: 9px;">ACTIVE</span>
        </div>
        <div class="d-flex gap-3 align-items-center">
            <i class="far fa-bell text-muted"></i>
            <i class="far fa-question-circle text-muted"></i>
             <div class="fw-bold small"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></div>
            <img src="https://ui-avatars.com/api/?name=Aris+Thorne" class="rounded-circle" width="35">
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h1 class="fw-bold mb-1">Attendance Tracking</h1>
            <p class="text-muted small mb-0"><?= $section ?> • <?= $instructor ?></p>
        </div>
        <div class="d-flex gap-3">
            <div class="stat-box">
                <div class="text-muted small fw-bold mb-1">DATE</div>
                <div class="fw-bold small"><i class="far fa-calendar me-2"></i> <?= $date_today ?></div>
            </div>
            <div class="stat-box">
                <div class="text-muted small fw-bold mb-1">PRESENT</div>
                <div class="stat-number">24<span class="fs-6 text-muted fw-normal">/28</span></div>
            </div>
            <div class="stat-box">
                <div class="text-muted small fw-bold mb-1 text-danger">ABSENT</div>
                <div class="stat-number text-danger">04</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="d-flex justify-content-between text-muted small fw-bold mb-3 px-4">
                <span>STUDENT INFORMATION</span>
                <span style="margin-right: 180px;">STATUS</span>
                <span>NOTES</span>
            </div>

            <?php while($row = $result->fetch_assoc()): ?>
            <div class="attendance-card d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center" style="width: 250px;">
                    <img src="https://ui-avatars.com/api/?name=<?= $row['Student_Name'] ?>" class="rounded-3 me-3" width="45">
                    <div>
                        <div class="fw-bold small"><?= $row['Student_Name'] ?></div>
                        <div class="text-muted" style="font-size: 10px;">ID: #BBU-<?= $row['Student_ID'] ?></div>
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <button class="btn btn-status present active text-uppercase">Present</button>
                    <button class="btn btn-status text-uppercase">Absent</button>
                </div>

                <div class="text-end" style="width: 100px;">
                    <i class="far fa-comment-alt text-muted"></i>
                </div>
            </div>
            <?php endwhile; ?>

            <div class="mt-4 d-flex align-items-center gap-3">
                <i class="fas fa-info-circle text-muted"></i>
                <span class="text-muted small">Attendance will be automatically synced with the Student Portal once submitted.</span>
                <button class="btn btn-link text-dark fw-bold ms-auto text-decoration-none">SAVE DRAFT</button>
                <button class="btn btn-primary px-4 fw-bold" style="background: var(--primary-blue); border-radius: 10px;">SUBMIT ATTENDANCE</button>
            </div>
        </div>

        <div class="col-md-4">
            <div class="insight-card">
                <div class="stat-label small fw-bold text-muted mb-3">Class Insights</div>
                <div class="p-4 border rounded-4 mb-4">
                    <div class="text-muted small fw-bold mb-1">AVERAGE ATTENDANCE RATE</div>
                    <div class="d-flex align-items-end gap-2">
                        <h2 class="fw-bold mb-0" style="color: var(--primary-blue);">94.2%</h2>
                        <span class="text-success small fw-bold mb-1"><i class="fas fa-chart-line"></i> +1.2%</span>
                    </div>
                </div>
                <p class="text-muted small fst-italic">"Attendance has peaked on Mondays this semester. Student engagement remains consistently high during laboratory prep sessions."</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>