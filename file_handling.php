<?php
/*
========================================
File Name : file_handling.php
Purpose   : إنشاء ملف، الكتابة فيه، ثم قراءته
========================================
*/

$filename = "info.txt";

$file = fopen($filename, "w");
fwrite($file, "هذا الملف تم إنشاؤه باستخدام PHP");
fclose($file);

$file = fopen($filename, "r");
$content = fread($file, filesize($filename));
fclose($file);

echo "محتوى الملف هو:<br>";
echo $content;

