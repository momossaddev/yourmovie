<?php include "header.php"; ?>

<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) die("❌ خطأ: لم يتم تحديد الحلقة.");
$episode_id = intval($_GET['id']);
$episode = $conn->query("SELECT * FROM episodes WHERE id = $episode_id")->fetch_assoc();
if (!$episode) die("❌ الحلقة غير موجودة.");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>مشاهدة الحلقة</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body { background: #121212; color: white; direction: rtl; text-align: center; padding: 20px; }
    .video-container { position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 10px; margin-bottom: 20px; }
    .video-container iframe, .video-container video { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; }
  </style>
</head>
<body>
  <h1>مشاهدة الحلقة: <?= $episode['title']; ?></h1>
  <div class="video-container">
    <?php if (!empty($episode['iframe_code'])): ?>
      <?= $episode['iframe_code']; ?>
    <?php elseif (!empty($episode['video_url'])): ?>
      <video controls>
        <source src="<?= $episode['video_url']; ?>" type="video/mp4">
        متصفحك لا يدعم تشغيل الفيديو.
      </video>
    <?php else: ?>
      <p>لا يوجد فيديو متاح لهذه الحلقة.</p>
    <?php endif; ?>
  </div>
  <a href="series_details.php?id=<?= $episode['series_id']; ?>" class="btn btn-warning">← العودة للمسلسل</a>
</body>
</html>
