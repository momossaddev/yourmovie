<?php include "header.php"; ?>

<?php
include "db.php"; // الاتصال بقاعدة البيانات

// جلب جميع المسلسلات من قاعدة البيانات
$sql = "SELECT * FROM series ORDER BY id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>قائمة المسلسلات</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; direction: rtl; background: #121212; color: white; }
        table { width: 80%; margin: auto; background: #333; border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #555; }
        th { background: #ff9800; color: black; }
        tr:hover { background: #444; }
        img { width: 100px; border-radius: 5px; }
        .delete-btn { background: red; color: white; padding: 5px 10px; border: none; cursor: pointer; }
    </style>
</head>
<body>

<h2>قائمة المسلسلات</h2>

<table border="0">
    <tr>
        <th>رقم</th>
        <th>الصورة</th>
        <th>الاسم</th>
        <th>التصنيف</th>
        <th>السنة</th>
        <th>الحالة</th>
        <th>إجراءات</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td><img src='{$row['poster']}' alt='{$row['title']}'></td>
                <td>{$row['title']}</td>
                <td>{$row['genre']}</td>
                <td>{$row['release_year']}</td>
                <td>" . ($row['status'] == 'ongoing' ? 'مستمر' : 'مكتمل') . "</td>
                <td>
                    <a href='delete_series.php?id={$row['id']}' onclick='return confirm(\"هل أنت متأكد؟\")'>
                        <button class='delete-btn'>حذف</button>
                    </a>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>لا يوجد مسلسلات مضافة</td></tr>";
    }
    ?>

</table>

</body>
</html>
