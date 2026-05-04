<?php
require_once "auth_check.php";
require_once "database.php";

// ១. ពិនិត្យថាតើមានការបញ្ជូន Student_ID មកតាមរយៈ URL (GET) ដែរឬទេ
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // ២. ទាញយកឈ្មោះរូបភាពសិន ដើម្បីលុប File រូបភាពចេញពី Folder uploads/
    $get_photo_sql = "SELECT Photo FROM tbl_student WHERE Student_ID = '$id'";
    $photo_result = $conn->query($get_photo_sql);
    
    if ($photo_result->num_rows > 0) {
        $row = $photo_result->fetch_assoc();
        $photo_name = $row['Photo'];
        
        // លុបរូបភាពចេញពី Folder បើវាមិនមែនជារូប default.png
        if ($photo_name != "default.png" && file_exists("uploads/" . $photo_name)) {
            unlink("uploads/" . $photo_name);
        }
    }

    // ៣. លុបទិន្នន័យសិស្សចេញពី Database
    $delete_sql = "DELETE FROM tbl_student WHERE Student_ID = '$id'";

    if ($conn->query($delete_sql) === TRUE) {
        header("Location: Student_Directory.php?message=delete_success");
        exit();
    } else {
        header("Location: Student_Directory.php?message=delete_error");
        exit();
    }
} else {
    header("Location: Student_Directory.php?message=invalid_id");
    exit();
}