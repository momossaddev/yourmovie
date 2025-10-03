<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) {
    die("❌ خطأ: لم يتم تحديد المحتوى.");
}

$content_id = intval($_GET['id']);
$type = isset($_GET['type']) ? $_GET['type'] : 'series';

// جلب البيانات حسب النوع (مسلسل أو فيلم)
if ($type == "series") {
    $content = $conn->query("SELECT * FROM series WHERE id = $content_id")->fetch_assoc();
} elseif ($type == "movies") {
    $content = $conn->query("SELECT * FROM movies WHERE id = $content_id")->fetch_assoc();
}

if (!$content) {
    die("❌ خطأ: المحتوى غير موجود.");
}

// تحديث عدد المشاهدين
$conn->query("UPDATE $type SET viewers = viewers + 1 WHERE id = $content_id");

// جلب الإحصائيات
$stats = $conn->query("SELECT viewers, downloads, likes FROM $type WHERE id = $content_id")->fetch_assoc();

// إضافة إعجاب
if (isset($_POST['like'])) {
    $conn->query("UPDATE $type SET likes = likes + 1 WHERE id = $content_id");
    header("Location: ".$_SERVER['PHP_SELF']."?id=$content_id&type=$type");
    exit();
}

// إضافة تعليق
if (isset($_POST['feedback'])) {
    $feedback = htmlspecialchars($_POST['comment']);
    $conn->query("INSERT INTO feedback (content_id, content_type, comment) VALUES ($content_id, '$type', '$feedback')");
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $content['title'] ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-white">
<div class="container mt-4">
    <h1 class="text-center"><?= $content['title'] ?></h1>
    <img src="<?= $content['poster'] ?>" class="img-fluid mx-auto d-block my-3" alt="<?= $content['title'] ?>">
    <p class="text-center"><?= $content['description'] ?></p>

    <!-- ✅ إحصائيات المشاهدة -->
    <div class="text-center">
        <p>👀 المشاهدون الآن: <?= $stats['viewers'] ?></p>
        <p>📥 عدد التحميلات: <?= $stats['downloads'] ?></p>
        <p>❤️ عدد الإعجابات: <?= $stats['likes'] ?></p>

        <form method="POST">
            <button type="submit" name="like" class="btn btn-warning">👍 إعجاب</button>
        </form>
    </div>

    <!-- ✅ نموذج التعليقات -->
    <div class="mt-4">
        <h3>💬 أضف رأيك</h3>
        <form method="POST">
            <textarea name="comment" class="form-control" required></textarea>
            <button type="submit" name="feedback" class="btn btn-success mt-2">📩 إرسال</button>
        </form>
    </div>

    <!-- ✅ عرض التعليقات -->
    <div class="mt-4">
        <h3>📝 آراء المشاهدين</h3>
        <ul class="list-group">
            <?php
            $comments = $conn->query("SELECT comment FROM feedback WHERE content_id = $content_id AND content_type = '$type' ORDER BY id DESC LIMIT 5");
            while ($row = $comments->fetch_assoc()) {
                echo "<li class='list-group-item bg-secondary text-white'>{$row['comment']}</li>";
            }
            ?>
        </ul>
    </div>
</div>
</body>
</html>
