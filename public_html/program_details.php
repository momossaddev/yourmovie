<?php include "header.php"; ?>

<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) {
    die("❌ خطأ: لم يتم تحديد البرنامج.");
}

$program_id = $_GET['id'];
$program = $conn->query("SELECT * FROM programs WHERE id = $program_id")->fetch_assoc();
$episodes = $conn->query("SELECT * FROM episodes WHERE series_id = $program_id ORDER BY id ASC");

if (!$program) {
    die("❌ خطأ: البرنامج غير موجود.");
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $program['title'] ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-white">
<div class="container mt-4">
    <h1 class="text-center"><?= $program['title'] ?></h1>
    <img src="<?= $program['poster'] ?>" class="img-fluid mx-auto d-block my-3" alt="<?= $program['title'] ?>">
    <p class="text-center"><?= $program['description'] ?></p>

    <h3 class="mt-4">📡 حلقات البرنامج</h3>
    <div class="row">
        <?php while ($episode = $episodes->fetch_assoc()): ?>
            <div class="col-md-3 mb-3">
                <a href="watch_episode.php?id=<?= $episode['id'] ?>" class="btn btn-warning w-100">
                    🎬 <?= $episode['title'] ?>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>
