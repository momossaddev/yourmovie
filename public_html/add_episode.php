<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// جلب قائمة المسلسلات لاختيار المسلسل عند إضافة حلقة
$series_result = $conn->query("SELECT id, title FROM series");
$series_list = [];
while ($row = $series_result->fetch_assoc()) {
    $series_list[] = $row;
}

// إضافة الحلقة إلى قاعدة البيانات
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $series_id = $_POST["series_id"] ?? null;
    $episode_number = $_POST["episode_number"] ?? null;
    $video_url = $_POST["video_url"] ?? '';
    $iframe_code = $_POST["iframe_code"] ?? '';

    // التحقق من أن القيم ليست فارغة
    if (!$series_id || !$episode_number) {
        die("<script>alert('❌ يرجى ملء جميع الحقول المطلوبة!'); window.history.back();</script>");
    }

    // تجهيز الاستعلام
    $stmt = $conn->prepare("INSERT INTO episodes (series_id, episode_number, video_url, iframe_code) VALUES (?, ?, ?, ?)");

    if (!$stmt) {
        die("<script>alert('❌ خطأ في `prepare()`: " . $conn->error . "'); window.history.back();</script>");
    }

    $stmt->bind_param("iiss", $series_id, $episode_number, $video_url, $iframe_code);

    if ($stmt->execute()) {
        echo "<script>alert('✅ تم إضافة الحلقة بنجاح!'); window.location='admin_dashboard.php';</script>";
    } else {
        die("<script>alert('❌ خطأ في `execute()`: " . $stmt->error . "'); window.history.back();</script>");
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>➕ إضافة حلقة جديدة</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #121212; color: white; direction: rtl; padding: 20px; }
        .form-control { background: #222; color: white; border: none; }
        .btn { margin-top: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h1 class="text-center">➕ إضافة حلقة جديدة</h1>
    <form method="post">
        <div class="mb-3">
            <label>📺 اختر المسلسل:</label>
            <select name="series_id" class="form-control" required>
                <option value="">🔽 اختر المسلسل</option>
                <?php foreach ($series_list as $series) { ?>
                    <option value="<?= $series['id'] ?>"><?= $series['title'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label>🎞️ رقم الحلقة:</label>
            <input type="number" name="episode_number" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>🔗 رابط الفيديو:</label>
            <input type="text" name="video_url" class="form-control">
        </div>
        <div class="mb-3">
            <label>📌 كود Iframe:</label>
            <input type="text" name="iframe_code" class="form-control">
        </div>
        <button type="submit" class="btn btn-warning w-100">✅ إضافة الحلقة</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
