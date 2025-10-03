<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// جلب قائمة المسلسلات للعرض في القائمة المنسدلة عند إضافة حلقة
$series_result = $conn->query("SELECT id, title FROM series");
$series_list = [];
while ($row = $series_result->fetch_assoc()) {
    $series_list[] = $row;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>➕ إضافة محتوى جديد</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #121212; color: white; direction: rtl; padding: 20px; }
        .form-control { background: #222; color: white; border: none; }
        .btn { margin-top: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h1 class="text-center">➕ إضافة محتوى جديد</h1>
    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>📌 اسم المحتوى:</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>📁 القسم:</label>
            <select name="category" class="form-control" required onchange="toggleSections()">
                <option value="series">📺 مسلسل</option>
                <option value="movies">🎥 فيلم</option>
                <option value="programs">📡 برنامج</option>
                <option value="episode">🎞️ حلقة</option>
                <option value="ads">📢 إعلان</option>
            </select>
        </div>
        <div class="mb-3">
            <label>📸 تحميل الصورة:</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="mb-3">
            <label>🌐 أو رابط الصورة:</label>
            <input type="text" name="image_url" class="form-control">
        </div>

        <!-- ✅ الحقول الإضافية حسب القسم المختار -->
        <div id="extra-fields"></div>

        <button type="submit" class="btn btn-warning w-100">✅ إضافة</button>
    </form>
</div>

<script>
function toggleSections() {
    var category = document.querySelector('select[name="category"]').value;
    var extra = document.getElementById("extra-fields");
    extra.innerHTML = "";

    if (category === "series" || category === "programs" || category === "movies") {
        extra.innerHTML += '<div class="mb-3"><label>🎞️ رابط الفيديو:</label><input type="text" name="video_url" class="form-control"></div>';
        extra.innerHTML += '<div class="mb-3"><label>📌 كود Iframe:</label><input type="text" name="iframe_code" class="form-control"></div>';
    }

    if (category === "episode") {
        extra.innerHTML += `<div class="mb-3">
                                <label>📺 اختر المسلسل:</label>
                                <select name="series_id" class="form-control">
                                    <option value="">🔽 اختر المسلسل</option>
                                    <?php foreach ($series_list as $series) { ?>
                                        <option value="<?= $series['id'] ?>"><?= $series['title'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>`;
        extra.innerHTML += '<div class="mb-3"><label>🎞️ رقم الحلقة:</label><input type="number" name="episode_number" class="form-control" required></div>';
        extra.innerHTML += '<div class="mb-3"><label>🎬 رابط الفيديو:</label><input type="text" name="video_url" class="form-control"></div>';
        extra.innerHTML += '<div class="mb-3"><label>📌 كود Iframe:</label><input type="text" name="iframe_code" class="form-control"></div>';
    }

    if (category === "ads") {
        extra.innerHTML += `<div class="mb-3">
                                <label>📢 نوع الإعلان:</label>
                                <select name="ad_type" class="form-control">
                                    <option value="banner">📜 بانر</option>
                                    <option value="popup">💬 بوب أب</option>
                                </select>
                            </div>`;
        extra.innerHTML += '<div class="mb-3"><label>🔗 رابط الوجهة عند النقر:</label><input type="text" name="ad_link" class="form-control"></div>';
        extra.innerHTML += '<div class="mb-3"><label>📜 كود إعلان بوب أب (اختياري):</label><textarea name="popup_code" class="form-control"></textarea></div>';
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
