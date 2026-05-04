<?php
require_once "auth_check.php";
require_once "database.php";

$message = "";

// ១. ទាញទិន្នន័យចាស់មកបង្ហាញ (Read data)
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $res = $conn->query("SELECT * FROM tbl_student WHERE Student_ID = '$id'");
    $student = $res->fetch_assoc();

    if (!$student) {
        die("រកមិនឃើញទិន្នន័យសិស្សឡើយ!");
    }
}

// ២. ធ្វើការ Update នៅពេលចុចប៊ូតុង Save (Update data)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id      = $_POST['student_id'];
    $name    = mysqli_real_escape_string($conn, $_POST['student_name']);
    $sex     = $_POST['sex'];
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $level   = $_POST['level_id'];
    $status  = $_POST['status'];
    
    $photo_name = $_POST['old_photo']; // រក្សាទុករូបចាស់ជាមុន

    // បើមានការដូររូបថ្មី
    if (!empty($_FILES['photo']['name'])) {
        $photo_name = time() . "_" . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], "uploads/" . $photo_name);
    }

    $sql = "UPDATE tbl_student SET 
            Student_Name='$name', Sex='$sex', Phone='$phone', 
            Email='$email', Address='$address', Level_ID='$level', 
            Status='$status', Photo='$photo_name' 
            WHERE Student_ID='$id'";

    if ($conn->query($sql) === TRUE) {
        header("Location: Student_Directory.php?msg=updated");
        exit();
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}

$levels = $conn->query("SELECT * FROM tbl_student_level");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student | Atelier Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-blue: #0d2167; --body-bg: #f4f7fe; }
        body { background-color: var(--body-bg); font-family: 'Inter', sans-serif; }
        .card-edit { background: white; border-radius: 24px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border:none; }
        .form-control, .form-select { border-radius: 12px; padding: 12px; background: #f8fafc; }
        .btn-update { background: var(--primary-blue); color: white; border-radius: 12px; padding: 12px; font-weight: 600; width: 100%; border:none; }
        .current-photo { width: 80px; height: 80px; object-fit: cover; border-radius: 12px; margin-bottom: 10px; border: 2px solid #eee; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-edit">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold m-0 text-primary"><i class="fas fa-user-edit me-2"></i> Edit Student Profile</h4>
                    <a href="student_directory.php" class="btn btn-light btn-sm">Cancel</a>
                </div>

                <?= $message ?>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="student_id" value="<?= $student['Student_ID'] ?>">
                    <input type="hidden" name="old_photo" value="<?= $student['Photo'] ?>">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="student_name" class="form-control" value="<?= $student['Student_Name'] ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Sex</label>
                            <select name="sex" class="form-select">
                                <option value="M" <?= $student['Sex'] == 'M' ? 'selected' : '' ?>>Male</option>
                                <option value="F" <?= $student['Sex'] == 'F' ? 'selected' : '' ?>>Female</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?= $student['Phone'] ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $student['Email'] ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Academic Level</label>
                            <select name="level_id" class="form-select">
                                <?php while($lv = $levels->fetch_assoc()): ?>
                                    <option value="<?= $lv['level_id'] ?>" <?= $student['Level_ID'] == $lv['level_id'] ? 'selected' : '' ?>>
                                        <?= $lv['level_name'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-select">
                                <option value="Active" <?= $student['Status'] == 'Active' ? 'selected' : '' ?>>Active</option>
                                <option value="Pending" <?= $student['Status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="Dropped" <?= $student['Status'] == 'Dropped' ? 'selected' : '' ?>>Dropped</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold d-block">Student Photo</label>
                            <img src="uploads/<?= $student['Photo'] ?>" class="current-photo">
                            <input type="file" name="photo" class="form-control">
                            <small class="text-muted">Leave blank to keep current photo</small>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-update">Update Student Information</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>