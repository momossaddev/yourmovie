<?php include "header.php"; ?>

<?php
include "db.php";

if (!isset($_GET['id'])) {
    die("معرّف الحلقة غير موجود.");
}

$episode_id = intval($_GET['id']);

$episode_query = "SELECT episodes.*, series.title AS series_title FROM episodes 
                  JOIN series ON episodes.series_id = series.id 
                  WHERE episodes.id = $episode_id";
$episode_result = $conn->query($episode_query);

if ($episode_result->num_rows == 0) {
    die("الحلقة غير موجودة.");
}

$episode = $episode_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $episode['series_title']; ?> - الحلقة <?php echo $episode['episode_number']; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #121212; color: white; text-align: center; direction: rtl; }
        .video-container { padding: 20px; }
        video { width: 90%; max-width: 800px; border: 3px solid #ff9800; border-radius: 10px; }
    </style>
</head>
<body>

<h2>🎬 <?php echo $episode['series_title']; ?> - الحلقة <?php echo $episode['episode_number']; ?> 🎬</h2>

<div class="video-container">
    <video controls>
        <source src="<?php echo $episode['video_url']; ?>" type="video/mp4">
        متصفحك لا يدعم تشغيل الفيديو.
    </video>
</div>

<a href="series.php?id=<?php echo $episode['series_id']; ?>" class="btn btn-warning mt-3">🔙 العودة إلى الحلقات</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
