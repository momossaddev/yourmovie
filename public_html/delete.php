<?php
include "db.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['id']) || !isset($_GET['type'])) {
    die("❌ بيانات غير صحيحة!");
}

$id = intval($_GET['id']);
$type = $_GET['type'];

$tables = ['series', 'movies', 'programs', 'episodes', 'iptv'];
if (!in_array($type, $tables)) {
    die("❌ نوع غير صالح!");
}

$conn->query("DELETE FROM $type WHERE id = $id");

echo "<script>alert('✅ تم الحذف بنجاح!'); window.history.back();</script>";
?>
