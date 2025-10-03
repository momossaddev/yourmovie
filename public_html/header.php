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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>موقع الأفلام والمسلسلات</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        /* تصميم الهيدر ليبقى ثابتًا وكبيرًا */
        .navbar {
            background: #222;
            color: white;
            padding: 15px 0;
            min-height: 80px;
        }
        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: white !important;
        }
        .navbar-nav .nav-item .nav-link {
            font-size: 18px;
            color: white !important;
            padding: 10px 15px;
        }
        .navbar-nav .nav-item .nav-link.active {
            background: #ff5722;
            border-radius: 5px;
        }
        .social-icons a {
            color: white;
            font-size: 20px;
            margin: 0 10px;
        }
        .social-icons a:hover {
            color: #ff5722;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">🎬 موقع الأفلام والمسلسلات</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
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
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    let links = document.querySelectorAll(".nav-link");
    links.forEach(link => {
        if (link.href === window.location.href) {
            link.classList.add("active");
        }
    });
});
</script>

</body>
</html>
