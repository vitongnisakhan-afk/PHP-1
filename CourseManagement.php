<?php
require "database.php";

// ១. ទាញទិន្នន័យស្ថិតិ (Stats) ពី Database
$total_courses_query = $conn->query("SELECT COUNT(*) as count FROM tbl_course");
$total_courses = $total_courses_query->fetch_assoc()['count'];

$active_courses_query = $conn->query("SELECT COUNT(*) as count FROM tbl_course WHERE Status = 'Active'");
$active_courses = $active_courses_query->fetch_assoc()['count'];

$archived_courses_query = $conn->query("SELECT COUNT(*) as count FROM tbl_course WHERE Status = 'Archived'");
$archived_courses = $archived_courses_query->fetch_assoc()['count'];

// ២. ទាញបញ្ជី Course ទាំងអស់ (យកអាដែលទើបបញ្ចូលមកបង្ហាញមុន)
$sql = "SELECT * FROM tbl_course ORDER BY Course_ID DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Management | Atelier Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-blue: #0d2167; --bg-light: #f4f7fe; }
        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; color: #334155; }
        
        /* Layout & Sidebar */
        .sidebar { width: 260px; height: 100vh; background: #fff; position: fixed; border-right: 1px solid #eef0f7; padding: 30px 20px; }
        .main-content { margin-left: 260px; padding: 40px; }
        .nav-link { color: #64748b; padding: 12px 15px; border-radius: 12px; margin-bottom: 5px; font-weight: 500; text-decoration: none; display: block; }
        .nav-link.active { background: #f1f5f9; color: var(--primary-blue); }

        /* Stats Cards */
        .stat-card { background: #fff; border-radius: 20px; padding: 25px; border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.02); height: 100%; }
        .stat-label { font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 1.8rem; font-weight: 800; color: var(--primary-blue); }

        /* Table Components */
        .course-card { background: #fff; border-radius: 24px; padding: 30px; border: none; box-shadow: 0 4px 25px rgba(0,0,0,0.03); }
        .course-img { width: 45px; height: 45px; border-radius: 10px; object-fit: cover; }
        .progress-slim { height: 6px; border-radius: 10px; background-color: #f1f5f9; }
        
        .badge-active { background: #d1fae5; color: #065f46; border-radius: 20px; padding: 4px 12px; font-size: 10px; font-weight: 700; }
        .badge-archived { background: #f1f5f9; color: #64748b; border-radius: 20px; padding: 4px 12px; font-size: 10px; font-weight: 700; }
        
        .btn-add { background: var(--primary-blue); color: #fff; border-radius: 12px; padding: 10px 20px; font-weight: 600; text-decoration: none; display: inline-block; border: none; }
        .btn-add:hover { color: #fff; opacity: 0.9; }
        .request-card { background: var(--primary-blue); color: #fff; border-radius: 24px; padding: 30px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="mb-5 px-2">
        <h4 class="fw-bold text-primary"><i class="fas fa-university me-2"></i> Atelier Admin</h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="Dashboard.php"><i class="fas fa-th-large me-3"></i> Dashboard</a>
        <a class="nav-link" href="Student_Directory.php"><i class="fas fa-users me-3"></i> Student Directory</a>
        <a class="nav-link active" href="CourseManagement.php"><i class="fas fa-book me-3"></i> Course Management</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-1">Course Management</h1>
            <p class="text-muted small">Cataloging academic paths for the current semester.</p>
        </div>
        <a href="Add_Course.php" class="btn btn-add shadow-sm"><i class="fas fa-plus me-2"></i> Add New Course</a>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label mb-2">Total Courses</div>
                <div class="stat-value"><?= $total_courses ?> <span class="text-success fs-6 fw-bold ms-2">+4</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label mb-2">Active Courses</div>
                <div class="stat-value"><?= $active_courses ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label mb-2">Departments</div>
                <div class="stat-value">18 <span class="text-muted fs-6 fw-normal ms-2">Faculties</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label mb-2">Archived</div>
                <div class="stat-value"><?= $archived_courses ?></div>
            </div>
        </div>
    </div>

    <div class="course-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle border-0">
                <thead class="text-muted small fw-bold">
                    <tr>
                        <th class="border-0 pb-3">COURSE NAME</th>
                        <th class="border-0 pb-3">COURSE ID</th>
                        <th class="border-0 pb-3">INSTRUCTOR</th>
                        <th class="border-0 pb-3">ENROLLMENT</th>
                        <th class="border-0 pb-3">STATUS</th>
                        <th class="border-0 pb-3 text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['Course_Name']) ?>&background=0d2167&color=fff" class="course-img me-3">
                                    <div>
                                        <div class="fw-bold small"><?= htmlspecialchars($row['Course_Name']) ?></div>
                                        <div class="text-muted" style="font-size: 10px;"><?= htmlspecialchars($row['Description']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-secondary small fw-medium">ID-<?= str_pad($row['Course_ID'], 3, '0', STR_PAD_LEFT) ?></td>
                            <td>
                                <div class="fw-bold small"><?= htmlspecialchars($row['Instructor'] ?? 'TBA') ?></div>
                                <div class="text-muted" style="font-size: 10px;">Lead Faculty</div>
                            </td>
                            <td style="width: 150px;">
                                <div class="d-flex justify-content-between small fw-bold mb-1">
                                    <span><?= rand(20, 45) ?>/45</span>
                                </div>
                                <div class="progress progress-slim">
                                    <div class="progress-bar" style="width: 75%; background-color: var(--primary-blue);"></div>
                                </div>
                            </td>
                            <td>
                                <span class="<?= (strtolower($row['Status']) == 'active') ? 'badge-active' : 'badge-archived' ?>">
                                    ● <?= strtoupper($row['Status']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="Edit.php?id=<?= $row['Course_ID'] ?>" class="text-muted me-3"><i class="fas fa-edit"></i></a>
                                <a href="Delete.php" class="text-danger" onclick="return confirm('តើអ្នកប្រាកដថាចង់លុបមែនទេ?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">មិនទាន់មានទិន្នន័យវគ្គសិក្សានៅឡើយទេ។</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-8">
            <div class="course-card h-100">
                <h6 class="fw-bold mb-4 text-primary"><i class="fas fa-chart-line me-2"></i> High-Demand Courses</h6>
                <div class="d-flex align-items-center p-3 border rounded-4 mb-3">
                    <div class="h3 fw-bold text-light me-4 mb-0" style="color: #e2e8f0 !important;">01</div>
                    <div class="flex-grow-1">
                        <div class="fw-bold small">AI & Ethics in Media</div>
                        <div class="text-muted" style="font-size: 10px;">WAITING LIST: 124</div>
                    </div>
                    <button class="btn btn-light btn-sm fw-bold px-3">Manage Capacity</button>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="request-card h-100">
                <h5 class="fw-bold mb-3">New Department Request</h5>
                <p class="small text-white-50 mb-4">A proposal for the "Environmental Cybernetics" faculty has been submitted for review.</p>
                <button class="btn btn-light w-100 fw-bold py-3 text-primary">Review Proposal</button>
            </div>
        </div>
    </div>
</div>

</body>
</html>