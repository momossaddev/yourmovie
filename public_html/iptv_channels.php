<?php include "header.php"; ?>

<?php
include "db.php";

$channels = $conn->query("SELECT * FROM iptv_channels ORDER BY id ASC");
$channels_list = [];

while ($row = $channels->fetch_assoc()) {
    $channels_list[] = $row;
}

header('Content-Type: application/json');
echo json_encode($channels_list);
?>
