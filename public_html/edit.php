<?php
include "db.php";
session_start();
if (!isset($_SESSION["admin"])) { header("Location: login.php"); exit(); }

$id = intval($_GET['id']);
$type = $_GET['type'];
$table = ($type == 'series') ? "series" : (($type == 'movies') ? "movies" : "programs");

// جلب بيانات العنصر
$sql = "SELECT * FROM $table WHERE id=$id";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $genre = $_POST["genre"];
    $release_year = intval($_POST["release_year"]);
    $new_poster = $data['poster']; // الاحتفاظ بالصورة القديمة

    // ✅ معالجة رفع الصورة الجديدة إذا تم اختيار واحدة
    if (!empty($_FILES["poster"]["name"])) {
        $target_dir = "uploads/";
        $image_name = basename($_FILES["poster"]["name"]);
        $new_poster = $target_dir . time() . "_" . $image_name;
        move_uploaded_file($_FILES["poster"]["tmp_name"], $new_poster);
    }

    // ✅ تحديث البيانات في قاعدة البيانات
    $sql = "UPDATE $table SET title='$title', genre='$genre', release_year='$release_year', poster='$new_poster' WHERE id=$id";
    $conn->query($sql);
    echo "<script>alert('✅ تم التعديل بنجاح!'); window.location.href='admin_dashboard.php';</script>";
}
?>

<div class="container">
    <h3 class="text-center">✏️ تعديل البيانات</h3>
    <form method="post" enctype="multipart/form-data" class="p-3 bg-dark text-white rounded">
        <div class="mb-3">
            <label>اسم المحتوى:</label>
            <input type="text" name="title" value="<?= $data['title'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>التصنيف:</label>
            <input type="text" name="genre" value="<?= $data['genre'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>سنة الإصدار:</label>
            <input type="number" name="release_year" value="<?= $data['release_year'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>الصورة الحالية:</label><br>
            <img src="<?= $data['poster'] ?>" width="150" height="200"><br><br>
            <label>📷 اختر صورة جديدة:</label>
            <input type="file" name="poster" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">💾 حفظ التعديلات</button>
    </form>
</div>
