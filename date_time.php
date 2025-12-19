<?php
/*
========================================
File Name : date_time.php
Purpose   : استخدام دوال الوقت والتاريخ في PHP
========================================
*/

echo "التاريخ الحالي هو: ";
echo date("Y-m-d");
echo "<br>";

echo "الوقت الحالي هو: ";
echo date("H:i:s");
echo "<br><br>";

$start_date = strtotime("2025-01-01");
$end_date   = strtotime("2025-01-10");

$days = ($end_date - $start_date) / (60 * 60 * 24);

echo "عدد الأيام بين التاريخين هو: ";
echo $days;

