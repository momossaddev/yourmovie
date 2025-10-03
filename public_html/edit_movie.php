<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) {
    die("❌ خطأ: لم يتم تحديد الفيلم.");
}

$movie_id = intval($_GET['id']);
$movie = $conn->query("SELECT * FROM movies WHERE id = $movie_id")->fetch_assoc();

if (!$movie) {
    die("❌ خطأ: الفيلم غير موجود.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $video_url = $_POST['video_url'];
    $iframe_code = $_POST['iframe_code'];
    $poster = $_POST['image_url'] ?? $movie['poster'];

    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $poster = $target_file;
    }

    $stmt = $conn->prepare("UPDATE movies SET title=?, description=?, video_url=?, iframe_code=?, poster=? WHERE id=?");
    $stmt->bind_param("sssssi", $title, $description, $video_url, $iframe_code, $poster, $movie_id);

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?success=updated");
        exit();
    } else {
        echo "❌ خطأ في التعديل: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>✏️ تعديل فيلم</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-white">
<div class="container mt-4">
    <h2 class="text-center">✏️ تعديل فيلم</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>📌 اسم الفيلم:</label>
            <input type="text" name="title" class="form-control" value="<?= $movie['title'] ?>" required>
        </div>
        <div class="mb-3">
            <label>📝 وصف الفيلم:</label>
            <textarea name="description" class="form-control"><?= $movie['description'] ?></textarea>
        </div>
        <div class="mb-3">
            <label>🔗 رابط الفيديو:</label>
            <input type="text" name="video_url" class="form-control" value="<?= $movie['video_url'] ?>">
        </div>
        <div class="mb-3">
            <label>🖥️ كود Iframe:</label>
            <input type="text" name="iframe_code" class="form-control" value="<?= $movie['iframe_code'] ?>">
        </div>
        <div class="mb-3">
            <label>📸 تحميل صورة جديدة:</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="mb-3">
            <label>🌐 أو رابط الصورة:</label>
            <input type="text" name="image_url" class="form-control" value="<?= $movie['poster'] ?>">
        </div>
        <button type="submit" class="btn btn-warning w-100">✅ حفظ التعديلات</button>
    </form>
</div>
</body>
</html>
