<?php include "header.php"; ?>

<?php
include 'config.php'; // تأكد أن ملف config.php يستدعي db.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ خطأ: لم يتم تحديد الفيلم.");
}

$movie_id = intval($_GET['id']);
$sql = "SELECT * FROM movies WHERE id = $movie_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("❌ الفيلم غير موجود.");
}

$movie = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $movie['title']; ?> - مشاهدة الفيلم</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background-color: #121212;
      color: #fff;
      direction: rtl;
      text-align: right;
      font-family: Arial, sans-serif;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
    }
    .movie-title {
      font-size: 32px;
      color: #ff9800;
      text-align: center;
      margin-bottom: 20px;
    }
    .poster {
      text-align: center;
      margin-bottom: 20px;
    }
    .poster img {
      width: 512px;
      height: 512px;
      object-fit: cover;
      border-radius: 10px;
    }
    .description {
      font-size: 18px;
      line-height: 1.6;
      margin-bottom: 20px;
      text-align: justify;
    }
    .video-container {
      position: relative;
      padding-bottom: 56.25%; /* نسبة 16:9 */
      height: 0;
      overflow: hidden;
      border-radius: 10px;
      margin-bottom: 20px;
    }
    .video-container iframe,
    .video-container video {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      border: none;
    }
    .btn-back {
      background-color: #ff9800;
      color: #000;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      margin: 10px;
      display: inline-block;
    }
    .btn-back:hover {
      background-color: #ff6600;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1 class="movie-title"><?php echo $movie['title']; ?></h1>
    <div class="poster">
      <img src="<?php echo $movie['poster']; ?>" alt="<?php echo $movie['title']; ?>">
    </div>
    <div class="description">
      <?php echo $movie['description']; ?>
    </div>
    <div class="video-container">
      <?php if (!empty($movie['iframe_code'])): ?>
          <?php echo $movie['iframe_code']; ?>
      <?php elseif (!empty($movie['video_url'])): ?>
          <video controls>
              <source src="<?php echo $movie['video_url']; ?>" type="video/mp4">
              متصفحك لا يدعم تشغيل الفيديو.
          </video>
      <?php else: ?>
          <p class="text-center">لا يوجد فيديو متاح لهذا الفيلم.</p>
      <?php endif; ?>
    </div>
    <div class="text-center">
      <a href="movies.php" class="btn-back">← العودة إلى الأفلام</a>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
