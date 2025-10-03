<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// جلب بيانات القناة المطلوبة
$id = $_GET["id"] ?? 0;
$stmt = $conn->prepare("SELECT * FROM iptv WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$channel = $result->fetch_assoc();
$stmt->close();

if (!$channel) {
    die("<h2 class='text-center text-danger'>❌ القناة غير موجودة</h2>");
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>📡 <?= $channel['name'] ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="text-center" style="background: #121212; color: white;">
    <h1>📡 <?= $channel['name'] ?></h1>
    <h4>🎭 التصنيف: <?= $channel['category'] ?></h4>

    <div class="mt-3">
        <?php if (!empty($channel["iframe_code"])): ?>
            <?= $channel["iframe_code"] ?>
        <?php else: ?>
            <iframe src="<?= $channel['stream_url'] ?>" width="800" height="450" allowfullscreen></iframe>
        <?php endif; ?>
    </div>
    
    <a href="iptv.php" class="btn btn-warning mt-3">⬅️ الرجوع إلى القنوات</a>
</body>
</html>

