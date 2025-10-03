<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// التحقق من تحديد المسلسل أو البرنامج
$parent_id = isset($_GET['series_id']) ? intval($_GET['series_id']) : 0;
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>إدارة الحلقات</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background-color: #121212;
      color: white;
      direction: rtl;
      font-family: Arial, sans-serif;
      padding: 20px;
      text-align: right;
    }
    .form-select {
      background-color: #222;
      color: white;
      border: none;
    }
    .table {
      background-color: #222;
      color: white;
    }
    .table th, .table td {
      border: 1px solid #333;
      text-align: center;
    }
    .btn {
      margin: 2px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1 class="mb-4 text-center">إدارة الحلقات</h1>

    <!-- قائمة اختيار المسلسل أو البرنامج -->
    <form method="GET" action="list_episodes.php">
      <div class="mb-3">
        <label for="series_id" class="form-label">📺 اختر مسلسل أو برنامج:</label>
        <select name="series_id" id="series_id" class="form-select" required onchange="this.form.submit()">
          <option value="">-- اختر --</option>
          <?php
          // جلب قائمة المسلسلات والبرامج
          $query = $conn->query("SELECT id, title FROM series UNION SELECT id, title FROM programs ORDER BY title ASC");
          while ($s = $query->fetch_assoc()) {
              $selected = ($parent_id == $s['id']) ? "selected" : "";
              echo "<option value='{$s['id']}' $selected>{$s['title']}</option>";
          }
          ?>
        </select>
      </div>
    </form>

    <?php if ($parent_id > 0): 
      // جلب الحلقات الخاصة بالمحتوى المحدد
      $episodes_query = $conn->prepare("SELECT * FROM episodes WHERE series_id = ? ORDER BY episode_number ASC");
      $episodes_query->bind_param("i", $parent_id);
      $episodes_query->execute();
      $episodes = $episodes_query->get_result();
    ?>

      <h2 class="mt-4">🎞️ قائمة الحلقات</h2>
      <a href="add_episode.php?series_id=<?= $parent_id; ?>" class="btn btn-success mb-3">➕ إضافة حلقة جديدة</a>
      <?php if ($episodes->num_rows > 0): ?>
        <table class="table table-dark table-striped">
          <thead>
            <tr>
              <th>📌 رقم الحلقة</th>
              <th>🎬 اسم الحلقة</th>
              <th>📅 تاريخ الإضافة</th>
              <th>⚙️ التحكم</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($ep = $episodes->fetch_assoc()): ?>
              <tr>
                <td><?= $ep['episode_number']; ?></td>
                <td><?= $ep['title']; ?></td>
                <td><?= $ep['created_at']; ?></td>
                <td>
                  <a href="edit_episode.php?id=<?= $ep['id']; ?>" class="btn btn-warning btn-sm">✏️ تعديل</a>
                  <a href="delete.php?id=<?= $ep['id']; ?>&type=episodes" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟');">🗑 حذف</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p class="text-center text-warning">⚠️ لا توجد حلقات لهذا المحتوى.</p>
      <?php endif; ?>
    <?php endif; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
