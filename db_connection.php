<?php

$hostname = "localhost";
$dbname = "ideas";
$dbuser = "Hassan";       // استخدم root إذا لم تنشئ مستخدم Hassan
$dbuserpassword = "Hassan";

$dsn = "mysql:host=$hostname;dbname=$dbname;charset=utf8";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

try {
    $connection = new PDO($dsn, $dbuser, $dbuserpassword, $options);
    echo "تم تسجيل بقاعدة البيانات";
} catch (PDOException $e) {
    echo "  مبروك لديك خطاء بلاتصال";

    die("Database connection failed: " . $e->getMessage());
}
