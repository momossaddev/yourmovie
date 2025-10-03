<?php include "header.php"; ?>

<?php
include "db.php";
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>📡 البرامج</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #111; color: white; direction: rtl; }
        .programs-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; padding: 20px; }
        .program-card { position: relative; border-radius: 10px; overflow: hidden; transition: transform 0.3s ease-in-out; }
        .program-card img { width: 100%; height: 280px; object-fit: cover; border-radius: 10px; opacity: 0.5; transition: opacity 0.5s; }
        .program-card img.loaded { opacity: 1; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
</head>
<body>

<div class="container">
    <h2 class="text-center">📡 جميع البرامج</h2>
    <div class="programs-container">
        <?php
        $programs = $conn->query("SELECT * FROM programs ORDER BY id DESC");
        while ($row = $programs->fetch_assoc()) {
            echo "<div class='program-card'>
                    <img src='placeholder.jpg' data-src='{$row['poster']}' class='lazy-load'>
                    <div class='program-info'>
                        <h5>{$row['title']}</h5>
                        <a href='program_details.php?id={$row['id']}' class='btn btn-warning'>👀 مشاهدة</a>
                    </div>
                  </div>";
        }
        ?>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let lazyImages = document.querySelectorAll(".lazy-load");
        let observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    let img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.add("loaded");
                    observer.unobserve(img);
                }
            });
        });

        lazyImages.forEach(img => observer.observe(img));
    });
</script>

</body>
</html>
