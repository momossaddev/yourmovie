<?php include "header.php"; ?>

<?php
include "db.php";
session_start();
if (!isset($_SESSION["admin"])) { header("Location: login.php"); exit(); }

$sql = "SELECT * FROM movies ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>قائمة الأفلام</title>
</head>
<body>
<h2>📽️ قائمة الأفلام 📽️</h2>

<table border="1">
    <tr>
        <th>رقم</th>
        <th>الصورة</th>
        <th>الاسم</th>
        <th>التصنيف</th>
        <th>السنة</th>
        <th>إجراءات</th>
    </tr>

    <?php
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td><img src='{$row['poster']}' width='100'></td>
            <td>{$row['title']}</td>
            <td>{$row['genre']}</td>
            <td>{$row['release_year']}</td>
            <td>
                <a href='delete_movie.php?id={$row['id']}'>🗑️ حذف</a>
            </td>
        </tr>";
    }
    ?>
</table>

</body>
</html>
