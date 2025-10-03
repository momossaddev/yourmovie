<?php
include "db.php"; // الاتصال بقاعدة البيانات

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // حذف المسلسل من قاعدة البيانات
    $sql = "DELETE FROM series WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('تم حذف المسلسل بنجاح!'); window.location.href='series_list.php';</script>";
    } else {
        echo "<script>alert('خطأ في الحذف: " . $conn->error . "'); window.location.href='series_list.php';</script>";
    }
}
?>
