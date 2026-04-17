<?php
// unified_order_form.php - إضافة/تعديل عميل
require_once 'config.php';

// تحديد الوضع (add أو edit)
$mode = $_GET['mode'] ?? 'add';
$isEditMode = ($mode == 'edit');

// إذا كان تعديل، جلب بيانات العميل
$customerCode = '';
$customerName = '';
$customerPhone = '';
$customerNotes = '';
$num_garments = 0;
$height = 0;
$shoulder = 0;
$sleeve_length = 0;
$chest_width = 0;
$neck = 0;
$hand_width = 0;
$hem_width = 0;
$cuff_length = 0;
$joint = 0;

if ($isEditMode && isset($_GET['code'])) {
    $customerCode = $_GET['code'];
    $customerData = getCustomerByCode($conn, $customerCode);
    if ($customerData) {
        $customerName = $customerData['name'];
        $customerPhone = $customerData['phone'] ?? '';
        $customerNotes = $customerData['notes'] ?? '';
        $num_garments = $customerData['num_garments'] ?? 0;
        $height = $customerData['height_measure'] ?? 0;
        $shoulder = $customerData['shoulder_measure'] ?? 0;
        $sleeve_length = $customerData['sleeve_length'] ?? 0;
        $chest_width = $customerData['chest_width'] ?? 0;
        $neck = $customerData['neck_measure'] ?? 0;
        $hand_width = $customerData['hand_width'] ?? 0;
        $hem_width = $customerData['hem_width'] ?? 0;
        $cuff_length = $customerData['cuff_length'] ?? 0;
        $joint = $customerData['joint_measure'] ?? 0;
    }
} else {
    // توليد كود عميل تلقائي للإضافة الجديدة
    $customerCode = generateCustomerCode($conn);
}

// عنوان الصفحة
if ($isEditMode) {
    $pageTitle = "تعديل بيانات العميل";
    $pageIcon = "fa-user-edit";
    $headerColor = "linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)";
    $submitText = "تحديث البيانات";
    $formAction = "save_customer_edit.php";
} else {
    $pageTitle = "إضافة عميل جديد";
    $pageIcon = "fa-user-plus";
    $headerColor = "linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)";
    $submitText = "إضافة العميل";
    $formAction = "save_customer.php";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - سنتر السيد الحسيسي</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * { font-family: 'Cairo', sans-serif; }
        body { background: #f0f2f5; padding: 30px 20px; }
        .form-container { max-width: 1000px; margin: 0 auto; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .form-header { background: <?php echo $headerColor; ?>; color: white; padding: 20px 30px; }
        .form-header h2 { margin: 0; font-weight: 700; }
        .form-body { padding: 30px; }
        .section-title { background: #f8f9fa; padding: 10px 15px; border-radius: 10px; margin-bottom: 20px; color: <?php echo $isEditMode ? '#4facfe' : '#43e97b'; ?>; font-weight: 700; border-right: 4px solid <?php echo $isEditMode ? '#4facfe' : '#43e97b'; ?>; }
        .form-label { font-weight: 600; color: #2d3748; margin-bottom: 5px; }
        .form-control { border-radius: 10px; border: 1px solid #e2e8f0; padding: 10px 15px; }
        .form-control:focus { border-color: <?php echo $isEditMode ? '#4facfe' : '#43e97b'; ?>; }
        .measurement-input { background: #fef3c7; border-color: #fbbf24; }
        .btn-submit { background: <?php echo $headerColor; ?>; color: white; border: none; padding: 12px 40px; border-radius: 50px; font-weight: 600; }
        .btn-submit:hover { transform: translateY(-2px); }
        .customer-code-box { background: #e8f0fe; padding: 15px; border-radius: 10px; text-align: center; margin-bottom: 20px; border-right: 4px solid <?php echo $isEditMode ? '#4facfe' : '#43e97b'; ?>; }
        .customer-code-box span { font-size: 1.2rem; font-weight: bold; color: <?php echo $isEditMode ? '#4facfe' : '#43e97b'; ?>; }
        hr { margin: 25px 0; }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h2><i class="fas <?php echo $pageIcon; ?>"></i> <?php echo $pageTitle; ?></h2>
            <p><?php echo $isEditMode ? 'قم بتعديل بيانات العميل والمقاسات' : 'أدخل بيانات العميل والمقاسات'; ?></p>
        </div>
        
        <div class="form-body">
            <form action="<?php echo $formAction; ?>" method="POST">
                
                <!-- كود العميل -->
                <div class="customer-code-box">
                    <i class="fas fa-barcode"></i> كود العميل: <span><?php echo $customerCode; ?></span>
                    <input type="hidden" name="customer_code" value="<?php echo $customerCode; ?>">
                    <?php if(!$isEditMode): ?>
                        <small class="d-block text-muted mt-1">يتولد تلقائياً - C-001, C-002, ...</small>
                    <?php else: ?>
                        <small class="d-block text-muted mt-1">الكود غير قابل للتعديل</small>
                    <?php endif; ?>
                </div>
                
                <!-- بيانات العميل -->
                <div class="section-title"><i class="fas fa-user"></i> بيانات العميل</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">الاسم <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="customer_name" value="<?php echo htmlspecialchars($customerName); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">رقم الهاتف</label>
                        <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($customerPhone); ?>">
                    </div>
                </div>
                
                <hr>
                
                <!-- المقاسات -->
                <div class="section-title"><i class="fas fa-ruler"></i> المقاسات (سم)</div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">عدد الأتواب</label>
                        <input type="number" class="form-control measurement-input" name="num_garments" value="<?php echo $num_garments; ?>" step="1">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الطول</label>
                        <input type="number" class="form-control measurement-input" name="height" value="<?php echo $height; ?>" step="0.5">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الكتف</label>
                        <input type="number" class="form-control measurement-input" name="shoulder" value="<?php echo $shoulder; ?>" step="0.5">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">طول الكم</label>
                        <input type="number" class="form-control measurement-input" name="sleeve_length" value="<?php echo $sleeve_length; ?>" step="0.5">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">وسع الصدر</label>
                        <input type="number" class="form-control measurement-input" name="chest_width" value="<?php echo $chest_width; ?>" step="0.5">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الرقبة</label>
                        <input type="number" class="form-control measurement-input" name="neck" value="<?php echo $neck; ?>" step="0.5">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">وسع اليد</label>
                        <input type="number" class="form-control measurement-input" name="hand_width" value="<?php echo $hand_width; ?>" step="0.5">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">وسع الديل</label>
                        <input type="number" class="form-control measurement-input" name="hem_width" value="<?php echo $hem_width; ?>" step="0.5">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">طول الكبك</label>
                        <input type="number" class="form-control measurement-input" name="cuff_length" value="<?php echo $cuff_length; ?>" step="0.5">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">المفصل</label>
                        <input type="number" class="form-control measurement-input" name="joint" value="<?php echo $joint; ?>" step="0.5">
                    </div>
                </div>
                
                <hr>
                
                <!-- ملاحظات -->
                <div class="section-title"><i class="fas fa-sticky-note"></i> ملاحظات إضافية</div>
                <textarea class="form-control" name="notes" rows="3" placeholder="أدخل أي ملاحظات إضافية عن العميل..."><?php echo htmlspecialchars($customerNotes); ?></textarea>
                
                <hr>
                
                <div class="text-center">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> <?php echo $submitText; ?>
                    </button>
                    <a href="customers.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> إدارة العملاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>