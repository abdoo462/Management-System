<?php
// save_customer_edit.php - تعديل بيانات العميل
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // بيانات العميل
    $customer_code = $_POST['customer_code'] ?? '';
    $customer_name = $_POST['customer_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    // المقاسات
    $num_garments = intval($_POST['num_garments'] ?? 0);
    $height = floatval($_POST['height'] ?? 0);
    $shoulder = floatval($_POST['shoulder'] ?? 0);
    $sleeve_length = floatval($_POST['sleeve_length'] ?? 0);
    $chest_width = floatval($_POST['chest_width'] ?? 0);
    $neck = floatval($_POST['neck'] ?? 0);
    $hand_width = floatval($_POST['hand_width'] ?? 0);
    $hem_width = floatval($_POST['hem_width'] ?? 0);
    $cuff_length = floatval($_POST['cuff_length'] ?? 0);
    $joint = floatval($_POST['joint'] ?? 0);
    
    // تنظيف البيانات
    $customer_code = $conn->real_escape_string($customer_code);
    $customer_name = $conn->real_escape_string($customer_name);
    $phone = $conn->real_escape_string($phone);
    $notes = $conn->real_escape_string($notes);
    
    // تحديث العميل
    $sql = "UPDATE customers SET 
            name = '$customer_name',
            phone = '$phone',
            notes = '$notes',
            num_garments = $num_garments,
            height_measure = $height,
            shoulder_measure = $shoulder,
            sleeve_length = $sleeve_length,
            chest_width = $chest_width,
            neck_measure = $neck,
            hand_width = $hand_width,
            hem_width = $hem_width,
            cuff_length = $cuff_length,
            joint_measure = $joint
            WHERE code = '$customer_code'";
    
    if ($conn->query($sql)) {
        header("Location: customers.php?success=" . urlencode("تم تحديث بيانات العميل بنجاح"));
    } else {
        header("Location: customers.php?error=" . urlencode("حدث خطأ أثناء التحديث: " . $conn->error));
    }
    exit;
}
?>