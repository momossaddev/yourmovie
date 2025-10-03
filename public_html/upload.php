<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $image_url = $_POST['image_url'] ?? '';
    $video_url = $_POST['video_url'] ?? '';
    $iframe_code = $_POST['iframe_code'] ?? '';
    $parent_id = $_POST['parent_id'] ?? NULL;

    // تحميل الصورة إذا تم رفعها
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image_url = $target_file;
    }

    if ($category === "series") {
        $stmt = $conn->prepare("INSERT INTO series (title, poster) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $image_url);
    } elseif ($category === "movies") {
        $stmt = $conn->prepare("INSERT INTO movies (title, poster, video_url, iframe_code) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $image_url, $video_url, $iframe_code);
    } elseif ($category === "programs") {
        $stmt = $conn->prepare("INSERT INTO programs (title, poster) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $image_url);
    } elseif ($category === "episode") {
        $stmt = $conn->prepare("INSERT INTO episodes (series_id, title, poster, video_url, iframe_code) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $parent_id, $title, $image_url, $video_url, $iframe_code);
    }

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?success=1");
    } else {
        echo "❌ خطأ في الإضافة: " . $conn->error;
    }
}
?>
