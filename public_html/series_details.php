<?php include "header.php"; ?>

<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) die("❌ خطأ: لم يتم تحديد المسلسل.");
$series_id = intval($_GET['id']);
$series = $conn->query("SELECT * FROM series WHERE id = $series_id")->fetch_assoc();
if (!$series) die("❌ المسلسل غير موجود.");

// جلب الحلقات الخاصة بالمسلسل
$episodes = $conn->query("SELECT * FROM episodes WHERE series_id = $series_id ORDER BY episode_number ASC");
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $series['title']; ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body { background: #121212; color: white; direction: rtl; padding: 20px; }
    .poster img { width: 300px; border-radius: 10px; }
    .episode { margin: 10px 0; }
  </style>
</head>
<body>
  <h1><?= $series['title']; ?></h1>
  <div class="poster">
    <img src="<?= $series['poster']; ?>" alt="<?= $series['title']; ?>">
  </div>
  <p><?= $series['description']; ?></p>
  <h3>الحلقات</h3>
  <?php if ($episodes->num_rows > 0): ?>
    <ul>
      <?php while ($ep = $episodes->fetch_assoc()): ?>
        <li class="episode">
          الحلقة <?= $ep['episode_number']; ?> - <a href="watch_episode.php?id=<?= $ep['id']; ?>" style="color: #ff9800;">مشاهدة</a>
        </li>
      <?php endwhile; ?>
    </ul>
  <?php else: ?>
    <p>لا توجد حلقات.</p>
  <?php endif; ?>
</body>
</html>
