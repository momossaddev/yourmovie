<?php
include "db.php";

if (isset($_GET['id']) && isset($_GET['type'])) {
    $id = intval($_GET['id']);
    $type = $_GET['type'];

    $allowed_types = ['series', 'movies', 'programs'];
    if (!in_array($type, $allowed_types)) {
        die("❌ نوع غير صالح: $type");
    }

    // تنفيذ الحذف
    $stmt = $conn->prepare("DELETE FROM $type WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "✅ تم الحذف بنجاح.";
    } else {
        echo "❌ فشل في الحذف: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "❌ طلب غير صحيح.";
}
?>
