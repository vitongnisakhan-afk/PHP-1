<?php
require "database.php";

// ១. ចាប់យក ID របស់សិស្សពី URL និងការពារសុវត្ថិភាព (SQL Injection)
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ២. ទាញទិន្នន័យពី DB (ប្រើ JOIN ដើម្បីទាញឈ្មោះ Level បើមាន)
$sql = "SELECT s.*, l.level_name 
        FROM tbl_student s 
        LEFT JOIN tbl_student_level l ON s.Level_ID = l.Level_ID 
        WHERE s.Student_ID = $id";
$result = $conn->query($sql);
$student = $result->fetch_assoc();

// ៣. ប្រសិនបើរកមិនឃើញសិស្សក្នុង DB ឬ ID=0 ឱ្យវាប្រើតម្លៃគំរូ ( Jane Cooper )
if (!$student) {
    $student = [
        'Student_Name' => 'Jane Cooper',
        'Student_ID'   => '0000',
        'Sex'          => 'Female',
        'Phone'        => '+1 (555) 234-5678',
        'Status'       => 'Active',
        'level_name'   => 'Junior Year'
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile | Atelier Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-blue: #0d2167; --bg-light: #f4f7fe; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; color: #334155; }
        
        /* Sidebar & Layout */
        .sidebar { width: 260px; height: 100vh; background: #fff; position: fixed; border-right: 1px solid #eef0f7; padding: 30px 20px; z-index: 100; }
        .main-content { margin-left: 260px; padding: 40px; }
        .nav-link { color: #64748b; padding: 12px 15px; border-radius: 12px; margin-bottom: 5px; font-weight: 500; text-decoration: none; display: block; }
        .nav-link.active { background: #f1f5f9; color: var(--primary-blue); }
        .nav-link:hover { background: #f8fafc; color: var(--primary-blue); }

        /* Profile Header Card */
        .profile-header { background: #fff; border-radius: 24px; padding: 30px; position: relative; margin-bottom: 30px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .profile-img-container { position: relative; width: 120px; height: 120px; }
        .profile-img { width: 120px; height: 120px; border-radius: 20px; object-fit: cover; border: 4px solid #fff; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .status-indicator { position: absolute; bottom: 5px; right: 5px; width: 18px; height: 18px; background: #22c55e; border: 3px solid #fff; border-radius: 50%; }

        /* Stats Card */
        .stat-card { background: #fff; border-radius: 24px; padding: 25px; border: none; height: 100%; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .stat-label { font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; }
        .stat-value { font-size: 2.2rem; font-weight: 800; color: var(--primary-blue); }

        /* Progress Circle */
        .attendance-circle { width: 100px; height: 100px; border-radius: 50%; background: conic-gradient(var(--primary-blue) 98%, #f1f5f9 0); display: flex; align-items: center; justify-content: center; position: relative; }
        .attendance-circle::before { content: "98%"; position: absolute; width: 80px; height: 80px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.2rem; }

        .btn-edit { background: var(--primary-blue); color: #fff; border-radius: 12px; padding: 10px 25px; font-weight: 600; border: none; transition: 0.3s; }
        .btn-edit:hover { background: #162e7a; opacity: 0.9; }
        .btn-message { background: #fff; border: 1px solid #e2e8f0; color: var(--primary-blue); border-radius: 12px; padding: 10px 25px; font-weight: 600; transition: 0.3s; }
        .btn-message:hover { background: #f8fafc; }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column">
    <div class="mb-5 px-2">
        <h4 class="fw-bold text-primary"><i class="fas fa-university me-2"></i> Atelier Admin</h4>
    </div>
    <nav class="nav flex-column flex-grow-1">
        <a class="nav-link" href="Dashboard.php"><i class="fas fa-th-large me-3"></i> Dashboard</a>
        <a class="nav-link" href="Student_Directory.php"><i class="fas fa-users me-3"></i> Student Directory</a>
        <a class="nav-link active" href="StudentProfile.php?id=<?= $id ?>"><i class="fas fa-user-circle me-3"></i> Student Profile</a>
        <a class="nav-link" href="Course_Management.php"><i class="fas fa-book me-3"></i> Course Management</a>
    </nav>
</div>

<div class="main-content">
    
    <div class="profile-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <div class="profile-img-container me-4">
                <?php 
                    $photo_url = (!empty($student['Photo'])) ? 'uploads/'.$student['Photo'] : 'https://ui-avatars.com/api/?name='.urlencode($student['Student_Name']).'&background=0d2167&color=fff&size=128';
                ?>
                <img src="<?= $photo_url ?>" class="profile-img" alt="Student Photo">
                <div class="status-indicator" style="background: <?= (strtolower($student['Status']) == 'active') ? '#22c55e' : '#ef4444' ?>;"></div>
            </div>
            <div>
                <h1 class="fw-bold mb-1"><?= htmlspecialchars($student['Student_Name']) ?></h1>
                <div class="d-flex gap-3 text-muted small fw-medium">
                    <span>ID: #BBU-<?= str_pad($student['Student_ID'], 4, '0', STR_PAD_LEFT) ?></span>
                    <span><i class="fas fa-map-marker-alt me-1"></i> Phnom Penh, Cambodia</span>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-message"><i class="far fa-envelope me-2"></i> Message</button>
            <a href="Edit.php?id=<?= $student['Student_ID'] ?>" class="btn btn-edit text-decoration-none"><i class="far fa-edit me-2"></i> Edit Profile</a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Current GPA</div>
                <div class="stat-value">3.92 <span class="text-muted fs-6">/ 4.0</span></div>
                <div class="text-success small mt-2 fw-bold"><i class="fas fa-chart-line me-1"></i> +0.05 from last term</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total Credits</div>
                <div class="stat-value">104 <span class="text-muted fs-6">/ 120</span></div>
                <div class="progress mt-3" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-primary" style="width: 85%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card">
                <div class="stat-label">Grade Level</div>
                <div class="stat-value"><?= htmlspecialchars($student['level_name'] ?? 'N/A') ?></div>
                <div class="text-muted small mt-2">Expected Grad: 2025</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Attendance Summary</div>
                    <div class="d-flex gap-4 mt-2">
                        <div class="text-center">
                            <div class="fw-bold h4 mb-0">176</div>
                            <div class="text-muted" style="font-size: 10px;">DAYS PRESENT</div>
                        </div>
                        <div class="text-center border-start ps-4">
                            <div class="fw-bold h4 mb-0 text-danger">2</div>
                            <div class="text-muted" style="font-size: 10px;">ABSENCES</div>
                        </div>
                    </div>
                </div>
                <div class="attendance-circle"></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between mb-4">
                    <h5 class="fw-bold mb-0">Personal Information</h5>
                    <i class="fas fa-ellipsis-v text-muted"></i>
                </div>
                <div class="mb-4">
                    <label class="stat-label d-block">Gender</label>
                    <div class="fw-bold small"><?= htmlspecialchars($student['Sex']) ?></div>
                </div>
                <div class="mb-4">
                    <label class="stat-label d-block">Phone Number</label>
                    <div class="fw-bold small"><?= htmlspecialchars($student['Phone']) ?></div>
                </div>
                <div class="mb-4">
                    <label class="stat-label d-block">Email Address</label>
                    <div class="fw-bold small"><?= strtolower(str_replace(' ', '.', $student['Student_Name'])) ?>@atelier.edu</div>
                </div>
                <div class="p-3 bg-light rounded-4">
                    <label class="stat-label d-block mb-2">Guardian Contact</label>
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px; font-size: 10px;">MC</div>
                        <div>
                            <div class="fw-bold" style="font-size: 12px;">Martha Cooper</div>
                            <div class="text-muted" style="font-size: 10px;">Mother • Emergency Primary</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="stat-card">
                <div class="d-flex justify-content-between mb-4">
                    <h5 class="fw-bold mb-0">Recent Grades</h5>
                    <a href="#" class="text-primary text-decoration-none small fw-bold">View Full Transcript <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="table-responsive">
                    <table class="table table-borderless align-middle">
                        <tbody>
                            <?php 
                            $grades = [
                                ['icon' => 'Σ', 'subject' => 'Mathematics', 'desc' => 'Advanced Calculus • Section B', 'score' => '96 / 100', 'grade' => 'A'],
                                ['icon' => '🔬', 'subject' => 'Science', 'desc' => 'Molecular Biology • Honors', 'score' => '88 / 100', 'grade' => 'B+'],
                                ['icon' => '🗺️', 'subject' => 'History', 'desc' => 'Modern World Civilizations', 'score' => '91 / 100', 'grade' => 'A-']
                            ];
                            foreach($grades as $g): ?>
                            <tr>
                                <td style="width: 50px;">
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px; color: var(--primary-blue);"><?= $g['icon'] ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold small"><?= $g['subject'] ?></div>
                                    <div class="text-muted" style="font-size: 10px;"><?= $g['desc'] ?></div>
                                </td>
                                <td class="text-center">
                                    <div class="text-muted" style="font-size: 9px; font-weight: 800;">SCORE</div>
                                    <div class="fw-bold small"><?= $g['score'] ?></div>
                                </td>
                                <td class="text-end">
                                    <div class="bg-light rounded-3 d-flex align-items-center justify-content-center fw-bold ms-auto" style="width: 50px; height: 50px; color: var(--primary-blue); font-size: 1.2rem;"><?= $g['grade'] ?></div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>