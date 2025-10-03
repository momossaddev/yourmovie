<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) die("❌ خطأ: لم يتم تحديد المسلسل.");
$series_id = intval($_GET['id']);
$series = $conn->query("SELECT * FROM series WHERE id = $series_id")->fetch_assoc();
if (!$series) die("❌ المسلسل غير موجود.");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $poster = $_POST['image_url'] ?: $series['poster'];
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $poster = $target_file;
    }
    $stmt = $conn->prepare("UPDATE series SET title=?, description=?, poster=? WHERE id=?");
    $stmt->bind_param("sssi", $title, $description, $poster, $series_id);
    if ($stmt->execute()) {
        header("Location: list_series.php?success=1");
        exit();
    } else {
        echo "❌ خطأ: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>تعديل مسلسل</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-white">
  <div class="container mt-4">
    <h1>تعديل مسلسل</h1>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label>اسم المسلسل:</label>
        <input type="text" name="title" class="form-control" value="<?= $series['title']; ?>" required>
      </div>
      <div class="mb-3">
        <label>الوصف:</label>
        <textarea name="description" class="form-control"><?= $series['description']; ?></textarea>
      </div>
      <div class="mb-3">
        <label>تحميل صورة جديدة:</label>
        <input type="file" name="image" class="form-control">
      </div>
      <div class="mb-3">
        <label>أو رابط الصورة:</label>
        <input type="text" name="image_url" class="form-control" value="<?= $series['poster']; ?>">
      </div>
      <button type="submit" class="btn btn-warning">حفظ التعديلات</button>
    </form>
  </div>
</body>
</html>
