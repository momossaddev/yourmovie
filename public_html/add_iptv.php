<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// إضافة قناة جديدة
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $category = $_POST["category"];
    $stream_url = $_POST["stream_url"];
    $iframe_code = $_POST["iframe_code"];

    $stmt = $conn->prepare("INSERT INTO iptv (name, category, stream_url, iframe_code) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $category, $stream_url, $iframe_code);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('✅ تم إضافة القناة بنجاح!'); window.location='admin_dashboard.php';</script>";
}
?>

<div class="container">
    <h2 class="text-center">➕ إضافة قناة IPTV جديدة</h2>
    <form method="post">
        <div class="mb-3">
            <label>📺 اسم القناة:</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>🎭 التصنيف:</label>
            <select name="category" class="form-control" required>
                <option value="رياضة">⚽ رياضة</option>
                <option value="أخبار">📰 أخبار</option>
                <option value="ترفيه">🎭 ترفيه</option>
                <option value="أطفال">🧒 أطفال</option>
                <option value="أخرى">📡 أخرى</option>
            </select>
        </div>
        <div class="mb-3">
            <label>🔗 رابط البث:</label>
            <input type="text" name="stream_url" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>📌 كود Iframe (اختياري):</label>
            <input type="text" name="iframe_code" class="form-control">
        </div>
        <button type="submit" class="btn btn-success w-100">✅ إضافة القناة</button>
    </form>
</div>
