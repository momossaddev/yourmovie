<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// تحديث الروابط عند حفظ التعديلات
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST as $key => $value) {
        $stmt = $conn->prepare("UPDATE settings SET value=? WHERE name=?");
        $stmt->bind_param("ss", $value, $key);
        $stmt->execute();
    }
    header("Location: admin_dashboard.php?success=settings_updated");
    exit();
}

// جلب الروابط الحالية من قاعدة البيانات
$social_links = [];
$result = $conn->query("SELECT name, value FROM settings");
while ($row = $result->fetch_assoc()) {
    $social_links[$row['name']] = $row['value'];
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>⚙️ إعدادات السوشيال ميديا</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-white">
<div class="container mt-4">
    <h2 class="text-center">⚙️ تعديل روابط السوشيال ميديا</h2>
    <form action="" method="POST">
        <div class="mb-3">
            <label>📌 رابط الفيسبوك:</label>
            <input type="text" name="facebook" class="form-control" value="<?= $social_links['facebook'] ?>" required>
        </div>
        <div class="mb-3">
            <label>📌 رابط تويتر:</label>
            <input type="text" name="twitter" class="form-control" value="<?= $social_links['twitter'] ?>" required>
        </div>
        <div class="mb-3">
            <label>📌 رابط إنستجرام:</label>
            <input type="text" name="instagram" class="form-control" value="<?= $social_links['instagram'] ?>" required>
        </div>
        <div class="mb-3">
            <label>📌 رابط يوتيوب:</label>
            <input type="text" name="youtube" class="form-control" value="<?= $social_links['youtube'] ?>" required>
        </div>
        <button type="submit" class="btn btn-warning w-100">✅ حفظ التعديلات</button>
    </form>
</div>
</body>
</html>
