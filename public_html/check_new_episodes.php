<?php
include "db.php";

$series_id = intval($_GET['series_id']);
$latest_episode = intval($_GET['latest']);

// ✅ التحقق من أحدث حلقة تم إضافتها
$new_episode_query = $conn->query("SELECT * FROM episodes WHERE series_id = $series_id AND episode_number > $latest_episode ORDER BY episode_number ASC LIMIT 1");

if ($new_episode_query->num_rows > 0) {
    $new_episode = $new_episode_query->fetch_assoc();
    echo "الحلقة " . $new_episode['episode_number'];
} else {
    echo "no_new";
}
?>
