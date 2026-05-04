<?php
session_start();
require "database.php"; 

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ១. ប្រើ ?? '' ដើម្បីការពារ Error "Undefined array key"
    $username = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name'] ?? '');

    if (!empty($username) && !empty($password)) {
        
        // ២. ឆែកមើលថាតើមានឈ្មោះអ្នកប្រើប្រាស់នេះហើយឬនៅ
        $check_sql = "SELECT id FROM tbl_users WHERE username = '$username' LIMIT 1";
        $check_result = $conn->query($check_sql);

        if ($check_result && $check_result->num_rows > 0) {
            $error = "ឈ្មោះអ្នកប្រើប្រាស់នេះមានរួចហើយ!";
        } else {
            // ៣. បញ្ចូលទិន្នន័យទៅក្នុង Database
            // សម្គាល់៖ ក្នុងករណីនេះខ្ញុំប្រើ password ផ្ទាល់តាមទម្រង់របស់អ្នក តែគួរប្រើ password_hash() នាពេលក្រោយ
            $sql = "INSERT INTO tbl_users (username, password, full_name, role, profile) 
                    VALUES ('$username', '$password', '$full_name', 'admin', 'default.png')";

            if ($conn->query($sql) === TRUE) {
                $success = "ចុះឈ្មោះបានជោគជ័យ! សូមចូលទៅកាន់ទំព័រ Login។";
            } else {
                $error = "មានបញ្ហាក្នុងការចុះឈ្មោះ៖ " . $conn->error;
            }
        }
    } else {
        $error = "សូមបំពេញព័ត៌មានឱ្យបានគ្រប់គ្រាន់!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Atelier Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-blue: #0d2167; --bg-light: #f4f7fe; }
        body { background-color: var(--bg-light); height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif; }
        .register-card { background: #fff; border-radius: 24px; padding: 40px; width: 100%; max-width: 450px; box-shadow: 0 15px 35px rgba(13,33,103,0.1); }
        .brand-logo { color: var(--primary-blue); font-weight: 800; font-size: 1.5rem; text-align: center; margin-bottom: 25px; }
        .form-control { border-radius: 12px; padding: 10px 15px; background-color: #f8fafc; }
        .btn-register { background: var(--primary-blue); color: #fff; border-radius: 12px; padding: 12px; width: 100%; font-weight: 600; border: none; margin-top: 15px; transition: 0.3s; }
        .btn-register:hover { background: #081645; transform: translateY(-2px); color: white; }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="brand-logo"><i class="fas fa-user-plus me-2"></i> Register Account</div>
        
        <?php if($error): ?> 
            <div class="alert alert-danger py-2 small text-center"><?= htmlspecialchars($error) ?></div> 
        <?php endif; ?>

        <?php if($success): ?> 
            <div class="alert alert-success py-2 small text-center"><?= htmlspecialchars($success) ?></div> 
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label class="small fw-bold text-muted mb-1">FULL NAME</label>
                <input type="text" name="full_name" class="form-control" placeholder="John Doe" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-muted mb-1">USERNAME</label>
                <input type="text" name="username" class="form-control" placeholder="admin123" required>
            </div>
            <div class="mb-4">
                <label class="small fw-bold text-muted mb-1">PASSWORD</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-register">Create Account</button>
            <div class="text-center mt-3">
                <a href="login.php" class="small text-decoration-none text-muted">មានគណនីរួចហើយ? ចូលប្រើប្រាស់</a>
            </div>
        </form>
    </div>
</body>
</html>