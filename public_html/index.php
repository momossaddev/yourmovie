<?php
include "db.php";

// جلب روابط السوشيال ميديا من قاعدة البيانات
$social_links = [];
$result = $conn->query("SELECT name, value FROM settings");
while ($row = $result->fetch_assoc()) {
    $social_links[$row['name']] = $row['value'];
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta name="description" content="استمتع بمشاهدة أحدث المسلسلات والأفلام والبرامج على موقع الأفلام والمسلسلات بجودة عالية وتجربة مستخدم مميزة.">
<meta name="keywords" content="مسلسلات, أفلام, برامج, IPTV, مشاهدة, تحميل, مواقع أفلام, موقع مسلسلات">
<meta name="author" content="اسم موقعك أو شركتك">
<link rel="canonical" href="#">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>🎬 موقع الأفلام والمسلسلات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #1e1e1e; color: white; direction: rtl; text-align: right; }
        .navbar { background: #222; padding: 10px; }
        .navbar a { color: white; text-decoration: none; padding: 10px; }
        .navbar a:hover { color: #ff9800; }
        .social-icons a { color: white; margin: 0 10px; font-size: 20px; }
        .social-icons a:hover { color: #ff9800; }
        .search-box { margin-bottom: 20px; text-align: center; }
        .section-title { background: #ff9800; padding: 10px; color: black; text-align: center; margin-bottom: 20px; font-size: 24px; font-weight: bold; border-radius: 5px; position: relative; }
        .section-title a { position: absolute; left: 20px; color: black; font-size: 18px; text-decoration: none; }
        .section-title a:hover { text-decoration: underline; }
        .movie-card { position: relative; overflow: hidden; border-radius: 10px; transition: 0.3s; }
        .movie-card img { width: 100%; height: 250px; object-fit: cover; border-radius: 10px; }
        .movie-card:hover { transform: scale(1.05); }
        .overlay { position: absolute; bottom: 0; background: rgba(0, 0, 0, 0.7); color: white; width: 100%; text-align: center; padding: 10px; font-size: 18px; }
        .btn-watch { background: #ff9800; color: black; padding: 5px 10px; border-radius: 5px; text-decoration: none; display: block; text-align: center; margin-top: 5px; }
        .btn-watch:hover { background: #ff6600; }
        .footer { background: #222; padding: 15px; text-align: center; margin-top: 30px; }
    </style>
</head>
<body>

<!-- ✅ الهيدر مع الأقسام وأيقونات السوشيال ميديا -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">🎬 موقع الأفلام والمسلسلات</a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="series.php">📺 مسلسلات</a></li>
            <li class="nav-item"><a class="nav-link" href="movies.php">🎥 أفلام</a></li>
            <li class="nav-item"><a class="nav-link" href="programs.php">📡 برامج</a></li>
            <li class="nav-item"><a class="nav-link" href="iptv.php">📡 IPTV</a></li>
        </ul>
        <div class="social-icons">
            <a href="<?= $social_links['facebook'] ?>" target="_blank"><i class="fab fa-facebook"></i></a>
            <a href="<?= $social_links['twitter'] ?>" target="_blank"><i class="fab fa-twitter"></i></a>
            <a href="<?= $social_links['instagram'] ?>" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="<?= $social_links['youtube'] ?>" target="_blank"><i class="fab fa-youtube"></i></a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <!-- ✅ خانة البحث -->
    <div class="search-box">
        <input type="text" id="searchInput" class="form-control" placeholder="🔍 ابحث عن مسلسل، فيلم، أو برنامج...">
    </div>

    <!-- ✅ قسم المسلسلات -->
    <div class="section-title">📺 أحدث المسلسلات <a href="series.php">عرض الكل →</a></div>
    <div class="row">
        <?php
        $series = $conn->query("SELECT * FROM series ORDER BY id DESC LIMIT 6");
        while ($row = $series->fetch_assoc()) {
            echo "<div class='col-md-4 mb-4 content-item'>
                    <div class='movie-card'>
                        <img src='{$row['poster']}' alt='{$row['title']}'>
                        <div class='overlay'>
                            <h5>{$row['title']}</h5>
                            <a href='series_details.php?id={$row['id']}' class='btn-watch'>👀 مشاهدة</a>
                        </div>
                    </div>
                  </div>";
        }
        ?>
    </div>

    <!-- ✅ قسم البرامج -->
    <div class="section-title">📡 أحدث البرامج <a href="programs.php">عرض الكل →</a></div>
    <div class="row">
        <?php
        $programs = $conn->query("SELECT * FROM programs ORDER BY id DESC LIMIT 6");
        while ($row = $programs->fetch_assoc()) {
            echo "<div class='col-md-4 mb-4 content-item'>
                    <div class='movie-card'>
                        <img src='{$row['poster']}' alt='{$row['title']}'>
                        <div class='overlay'>
                            <h5>{$row['title']}</h5>
                            <a href='program_details.php?id={$row['id']}' class='btn-watch'>👀 مشاهدة</a>
                        </div>
                    </div>
                  </div>";
        }
        ?>
    </div>

<!-- ✅ قسم الأفلام -->
<div class="section-title">🎥 أحدث الأفلام <a href="movies.php">عرض الكل →</a></div>
<div class="row">
    <?php
    $movies = $conn->query("SELECT * FROM movies ORDER BY id DESC LIMIT 6");
    while ($row = $movies->fetch_assoc()) {
        echo "<div class='col-md-4 mb-4 content-item'>
                <div class='movie-card'>
                    <img src='{$row['poster']}' alt='{$row['title']}'>
                    <div class='overlay'>
                        <h5>{$row['title']}</h5>
                        <a href='movie_details.php?id={$row['id']}' class='btn-watch'>👀 مشاهدة</a>
                    </div>
                </div>
              </div>";
    }
    ?>
</div>
<!-- ✅ الفوتر -->
<div class="footer">
    <p>&copy; 2025 جميع الحقوق محفوظة - موقع الأفلام والمسلسلات</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
