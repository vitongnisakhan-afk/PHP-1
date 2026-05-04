<?php
session_start();
require "database.php"; 

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username_input = trim($_POST['username'] ?? '');
    $password_input = trim($_POST['password'] ?? '');

    if (!empty($username_input) && !empty($password_input)) {
        
        // កែឈ្មោះ Column ឱ្យត្រូវតាមរូបភាព៖ User_ID, Full_Name, Password, Role
        $stmt = $conn->prepare("SELECT User_ID, Full_Name, Password, Role FROM tbl_users WHERE Username = ? LIMIT 1");
        $stmt->bind_param("s", $username_input);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // ប្រើ password_verify ព្រោះ Password ក្នុង DB របស់អ្នកជាប្រភេទ Hash ($2y$10...)
            if (password_verify($password_input, $user['Password'])) { 
                
                session_regenerate_id();

                $_SESSION['is_logged_in'] = true;
                $_SESSION['user_id']      = $user['User_ID']; // កែជា User_ID
                $_SESSION['user_name']    = $user['Full_Name']; // កែជា Full_Name
                $_SESSION['role']         = $user['Role']; // កែជា Role
                
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "លេខសម្ងាត់មិនត្រឹមត្រូវទេ!";
            }
        } else {
            $error = "មិនមានឈ្មោះអ្នកប្រើប្រាស់នេះឡើយ!";
        }
        $stmt->close();
    } else {
        $error = "សូមបញ្ចូលឈ្មោះ និងលេខសម្ងាត់!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Atelier Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary-blue: #0d2167; --bg-light: #f4f7fe; }
        body { 
            background-color: var(--bg-light); 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-family: 'Segoe UI', sans-serif; 
        }
        .login-card { 
            background: #fff; 
            border-radius: 24px; 
            padding: 40px; 
            width: 100%; 
            max-width: 400px; 
            box-shadow: 0 15px 35px rgba(13,33,103,0.1); 
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h4 class="text-center mb-4" style="color: var(--primary-blue);">Atelier Admin</h4>
        
        <?php if($error): ?> 
            <div class="alert alert-danger py-2 small text-center"><?= htmlspecialchars($error) ?></div> 
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label class="small fw-bold text-muted mb-1">USERNAME</label>
                <input type="text" name="username" class="form-control" placeholder="admin" required>
            </div>
            <div class="mb-4">
                <label class="small fw-bold text-muted mb-1">PASSWORD</label>
                <input type="password" name="password" class="form-control" placeholder="••••" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Login to Portal</button>
        </form>
    </div>
</body>
</html>