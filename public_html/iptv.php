<?php include "header.php"; ?>


<?php
include "db.php";

// ✅ جلب القنوات من قاعدة البيانات
$channels = $conn->query("SELECT * FROM iptv_channels ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>🎡 IPTV البث المباشر</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container text-center">
    <h2>📱 القنوات المباشرة</h2>
    
    <!-- ✅ قائمة القنوات -->
    <div class="row">
        <?php while ($row = $channels->fetch_assoc()): ?>
            <div class="col-md-4">
                <button class="btn btn-warning" onclick="changeChannel('<?= $row['stream_url'] ?>')">
                    <?= $row['name'] ?>
                </button>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- ✅ مشغل IPTV -->
    <div class="mt-4">
        <video id="live-stream" class="video-js vjs-default-skin" controls autoplay width="100%" height="500">
            <source id="stream-source" src="" type="application/x-mpegURL">
        </video>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/video.js/7.11.4/video.min.js"></script>
<script>
    var player = videojs('live-stream');
    
    function changeChannel(url) {
        document.getElementById('stream-source').src = url;
        player.src({ src: url, type: 'application/x-mpegURL' });
        player.play();
    }
</script>

</body>
</html>
