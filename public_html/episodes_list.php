<?php include "header.php"; ?>

<?php
include "db.php"; // الاتصال بقاعدة البيانات

// جلب جميع الحلقات مع تفاصيل المسلسل
$sql = "SELECT episodes.id, episodes.title, episodes.episode_number, episodes.video_url, series.title AS series_title
        FROM episodes
        JOIN series ON episodes.series_id = series.id
        ORDER BY series.title, episodes.episode_number ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>قائمة الحلقات</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; direction: rtl; background: #121212; color: white; }
        table { width: 80%; margin: auto; background: #333; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #555; }
        th { background: #ff9800; color: black; }
        tr:hover { background: #444; }
        .delete-btn { background: red; color: white; padding: 5px 10px; border: none; cursor: pointer; }
    </style>
</head>
<body>

<h2>قائمة الحلقات</h2>

<table border="0">
    <tr>
        <th>اسم المسلسل</th>
        <th>رقم الحلقة</th>
        <th>عنوان الحلقة</th>
        <th>رابط الفيديو</th>
        <th>إجراءات</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['series_title']}</td>
                <td>{$row['episode_number']}</td>
                <td>{$row['title']}</td>
                <td><a href='{$row['video_url']}' target='_blank'>مشاهدة</a></td>
                <td>
                    <a href='delete_episode.php?id={$row['id']}' onclick='return confirm(\"هل أنت متأكد؟\")'>
                        <button class='delete-btn'>حذف</button>
                    </a>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>لا توجد حلقات مضافة</td></tr>";
    }
    ?>

</table>

</body>
</html>
