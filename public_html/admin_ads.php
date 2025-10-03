<?php
session_start();
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

// إضافة إعلان جديد
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_ad"])) {
    $type = $_POST["type"];
    $position = $_POST["position"];
    $image_url = $_POST["image_url"];
    $link = $_POST["link"];
    $popup_code = isset($_POST["popup_code"]) ? $_POST["popup_code"] : NULL; // كود البوب أب (قد يكون فارغًا)
    $status = $_POST["status"];

    $stmt = $conn->prepare("INSERT INTO ads (type, position, image_url, link, popup_code, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $type, $position, $image_url, $link, $popup_code, $status);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('✅ تم إضافة الإعلان بنجاح!'); window.location='admin_ads.php';</script>";
}

// حذف إعلان
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    $conn->query("DELETE FROM ads WHERE id = $id");
    echo "<script>alert('🗑️ تم حذف الإعلان بنجاح!'); window.location='admin_ads.php';</script>";
}

// جلب جميع الإعلانات
$ads = $conn->query("SELECT * FROM ads");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>📢 إدارة الإعلانات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #1e1e1e; color: white; direction: rtl; font-family: Arial, sans-serif; }
        .container { max-width: 900px; margin: auto; padding: 20px; }
        .table { background: #333; color: white; }
        .btn-danger { background: red; }
        .form-control, .btn { margin-bottom: 10px; }
        textarea { width: 100%; height: 80px; }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center">📢 إدارة الإعلانات</h2>

    <form method="post">
        <h4>➕ إضافة إعلان جديد</h4>
        <select name="type" id="adType" class="form-control" required onchange="togglePopupCode()">
            <option value="banner">📜 بانر</option>
            <option value="popup">💬 بوب أب</option>
        </select>
        <select name="position" class="form-control" required>
            <option value="header">📌 الهيدر</option>
            <option value="sidebar">📌 السايدبار</option>
            <option value="footer">📌 الفوتر</option>
        </select>
        <input type="text" name="image_url" class="form-control" placeholder="🔗 رابط صورة الإعلان" required>
        <input type="text" name="link" class="form-control" placeholder="🔗 رابط الوجهة عند النقر" required>
        <div id="popupCodeSection" style="display: none;">
            <label>💡 كود إعلان البوب أب (اختياري):</label>
            <textarea name="popup_code" class="form-control"></textarea>
        </div>
        <select name="status" class="form-control">
            <option value="active">✅ مفعل</option>
            <option value="inactive">❌ غير مفعل</option>
        </select>
        <button type="submit" name="add_ad" class="btn btn-success">➕ إضافة الإعلان</button>
    </form>

    <h4>📋 قائمة الإعلانات</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>📜 النوع</th>
                <th>📌 الموضع</th>
                <th>🖼️ الصورة</th>
                <th>🔗 الرابط</th>
                <th>💡 كود البوب أب</th>
                <th>📊 الحالة</th>
                <th>🗑️ حذف</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($ad = $ads->fetch_assoc()): ?>
                <tr>
                    <td><?= $ad["id"] ?></td>
                    <td><?= $ad["type"] == "banner" ? "📜 بانر" : "💬 بوب أب" ?></td>
                    <td><?= ucfirst($ad["position"]) ?></td>
                    <td><img src="<?= $ad["image_url"] ?>" width="100"></td>
                    <td><a href="<?= $ad["link"] ?>" target="_blank">🔗 الرابط</a></td>
                    <td><?= !empty($ad["popup_code"]) ? "<textarea readonly>" . htmlspecialchars($ad["popup_code"]) . "</textarea>" : "❌ لا يوجد" ?></td>
                    <td><?= $ad["status"] == "active" ? "✅ مفعل" : "❌ غير مفعل" ?></td>
                    <td><a href="?delete=<?= $ad["id"] ?>" class="btn btn-danger">🗑️ حذف</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
    function togglePopupCode() {
        let adType = document.getElementById("adType").value;
        let popupSection = document.getElementById("popupCodeSection");
        popupSection.style.display = (adType === "popup") ? "block" : "none";
    }
</script>

</body>
</html>
