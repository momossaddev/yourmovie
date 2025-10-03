<?php
session_start();
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

// إحصائيات
$series_count = $conn->query("SELECT COUNT(*) AS count FROM series")->fetch_assoc()['count'] ?? 0;
$movies_count = $conn->query("SELECT COUNT(*) AS count FROM movies")->fetch_assoc()['count'] ?? 0;
$programs_count = $conn->query("SELECT COUNT(*) AS count FROM programs")->fetch_assoc()['count'] ?? 0;
$episodes_count = $conn->query("SELECT COUNT(*) AS count FROM episodes")->fetch_assoc()['count'] ?? 0;
$ads_count = $conn->query("SELECT COUNT(*) AS count FROM ads")->fetch_assoc()['count'] ?? 0;
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
    <style>
        body { background: #1e1e1e; color: white; direction: rtl; font-family: Arial, sans-serif; }
        .sidebar { width: 250px; height: 100vh; background: #222; padding: 20px; position: fixed; top: 0; right: 0; }
        .sidebar a { display: block; color: white; padding: 10px; text-decoration: none; margin-bottom: 10px; background: #333; text-align: center; border-radius: 5px; transition: 0.3s; }
        .sidebar a:hover { background: #ff9800; }
        .content { margin-right: 270px; padding: 20px; }
        .stats-box { background: #333; padding: 15px; border-radius: 10px; text-align: center; font-size: 18px; margin-bottom: 10px; color: yellow; }
        .logout-btn { background: red; color: white; padding: 10px; border-radius: 5px; display: block; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>

<!-- ✅ القائمة الجانبية -->
<div class="sidebar">
    <h3>🎬 لوحة التحكم</h3>
    <a href="#" onclick="loadSection('list_series.php')">📺 المسلسلات</a>
    <a href="#" onclick="loadSection('list_movies.php')">🎥 الأفلام</a>
    <a href="#" onclick="loadSection('list_programs.php')">📡 البرامج</a>
    <a href="#" onclick="loadSection('list_episodes.php')">🎞️ الحلقات</a>
    <a href="#" onclick="loadSection('add_episode.php')">➕ إضافة حلقة</a>
    <a href="#" onclick="loadSection('list_iptv.php')">📡 إدارة قنوات IPTV</a>
    <a href="#" onclick="loadSection('list_ads.php')">📢 إدارة الإعلانات</a>
    <hr>
    <a href="#" onclick="loadSection('add_content.php')">➕ إضافة محتوى</a>
    <a href="settings.php">🌐 روابط السوشيال ميديا</a>
    <hr>
    <a href="logout.php" class="logout-btn">🚪 تسجيل الخروج</a>
</div>

<!-- ✅ المحتوى الرئيسي -->
<div class="content">
    <h2 class="text-center">🔧 إدارة الموقع</h2>

    <!-- ✅ إحصائيات عامة -->
    <div class="row text-center mb-4">
        <div class="col-md-2">
            <div class="stats-box">📺 المسلسلات: <strong><?= $series_count ?></strong></div>
        </div>
        <div class="col-md-2">
            <div class="stats-box">🎥 الأفلام: <strong><?= $movies_count ?></strong></div>
        </div>
        <div class="col-md-2">
            <div class="stats-box">📡 البرامج: <strong><?= $programs_count ?></strong></div>
        </div>
        <div class="col-md-2">
            <div class="stats-box">🎞️ الحلقات: <strong><?= $episodes_count ?></strong></div>
        </div>
        <div class="col-md-2">
            <div class="stats-box">📢 الإعلانات: <strong><?= $ads_count ?></strong></div>
        </div>
    </div>

    <!-- ✅ تحميل القسم المطلوب -->
    <div id="section-container">
        <p class="text-center">يرجى اختيار قسم من القائمة الجانبية.</p>
    </div>
</div>

<!-- ✅ تحميل الأقسام بدون إعادة تحميل الصفحة -->
<script>
function loadSection(page) {
    $("#section-container").html("<p class='text-center'>جارٍ التحميل...</p>");
    $.get(page, function(data) {
        $("#section-container").html(data);
    }).fail(function() {
        $("#section-container").html("<p class='text-center text-danger'>❌ حدث خطأ أثناء تحميل القسم.</p>");
    });
}

// تحميل قائمة المسلسلات كافتراضية عند الدخول
$(document).ready(function() {
    loadSection('list_series.php');
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
