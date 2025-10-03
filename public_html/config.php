<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// استدعاء ملف الاتصال بقاعدة البيانات
include 'db.php';

// إعدادات عامة للموقع
$site_name = "موقع الأفلام والمسلسلات"; 
$base_url = "https://example.com/"; 

// روابط السوشيال ميديا
$social_links = [
    "facebook" => "https://facebook.com/",
    "twitter" => "https://twitter.com/",
    "instagram" => "https://instagram.com/"
];

// الإعدادات الأخرى يمكن إضافتها هنا
?>
