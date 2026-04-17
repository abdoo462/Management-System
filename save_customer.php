<?php
// save_customer.php - إضافة عميل جديد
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
    
    // التحقق من عدم وجود الكود مكرر
    $check = $conn->query("SELECT id FROM customers WHERE code = '$customer_code'");
    
    if ($check && $check->num_rows > 0) {
        header("Location: unified_order_form.php?mode=add&error=" . urlencode("الكود موجود بالفعل!"));
        exit;
    }
    
    // إضافة العميل
    $join_date = date('Y-m-d');
    $sql = "INSERT INTO customers (
        code, name, phone, notes, join_date,
        num_garments, height_measure, shoulder_measure, sleeve_length, chest_width,
        neck_measure, hand_width, hem_width, cuff_length, joint_measure
    ) VALUES (
        '$customer_code', '$customer_name', '$phone', '$notes', '$join_date',
        $num_garments, $height, $shoulder, $sleeve_length, $chest_width,
        $neck, $hand_width, $hem_width, $cuff_length, $joint
    )";
    
    if ($conn->query($sql)) {
        header("Location: customers.php?success=" . urlencode("تم إضافة العميل بنجاح"));
    } else {
        header("Location: unified_order_form.php?mode=add&error=" . urlencode($conn->error));
    }
    exit;
}
?>