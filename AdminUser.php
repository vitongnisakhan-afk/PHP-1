<?php
require "database.php";
require_once "auth_check.php";

// Fetch all admin users from the database
$query = "SELECT User_ID, Full_Name, Username, Role, Created_At FROM tbl_users ORDER BY Created_At DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Management | Atelier Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary-blue: #0d2167;
            --sidebar-bg: #ffffff;
            --body-bg: #f4f7fe;
        }

        body { background-color: var(--body-bg); font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); position: fixed; border-right: 1px solid #eef0f7; padding: 30px 20px; }
        .main-content { margin-left: 260px; padding: 40px; }

        .admin-table-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            border: none;
        }

        .user-row img {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            margin-right: 12px;
        }

        .role-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 8px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="Dashboard.php" class="text-decoration-none h4 fw-bold" style="color: var(--primary-blue);">
            <i class="fas fa-university me-2"></i> Atelier
        </a>
        <nav class="mt-5 nav flex-column">
            <a href="Dashboard.php" class="nav-link text-muted mb-2"><i class="fas fa-th-large me-2"></i> Dashboard</a>
            <a href="Student_Directory.php" class="nav-link text-muted mb-2"><i class="fas fa-users me-2"></i> Students</a>
            <a href="admin_users.php" class="nav-link active fw-bold mb-2" style="color: var(--primary-blue); background: #f1f5f9; border-radius: 12px;"><i class="fas fa-user-shield me-2"></i> Admin Users</a>
            <hr>
            <a href="profile.php" class="nav-link text-muted mb-2"><i class="fas fa-cog me-2"></i> My Settings</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Admin Users</h2>
                <p class="text-muted">Manage staff accounts and system permissions.</p>
            </div>
            <a href="register.php" class="btn btn-primary px-4 py-2 rounded-3 fw-bold" style="background: var(--primary-blue);">
                <i class="fas fa-user-plus me-2"></i> Add New Admin
            </a>
        </div>

        <div class="admin-table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 text-muted small text-uppercase">User</th>
                            <th class="border-0 text-muted small text-uppercase">Username</th>
                            <th class="border-0 text-muted small text-uppercase">Role</th>
                            <th class="border-0 text-muted small text-uppercase">Date Joined</th>
                            <th class="border-0 text-muted small text-uppercase text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="user-row">
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row['Full_Name']); ?>&background=random" alt="">
                                    <div class="fw-bold"><?php echo htmlspecialchars($row['Full_Name']); ?></div>
                                </div>
                            </td>
                            <td class="text-muted">@<?php echo htmlspecialchars($row['Username']); ?></td>
                            <td>
                                <span class="role-badge bg-light text-primary"><?php echo $row['Role']; ?></span>
                            </td>
                            <td class="text-muted small"><?php echo date('M d, Y', strtotime($row['Created_At'])); ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-light text-muted me-1"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-sm btn-light text-danger"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>