<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// إضافة إعلان جديد
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST["type"];
    $position = $_POST["position"];
    $image_url = $_POST["image_url"] ?? null;
    $link = $_POST["link"];
    $status = $_POST["status"];
    $popup_code = $_POST["popup_code"] ?? null;

    $stmt = $conn->prepare("INSERT INTO ads (type, position, image_url, link, status, popup_code) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $type, $position, $image_url, $link, $status, $popup_code);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('✅ تم إضافة الإعلان بنجاح!'); window.location='admin_dashboard.php';</script>";
}
?>

<div class="container">
    <h2 class="text-center">➕ إضافة إعلان جديد</h2>
    <form method="post">
        <div class="mb-3">
            <label>📢 نوع الإعلان:</label>
            <select name="type" class="form-control" required onchange="toggleAdFields()">
                <option value="banner">📜 بانر</option>
                <option value="popup">💬 بوب أب</option>
            </select>
        </div>
        <div class="mb-3">
            <label>📌 الموضع:</label>
            <select name="position" class="form-control" required>
                <option value="header">🏠 الهيدر</option>
                <option value="sidebar">📌 السايدبار</option>
                <option value="footer">🔽 الفوتر</option>
            </select>
        </div>
        <div id="banner_fields">
            <div class="mb-3">
                <label>🖼 رابط صورة الإعلان:</label>
                <input type="text" name="image_url" class="form-control">
            </div>
        </div>
        <div class="mb-3">
            <label>🔗 رابط الوجهة عند النقر:</label>
            <input type="text" name="link" class="form-control" required>
        </div>
        <div class="mb-3" id="popup_code_field" style="display: none;">
            <label>📜 كود إعلان البوب أب:</label>
            <textarea name="popup_code" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>⚙️ الحالة:</label>
            <select name="status" class="form-control">
                <option value="active">✅ مفعل</option>
                <option value="inactive">❌ غير مفعل</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success w-100">✅ إضافة الإعلان</button>
    </form>
</div>

<script>
function toggleAdFields() {
    var type = document.querySelector('select[name="type"]').value;
    document.getElementById("banner_fields").style.display = type === "banner" ? "block" : "none";
    document.getElementById("popup_code_field").style.display = type === "popup" ? "block" : "none";
}
</script>
