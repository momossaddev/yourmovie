<?php
session_start();
include "db.php";
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

// إضافة إعلان جديد
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST["type"];
    $link = $_POST["link"] ?? null;
    $popup_code = $_POST["popup_code"] ?? null;
    $status = $_POST["status"];

    // رفع صورة البانر
    $image_url = null;
    if ($type == "banner" && isset($_FILES["image"])) {
        $target_dir = "uploads/";
        $image_url = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $image_url);
    }

    $stmt = $conn->prepare("INSERT INTO ads (type, image_url, link, popup_code, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $type, $image_url, $link, $popup_code, $status);
    $stmt->execute();
    header("Location: manage_ads.php");
    exit();
}

// جلب الإعلانات
$ads = $conn->query("SELECT * FROM ads");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إدارة الإعلانات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2 class="text-center">📢 إدارة الإعلانات</h2>
    
    <form action="manage_ads.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">نوع الإعلان</label>
            <select name="type" class="form-control" required>
                <option value="banner">📸 بانر</option>
                <option value="popup">🖥️ بوب أب</option>
            </select>
        </div>
        
        <div class="mb-3">
            <label class="form-label">رابط الإعلان (للبانر)</label>
            <input type="text" name="link" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">صورة البانر</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">كود الإعلان (للبوب أب)</label>
            <textarea name="popup_code" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">حالة الإعلان</label>
            <select name="status" class="form-control">
                <option value="active">✅ مفعل</option>
                <option value="inactive">❌ معطل</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success w-100">➕ إضافة إعلان</button>
    </form>

    <hr>

    <h3 class="text-center mt-4">📋 قائمة الإعلانات</h3>
    <table class="table table-dark table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>نوع الإعلان</th>
                <th>المحتوى</th>
                <th>الحالة</th>
                <th>حذف</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($ad = $ads->fetch_assoc()): ?>
                <tr>
                    <td><?= $ad["id"] ?></td>
                    <td><?= $ad["type"] == "banner" ? "📸 بانر" : "🖥️ بوب أب" ?></td>
                    <td>
                        <?php if ($ad["type"] == "banner"): ?>
                            <img src="<?= $ad["image_url"] ?>" width="100">
                        <?php else: ?>
                            <code><?= htmlentities(substr($ad["popup_code"], 0, 50)) ?>...</code>
                        <?php endif; ?>
                    </td>
                    <td><?= $ad["status"] == "active" ? "✅ مفعل" : "❌ معطل" ?></td>
                    <td><a href="delete_ad.php?id=<?= $ad["id"] ?>" class="btn btn-danger btn-sm">🗑 حذف</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
