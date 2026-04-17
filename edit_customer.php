<?php
// edit_customer.php - تعديل بيانات العميل
require_once 'config.php';

$customerCode = $_GET['code'] ?? '';
$message = '';
$error = '';

// جلب بيانات العميل
$customer = getCustomerByCode($conn, $customerCode);

if (!$customer) {
    header('Location: customers.php');
    exit;
}

// معالجة تحديث البيانات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = clean($_POST['name']);
    $phone = clean($_POST['phone']);
    $address = clean($_POST['address']);
    $notes = clean($_POST['notes']);
    
    $update = $conn->prepare("UPDATE customers SET name = ?, phone = ?, address = ?, notes = ? WHERE code = ?");
    $update->bind_param("sssss", $name, $phone, $address, $notes, $customerCode);
    
    if ($update->execute()) {
        $message = "تم تحديث بيانات العميل بنجاح";
        // تحديث البيانات المعروضة
        $customer['name'] = $name;
        $customer['phone'] = $phone;
        $customer['address'] = $address;
        $customer['notes'] = $notes;
    } else {
        $error = "حدث خطأ أثناء التحديث";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات العميل - سنتر السيد الحسيسي</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * { font-family: 'Cairo', sans-serif; }
        body { background: #f0f2f5; padding: 40px 20px; }
        .form-container { max-width: 800px; margin: 0 auto; background: white; border-radius: 20px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .form-header { text-align: center; margin-bottom: 30px; }
        .form-header h2 { color: #4facfe; font-weight: 800; }
        .btn-save { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none; padding: 12px 40px; border-radius: 50px; font-weight: 600; }
        .customer-code-box { background: #f8f9fa; padding: 15px; border-radius: 10px; text-align: center; margin-bottom: 20px; border-right: 4px solid #4facfe; }
        .customer-code-box span { font-size: 1.2rem; font-weight: bold; color: #4facfe; }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h2><i class="fas fa-user-edit"></i> تعديل بيانات العميل</h2>
            <p class="text-muted">قم بتحديث معلومات العميل</p>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="customer-code-box">
            <i class="fas fa-barcode"></i> كود العميل: <span><?php echo $customer['code']; ?></span>
        </div>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">الاسم <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">رقم الهاتف</label>
                <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($customer['phone'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">العنوان</label>
                <input type="text" class="form-control" name="address" value="<?php echo htmlspecialchars($customer['address'] ?? ''); ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">ملاحظات</label>
                <textarea class="form-control" name="notes" rows="3"><?php echo htmlspecialchars($customer['notes'] ?? ''); ?></textarea>
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn-save"><i class="fas fa-save"></i> حفظ التغييرات</button>
                <a href="customers.php" class="btn btn-secondary">إدارة العملاء</a>
                <a href="unified_order_form.php?code=<?php echo $customer['code']; ?>&name=<?php echo urlencode($customer['name']); ?>&phone=<?php echo $customer['phone']; ?>" class="btn btn-primary">
                    <i class="fas fa-clipboard-list"></i> إنشاء طلب
                </a>
            </div>
        </form>
    </div>
</body>
</html>