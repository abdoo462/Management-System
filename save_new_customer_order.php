<?php
// save_new_customer_order.php - حفظ عميل جديد وطلب
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // بيانات العميل
    $customer_code = $_POST['customer_code'] ?? '';
    $customer_name = $_POST['customer_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    
    // بيانات الطلب
    $order_code = $_POST['order_code'] ?? '';
    $order_date = $_POST['order_date'] ?? date('Y-m-d');
    $delivery_date = !empty($_POST['delivery_date']) ? $_POST['delivery_date'] : null;
    
    // القياسات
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
    
    // الخيارات
    $closure_type = $_POST['closure_type'] ?? 'suspend';
    $neck_type = $_POST['neck_type'] ?? 'fitness';
    $under_neck = $_POST['under_neck'] ?? 'round';
    
    // المالية
    $total_amount = floatval($_POST['total_amount'] ?? 0);
    $paid = floatval($_POST['paid'] ?? 0);
    $remaining = $total_amount - $paid;
    
    $work_status = $_POST['work_status'] ?? 'pending';
    $notes = $_POST['notes'] ?? '';
    
    // تنظيف البيانات
    $customer_code = $conn->real_escape_string($customer_code);
    $customer_name = $conn->real_escape_string($customer_name);
    $phone = $conn->real_escape_string($phone);
    $order_code = $conn->real_escape_string($order_code);
    $delivery_date_sql = $delivery_date ? "'$delivery_date'" : "NULL";
    $closure_type = $conn->real_escape_string($closure_type);
    $neck_type = $conn->real_escape_string($neck_type);
    $under_neck = $conn->real_escape_string($under_neck);
    $notes = $conn->real_escape_string($notes);
    
    $conn->begin_transaction();
    
    try {
        // إضافة العميل
        $join_date = date('Y-m-d');
        $sql_customer = "INSERT INTO customers (code, name, phone, join_date, num_garments, height_measure, shoulder_measure, sleeve_length, chest_width, neck_measure, hand_width, hem_width, cuff_length, joint_measure) 
                         VALUES ('$customer_code', '$customer_name', '$phone', '$join_date', $num_garments, $height, $shoulder, $sleeve_length, $chest_width, $neck, $hand_width, $hem_width, $cuff_length, $joint)";
        
        if (!$conn->query($sql_customer)) {
            throw new Exception("خطأ في إضافة العميل: " . $conn->error);
        }
        
        // إضافة الطلب
        $sql_order = "INSERT INTO orders (
            order_code, customer_code, customer_name, order_date, delivery_date,
            num_garments, height_measure, shoulder_measure, sleeve_length, chest_width,
            neck_measure, hand_width, hem_width, cuff_length, joint_measure,
            closure_type, neck_type, under_neck, total_amount, paid, remaining,
            work_status, notes
        ) VALUES (
            '$order_code', '$customer_code', '$customer_name', '$order_date', $delivery_date_sql,
            $num_garments, $height, $shoulder, $sleeve_length, $chest_width,
            $neck, $hand_width, $hem_width, $cuff_length, $joint,
            '$closure_type', '$neck_type', '$under_neck', $total_amount, $paid, $remaining,
            '$work_status', '$notes'
        )";
        
        if (!$conn->query($sql_order)) {
            throw new Exception("خطأ في إضافة الطلب: " . $conn->error);
        }
        // تحديث عدد الطلبات للعميل
        $conn->query("UPDATE customers SET orders_count = orders_count + 1 WHERE code = '$customer_code'");
        $conn->commit();
        
        // عرض رسالة نجاح مع توجيه مباشر
        ?>
        <!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>تم الحفظ</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <style>
                body { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
            </style>
        </head>
        <body>
            <div class="text-center">
                <div class="spinner-border text-white" role="status"></div>
                <p class="text-white mt-2">جاري التوجيه إلى صفحة الطلبات...</p>
            </div>
            <script>
                Swal.fire({
                    title: "تم الحفظ!",
                    html: "تم إضافة العميل والطلب بنجاح<br><strong>كود العميل: <?php echo $customer_code; ?></strong><br><strong>رقم الطلب: <?php echo $order_code; ?></strong>",
                    icon: "success",
                    confirmButtonText: "عرض الطلبات",
                    timer: 3000,
                    timerProgressBar: true
                }).then(() => {
                    window.location.href = "orders_list.php";
                });
                
                // تأكيد إضافي للتوجيه بعد 3 ثواني
                setTimeout(function() {
                    window.location.href = "orders_list.php";
                }, 3500);
            </script>
        </body>
        </html>
        <?php
        
    } catch (Exception $e) {
        $conn->rollback();
        ?>
        <!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>خطأ</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <style>
                body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
            </style>
        </head>
        <body>
            <script>
                Swal.fire({
                    title: "خطأ!",
                    text: "<?php echo addslashes($e->getMessage()); ?>",
                    icon: "error",
                    confirmButtonText: "حاول مرة أخرى"
                }).then(() => {
                    window.history.back();
                });
            </script>
        </body>
        </html>
        <?php
    }
}
?>