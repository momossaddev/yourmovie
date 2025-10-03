<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) {
    die("❌ خطأ: لم يتم تحديد البرنامج.");
}

$program_id = intval($_GET['id']);
$program = $conn->query("SELECT * FROM programs WHERE id = $program_id")->fetch_assoc();

if (!$program) {
    die("❌ خطأ: البرنامج غير موجود.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $poster = $_POST['image_url'] ?? $program['poster'];

    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $poster = $target_file;
    }

    $stmt = $conn->prepare("UPDATE programs SET title=?, description=?, poster=? WHERE id=?");
    $stmt->bind_param("sssi", $title, $description, $poster, $program_id);

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?success=updated");
        exit();
    } else {
        echo "❌ خطأ في التعديل: " . $conn->error;
    }
}
?>
