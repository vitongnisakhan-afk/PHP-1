<?php
require_once "auth_check.php";
require_once "database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ចាប់យកទិន្នន័យ និងការពារ SQL Injection
    $name    = mysqli_real_escape_string($conn, $_POST['student_name']);
    $sex     = $_POST['sex'];
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $level   = $_POST['level_id'];
    $status  = $_POST['status']; 

    // គ្រប់គ្រងការ Upload រូបភាព
    $photo_name = "default.png"; 
    if (!empty($_FILES['photo']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
        $photo_name = time() . "_" . bin2hex(random_bytes(4)) . "." . $extension;
        move_uploaded_file($_FILES["photo"]["tmp_name"], $target_dir . $photo_name);
    }

    // បញ្ចូលទិន្នន័យ (បន្ទាត់ទី ២៩ ដែលធ្លាប់ Error នឹងបាត់ទៅវិញក្រោយពង្រីក Column ក្នុង DB)
    $sql = "INSERT INTO tbl_student (Student_Name, Sex, Phone, Email, Address, Level_ID, Status, Photo) 
            VALUES ('$name', '$sex', '$phone', '$email', '$address', '$level', '$status', '$photo_name')";

    if ($conn->query($sql) === TRUE) {
    // ប្តូរឈ្មោះ File ឱ្យត្រូវនឹងអ្វីដែលអ្នកមានក្នុង Folder
    header("Location: Student_Directory.php?success=1"); 
    exit();
    } else {
        $message = "<div class='alert alert-danger border-0 shadow-sm rounded-4'>
                        <i class='fas fa-exclamation-triangle me-2'></i> Error: " . $conn->error . "
                    </div>";
    }
}

// ទាញយកមុខជំនាញពី Database មកប្រើក្នុង Dropdown (កែសម្រួលឈ្មោះ Column ឱ្យត្រូវតាម DB របស់អ្នក)
$levels_result = $conn->query("SELECT * FROM tbl_student_level ORDER BY Level_Name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll Student | Atelier Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;600;700&display=swap');
        :root { --primary-blue: #0d2167; --body-bg: #f4f7fe; }
        body { background-color: var(--body-bg); font-family: 'Kantumruy Pro', sans-serif; color: #334155; }
        .card-add { background: white; border-radius: 24px; border: none; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-label { font-weight: 700; color: #64748b; font-size: 0.8rem; text-transform: uppercase; margin-bottom: 8px; }
        .form-control, .form-select { border-radius: 12px; padding: 12px; border: 1px solid #e2e8f0; background: #f8fafc; }
        .btn-save { background: var(--primary-blue); color: white; border-radius: 12px; padding: 14px; font-weight: 700; width: 100%; border: none; transition: 0.3s; }
        .btn-save:hover { background: #081645; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-add">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold m-0"><i class="fas fa-user-plus me-2 text-primary"></i> Enroll New Student</h4>
                    <a href="Student_Directory.php" class="btn btn-light btn-sm rounded-pill px-3">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>

                <?= $message ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Full Name (ឈ្មោះពេញ)</label>
                            <input type="text" name="student_name" class="form-control" placeholder="បញ្ចូលឈ្មោះសិស្ស" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sex (ភេទ)</label>
                            <select name="sex" class="form-select" required>
                                <option value="M">Male</option>
                                <option value="F">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="012 345 678" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="example@mail.com">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Home Address</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="អាសយដ្ឋានបច្ចុប្បន្ន..."></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Academic Level (កម្រិតសិក្សា)</label>
                            <select name="level_id" class="form-select" required>
                                <option value="" disabled selected>-- ជ្រើសរើសជំនាញ --</option>
                                <?php if ($levels_result): ?>
                                    <?php while($row = $levels_result->fetch_assoc()): ?>
                                        <option value="<?= $row['Level_ID'] ?>"><?= $row['Level_Name'] ?></option>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Enrollment Status</label>
                            <select name="status" class="form-select">
                                <option value="Active">Active</option>
                                <option value="Pending">Pending</option>
                                <option value="Dropped">Dropped</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Student Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-save shadow">Save Student Profile</button>
                        </div>
                    </div>
                </form>
            </div>
            <p class="text-center text-muted mt-4 small">Copyright © 2026 Khei khann Academy</p>
        </div>
    </div>
</div>

</body>
</html>