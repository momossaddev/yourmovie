<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id'])) {
    die("❌ خطأ: لم يتم تحديد القناة.");
}

$iptv_id = intval($_GET['id']);
$iptv = $conn->query("SELECT * FROM iptv WHERE id = $iptv_id")->fetch_assoc();

if (!$iptv) {
    die("❌ خطأ: القناة غير موجودة.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $iframe_code = $_POST['iframe_code'];
    $stream_url = $_POST['stream_url'];

    $stmt = $conn->prepare("UPDATE iptv SET name=?, iframe_code=?, stream_url=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $iframe_code, $stream_url, $iptv_id);

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?success=updated");
        exit();
    } else {
        echo "❌ خطأ في التعديل: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>✏️ تعديل قناة IPTV</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-dark text-white">
<div class="container mt-4">
    <h2 class="text-center">✏️ تعديل قناة IPTV</h2>
    <form action="" method="POST">
        <div class="mb-3">
            <label>📌 اسم القناة:</label>
            <input type="text" name="name" class="form-control" value="<?= $iptv['name'] ?>" required>
        </div>
        <div class="mb-3">
            <label>🎥 كود Iframe:</label>
            <input type="text" name="iframe_code" class="form-control" value="<?= $iptv['iframe_code'] ?>">
        </div>
        <div class="mb-3">
            <label>🔗 رابط البث المباشر:</label>
            <input type="text" name="stream_url" class="form-control" value="<?= $iptv['stream_url'] ?>">
        </div>
        <button type="submit" class="btn btn-warning w-100">✅ حفظ التعديلات</button>
    </form>
</div>
</body>
</html>
