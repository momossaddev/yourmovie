<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// حذف قناة IPTV
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    $conn->query("DELETE FROM iptv WHERE id = $id");
    echo "<script>alert('✅ تم حذف القناة بنجاح!'); window.location='admin_dashboard.php';</script>";
}

// جلب جميع القنوات
$iptv_channels = $conn->query("SELECT * FROM iptv");
?>

<div class="container">
    <h2 class="text-center">📡 إدارة قنوات IPTV</h2>
    
    <button class="btn btn-success mb-3" onclick="loadSection('add_iptv.php')">➕ إضافة قناة جديدة</button>

    <table class="table table-dark table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>📺 اسم القناة</th>
                <th>🎭 التصنيف</th>
                <th>🔗 رابط البث</th>
                <th>📺 مشاهدة</th>
                <th>🗑 حذف</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($channel = $iptv_channels->fetch_assoc()): ?>
                <tr>
                    <td><?= $channel["id"] ?></td>
                    <td><?= $channel["name"] ?></td>
                    <td><?= $channel["category"] ?></td>
                    <td><a href="<?= $channel["stream_url"] ?>" target="_blank">🔗 رابط البث</a></td>
                    <td><a href="iptv_details.php?id=<?= $channel["id"] ?>" class="btn btn-info">📺 مشاهدة</a></td>
                    <td><a href="?delete=<?= $channel["id"] ?>" class="btn btn-danger">🗑 حذف</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
