<?php 
require "database.php"; 

// ១. ចាប់យកទិន្នន័យ Search និង Filter (ប្រើ real_escape_string ដើម្បីសុវត្ថិភាព)
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$grade = isset($_GET['grade']) ? $conn->real_escape_string($_GET['grade']) : 'All Grades';
$status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : 'All Statuses';

// ២. បង្កើត Query មូលដ្ឋាន
$sql = "SELECT * FROM tbl_student WHERE 1=1";

// បន្ថែមលក្ខខណ្ឌតាមការ Filter
if ($search != '') {
    $sql .= " AND Student_Name LIKE '%$search%'";
}
if ($grade != 'All Grades') {
    $sql .= " AND Grade_Level = '$grade'";
}
if ($status != 'All Statuses') {
    $sql .= " AND Status = '$status'";
}

// ៣. ដំណើរការ Query (ធានាថា $result នឹងមិន Null)
$result = $conn->query($sql);

// បន្ថែមការឆែក Error ប្រសិនបើ Query បរាជ័យ
if (!$result) {
    die("Query បរាជ័យ: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Directory | Atelier Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-blue: #0d2167; --bg-gray: #f4f7fe; }
        body { background-color: var(--bg-gray); font-family: 'Inter', sans-serif; color: #334155; }
        
        /* Sidebar Style */
        .sidebar { width: 260px; height: 100vh; background: #fff; position: fixed; border-right: 1px solid #eef0f7; padding: 30px 20px; }
        .nav-link { color: #64748b; padding: 12px 15px; border-radius: 12px; margin-bottom: 5px; font-weight: 500; transition: 0.3s; }
        .nav-link.active, .nav-link:hover { background: #f1f5f9; color: var(--primary-blue); }
        
        /* Header Search */
        .main-content { margin-left: 260px; padding: 30px 50px; }
        .search-container { max-width: 500px; position: relative; }
        .search-container input { background: #eef2ff; border: none; border-radius: 12px; padding: 10px 20px 10px 45px; width: 100%; }
        .search-container i { position: absolute; left: 15px; top: 50%; translate: 0 -50%; color: #94a3b8; }

        /* Filter Section */
        .filter-card { background: #fff; border-radius: 20px; padding: 15px 25px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); margin-bottom: 25px; }
        .filter-group select { border: none; font-weight: 700; color: #1e293b; padding: 0; cursor: pointer; background: transparent; }
        .filter-label { font-size: 10px; color: #94a3b8; font-weight: 700; text-transform: uppercase; }

        /* Table Style */
        .table-container { background: #fff; border-radius: 24px; padding: 25px; box-shadow: 0 4px 25px rgba(0,0,0,0.03); }
        .student-avatar { width: 40px; height: 40px; border-radius: 10px; object-fit: cover; }
        .badge-active { background: #d1fae5; color: #065f46; border-radius: 20px; padding: 5px 15px; font-size: 11px; font-weight: 700; }
        .badge-inactive { background: #fee2e2; color: #991b1b; border-radius: 20px; padding: 5px 15px; font-size: 11px; font-weight: 700; }
        
        .btn-enroll { background: var(--primary-blue); color: #fff; border-radius: 12px; padding: 10px 25px; font-weight: 600; }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column">
    <div class="mb-5">
        <h4 class="fw-bold text-primary"><i class="fas fa-university me-2"></i> Atelier Admin</h4>
        <small class="text-muted fw-bold" style="font-size: 10px; letter-spacing: 1px;">INSTITUTIONAL PORTAL</small>
    </div>
    <nav class="nav flex-column flex-grow-1">
        <a class="nav-link" href="Dashboard.php"><i class="fas fa-th-large me-3"></i> Dashboard</a>
        <a class="nav-link active" href="Student_Directory.php"><i class="fas fa-users me-3"></i> Student Directory</a>
        <a class="nav-link" href="StudentProfile.php"><i class="fas fa-user-circle me-3"></i> Student Profile</a>
        <a class="nav-link" href="Course Management.php"><i class="fas fa-book me-3"></i> Course Management</a>
    </nav>
    <div class="mt-auto">
        <a href="Login.php" class="btn btn-enroll w-100 mb-3"><i class="fas fa-plus me-2"></i> Enroll Student</a>
        <a class="nav-link text-danger" href="?logout=true"><i class="fas fa-sign-out-alt me-3"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div class="search-container">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search directory..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="d-flex align-items-center">
            <i class="far fa-bell fs-5 me-4 text-muted"></i>
            <div class="text-end me-3">
                <div class="fw-bold small">Admin User</div>
                <div class="text-muted" style="font-size: 10px;">REGISTRAR</div>
            </div>
            <img src="https://ui-avatars.com/api/?name=Admin+User&background=0D2167&color=fff" class="rounded-circle" width="40">
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h1 class="fw-bold mb-1">Student Directory</h1>
            <p class="text-muted">Manage and curate the digital records of the current student body.</p>
        </div>
        
    <a  href="Add.php" class="btn btn-enroll shadow-sm"><i class="fas fa-user-plus me-2"></i> Enroll New Student </a>
    </div>

    <div class="filter-card d-flex align-items-center justify-content-between">
        <div class="d-flex gap-5">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-filter text-muted"></i>
                <span class="text-muted fw-bold small">Refine List:</span>
            </div>
            <div class="filter-group">
                <div class="filter-label">Grade Level</div>
                <select class="form-select border-0 shadow-none">
                    <option>All Grades</option>
                </select>
            </div>
            <div class="filter-group border-start ps-4">
                <div class="filter-label">Status</div>
                <select class="form-select border-0 shadow-none">
                    <option>All Statuses</option>
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-light rounded-3"><i class="fas fa-download"></i></button>
            <button class="btn btn-light rounded-3"><i class="fas fa-print"></i></button>
        </div>
    </div>

    <div class="table-container">
        <table class="table table-hover align-middle border-0">
            <thead class="text-muted small uppercase">
                <tr>
                    <th class="border-0 pb-3">Student Name</th>
                    <th class="border-0 pb-3">ID Number</th>
                    <th class="border-0 pb-3">Grade Level</th>
                    <th class="border-0 pb-3">Enrollment Status</th>
                    <th class="border-0 pb-3 text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="py-3">
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=<?= $row['Student_Name'] ?>" class="student-avatar me-3">
                            <div>
                                <div class="fw-bold text-dark"><?= $row['Student_Name'] ?></div>
                                <div class="text-muted small" style="font-size: 11px;"><?= strtolower($row['Student_Name']) ?>@atelier.edu</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-secondary fw-medium">BBU-<?= str_pad($row['Student_ID'], 4, '0', STR_PAD_LEFT) ?></td>
                    <td>Junior (Year 3)</td>
                    <td><span class="<?= strtolower($row['Status']) == 'active' ? 'badge-active' : 'badge-inactive' ?>">● <?= strtoupper($row['Status']) ?></span></td>
                    <<td class="text-end">
    <div class="d-flex gap-2 justify-content-end">
        <a href="StudentProfile.php?id=<?= $row['Student_ID'] ?>" class="btn btn-light btn-sm rounded-pill px-3 fw-bold small">View Profile</a>
        
        <a href="Edit.php?id=<?= $row['Student_ID'] ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="fas fa-edit"></i>
        </a>
        
        <a href="Delete.php?id=<?= $row['Student_ID'] ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3" 
           onclick="return confirm('តើអ្នកពិតជាចង់លុបទិន្នន័យនេះមែនទេ?')">
            <i class="fas fa-trash"></i>
        </a>
    </div>
</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>