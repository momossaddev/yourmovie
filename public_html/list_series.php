<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>إدارة المسلسلات</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container mt-4">
    <h1 class="text-center">إدارة المسلسلات</h1>
    <a href="add_content.php" class="btn btn-success mb-3">➕ إضافة مسلسل</a>
    <table class="table table-dark table-striped">
      <thead>
        <tr>
          <th>الاسم</th>
          <th>تحكم</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("SELECT id, title FROM series ORDER BY title ASC");
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['title']}</td>
                  <td>
                    <a href='edit_series.php?id={$row['id']}' class='btn btn-warning btn-sm'>تعديل</a>
                    <a href='delete.php?id={$row['id']}&type=series' class='btn btn-danger btn-sm' onclick='return confirm(\"هل أنت متأكد؟\");'>حذف</a>
                  </td>
                </tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
