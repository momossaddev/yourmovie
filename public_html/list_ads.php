<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// حذف إعلان
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    $conn->query("DELETE FROM ads WHERE id = $id");
    echo "<script>alert('✅ تم حذف الإعلان بنجاح!'); window.location='admin_dashboard.php';</script>";
}

// جلب جميع الإعلانات
$ads = $conn->query("SELECT * FROM ads");
?>

<div class="container">
    <h2 class="text-center">📢 إدارة الإعلانات</h2>
    
    <button class="btn btn-success mb-3" onclick="loadSection('add_ad.php')">➕ إضافة إعلان جديد</button>

    <table class="table table-dark table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>📜 النوع</th>
                <th>📌 الموضع</th>
                <th>🖼 الصورة</th>
                <th>🔗 الرابط</th>
                <th>⚙️ الحالة</th>
                <th>🗑 حذف</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($ad = $ads->fetch_assoc()): ?>
                <tr>
                    <td><?= $ad["id"] ?></td>
                    <td><?= $ad["type"] == "banner" ? "📜 بانر" : "💬 بوب أب" ?></td>
                    <td><?= ucfirst($ad["position"]) ?></td>
                    <td><?= $ad["type"] == "banner" ? "<img src='{$ad["image_url"]}' width='100'>" : "❌ لا يوجد" ?></td>
                    <td><a href="<?= $ad["link"] ?>" target="_blank">🔗 الرابط</a></td>
                    <td><?= $ad["status"] == "active" ? "✅ مفعل" : "❌ غير مفعل" ?></td>
                    <td><a href="?delete=<?= $ad["id"] ?>" class="btn btn-danger">🗑 حذف</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
