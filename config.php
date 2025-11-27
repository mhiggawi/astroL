<?php
// config.php

// **بيانات الاتصال بقاعدة بيانات MySQL الخاصة بك**
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'u747253029_astro_hijjawi');
define('DB_PASSWORD', 'Hijjawi@1300**@');
define('DB_NAME', 'u747253029_astro');

// محاولة الاتصال بقاعدة البيانات باستخدام MySQLi
$link = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// التحقق من الاتصال
if ($link->connect_error) {
    // في حال فشل الاتصال، يتم إيقاف البرنامج وعرض رسالة الخطأ
    die("فشل الاتصال: " . $link->connect_error);
}

// لضمان عرض المحتوى العربي بشكل صحيح في قاعدة البيانات
$link->set_charset("utf8mb4");

// الآن، متغير الاتصال $link جاهز للاستخدام في ملفات PHP الأخرى
?>
