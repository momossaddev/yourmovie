<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// التأكد من أن هناك ID للحلقة
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ لم يتم تحديد الحلقة!");
}

$episode_id = intval($_GET['id']);
$episode = $conn->query("SELECT * FROM episodes WHERE id = $episode_id")->fetch_assoc();

if (!$episode) {
    die("❌ الحلقة غير موجودة!");
}

// عند تحديث البيانات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $video_url = $_POST['video_url'];
    $iframe_code = $_POST['iframe_code'];

    $stmt = $conn->prepare("UPDATE episodes SET title=?, video_url=?, iframe_code=? WHERE id=?");
    $stmt->bind_param("sssi", $title, $video_url, $iframe_code, $episode_id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ تم التحديث بنجاح!'); window.location.href='list_episodes.php';</script>";
    } else {
        echo "<script>alert('❌ فشل التحديث!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>تعديل الحلقة</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background: #121212; color: white; direction: rtl; text-align: right; padding: 20px;">

<div class="container">
  <h2 class="text-center">✏️ تعديل الحلقة</h2>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">📌 اسم الحلقة:</label>
      <input type="text" name="title" class="form-control" value="<?= $episode['title']; ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">🎞️ رابط الفيديو:</label>
      <input type="text" name="video_url" class="form-control" value="<?= $episode['video_url']; ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">📡 كود IFRAME:</label>
      <textarea name="iframe_code" class="form-control" rows="3"><?= $episode['iframe_code']; ?></textarea>
    </div>

    <button type="submit" class="btn btn-success">💾 حفظ التعديلات</button>
    <a href="list_episodes.php" class="btn btn-secondary">🔙 العودة</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
