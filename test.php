<?php
$db_host = 'localhost';
$db_user = 'elhesesy_user';
$db_pass = 'Aa01016507762';
$db_name = 'u280492839_elhesesy';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("فشل: " . mysqli_connect_error());
}

echo "نجاح: تم الاتصال بقاعدة البيانات";
mysqli_close($conn);
?>