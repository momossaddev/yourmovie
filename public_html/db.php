<?php
$host = "localhost"; // هوستنجر يستخدم localhost
$dbname = "*********"; // ضع هنا اسم قاعدة البيانات
$username = "*********"; // ضع اسم المستخدم
$password = "********"; // ضع كلمة المرور

$conn = new mysqli($host, $username, $password, $dbname);

// فحص الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// دعم اللغة العربية
$conn->set_charset("utf8mb4");
?>
