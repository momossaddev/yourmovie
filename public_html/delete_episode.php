<?php
include "db.php"; // الاتصال بقاعدة البيانات

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // حذف الحلقة من قاعدة البيانات
    $sql = "DELETE FROM episodes WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('تم حذف الحلقة بنجاح!'); window.location.href='episodes_list.php';</script>";
    } else {
        echo "<script>alert('خطأ في الحذف: " . $conn->error . "'); window.location.href='episodes_list.php';</script>";
    }
}
?>
