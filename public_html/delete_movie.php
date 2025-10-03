<?php
include "db.php";
session_start();
if (!isset($_SESSION["admin"])) { header("Location: login.php"); exit(); }

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM movies WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('تم حذف الفيلم بنجاح!'); window.location.href='movies_list.php';</script>";
    } else {
        echo "<script>alert('خطأ في الحذف: " . $conn->error . "'); window.location.href='movies_list.php';</script>";
    }
}
?>
