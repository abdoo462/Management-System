<?php
$db_host = 'localhost';
$db_user = 'elhesesy_user';
$db_pass = 'Aa01016507762';
$db_name = 'u280492839_elhesesy';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

echo "تم الاتصال بنجاح";
?>