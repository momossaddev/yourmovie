<?php
include "db.php";
if (isset($_GET['q'])) {
    $query = $conn->real_escape_string($_GET['q']);
    $results = $conn->query("
        SELECT 'series' AS type, id, title FROM series WHERE title LIKE '%$query%'
        UNION 
        SELECT 'movies' AS type, id, title FROM movies WHERE title LIKE '%$query%'
        UNION 
        SELECT 'programs' AS type, id, title FROM programs WHERE title LIKE '%$query%'
    ");
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>نتائج البحث</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h2>نتائج البحث عن "<?= htmlspecialchars($query) ?>"</h2>
    <?php if ($results->num_rows > 0): ?>
        <ul>
            <?php while ($row = $results->fetch_assoc()): ?>
                <li>
                    <a href="<?= $row['type'] ?>_details.php?id=<?= $row['id'] ?>">
                        <?= $row['title'] ?>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>لم يتم العثور على نتائج.</p>
    <?php endif; ?>
</div>
</body>
</html>
