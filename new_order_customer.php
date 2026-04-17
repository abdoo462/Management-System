<?php
// new_order.php - إنشاء طلب لعميل موجود
require_once 'config.php';

// جلب بيانات العميل من الرابط
$customer_code = $_GET['code'] ?? '';

// إذا لم يتم إرسال الكود، ارجع لصفحة العملاء
if (empty($customer_code)) {
    header('Location: customers.php');
    exit;
}

// جلب بيانات العميل من قاعدة البيانات
$customerData = getCustomerByCode($conn, $customer_code);

if (!$customerData) {
    header('Location: customers.php?error=' . urlencode('العميل غير موجود'));
    exit;
}

// استخراج بيانات العميل
$customer_name = $customerData['name'];
$customer_phone = $customerData['phone'] ?? '';

// جلب المقاسات من قاعدة البيانات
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

// توليد كود طلب تلقائي
$orderCode = 'ORD-' . date('YmdHis') . '-' . rand(10, 99);
$todayDate = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء طلب جديد - سنتر السيد الحسيسي</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * { font-family: 'Cairo', sans-serif; }
        body { background: #f0f2f5; padding: 30px 20px; }
        .form-container { max-width: 1400px; margin: 0 auto; background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .form-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 30px; }
        .form-header h2 { margin: 0; font-weight: 700; }
        .form-body { padding: 30px; }
        .section-title { background: #f8f9fa; padding: 10px 15px; border-radius: 10px; margin-bottom: 20px; color: #667eea; font-weight: 700; border-right: 4px solid #667eea; }
        .form-label { font-weight: 600; color: #2d3748; margin-bottom: 5px; }
        .form-control, .form-select { border-radius: 10px; border: 1px solid #e2e8f0; padding: 10px 15px; }
        .measurement-input { background: #fef3c7; border-color: #fbbf24; }
        .btn-submit { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 12px 40px; border-radius: 50px; font-weight: 600; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4); }
        .radio-group-inline { display: flex; gap: 20px; flex-wrap: wrap; }
        .financial-box { background: #f8f9fa; border-radius: 15px; padding: 20px; }
        .customer-info-box { background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%); padding: 20px; border-radius: 15px; margin-bottom: 20px; border: 2px solid #667eea; }
        hr { margin: 25px 0; }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h2><i class="fas fa-clipboard-list"></i> إنشاء طلب جديد</h2>
            <p>أدخل بيانات الطلب للعميل: <strong><?php echo htmlspecialchars($customer_name); ?></strong> (<?php echo htmlspecialchars($customer_code); ?>)</p>
        </div>
        
        <div class="form-body">
            <form action="save_order.php" method="POST">
                <input type="hidden" name="customer_code" value="<?php echo htmlspecialchars($customer_code); ?>">
                <input type="hidden" name="customer_name" value="<?php echo htmlspecialchars($customer_name); ?>">
                <input type="hidden" name="phone" value="<?php echo htmlspecialchars($customer_phone); ?>">
                
                <!-- بيانات العميل (عرض فقط) -->
                <div class="customer-info-box">
                    <h5><i class="fas fa-user-circle"></i> بيانات العميل</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <strong>الكود:</strong> <?php echo htmlspecialchars($customer_code); ?>
                        </div>
                        <div class="col-md-4">
                            <strong>الاسم:</strong> <?php echo htmlspecialchars($customer_name); ?>
                        </div>
                        <div class="col-md-4">
                            <strong>الهاتف:</strong> <?php echo htmlspecialchars($customer_phone); ?>
                        </div>
                    </div>
                </div>
                
                <!-- بيانات الطلب -->
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">كود الطلب</label>
                        <input type="text" class="form-control" name="order_code" value="<?php echo $orderCode; ?>" readonly style="background:#e2e8f0; font-weight:bold;">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">تاريخ الطلب</label>
                        <input type="text" class="form-control" name="order_date" value="<?php echo $todayDate; ?>" readonly style="background:#e2e8f0;">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">تاريخ التسليم</label>
                        <input type="text" class="form-control datepicker" name="delivery_date" placeholder="اختر تاريخ التسليم">
                    </div>
                </div>
                
                <hr>
                
                <!-- المقاسات (تظهر تلقائياً من بيانات العميل) -->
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
                
                <!-- نوع الإغلاق -->
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="section-title"><i class="fas fa-zipper"></i> نوع الإغلاق</div>
                        <div class="radio-group-inline">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="closure_type" value="suspend" checked>
                                <label>سوسته</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="closure_type" value="capsule">
                                <label>كبسوله</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="closure_type" value="buttons">
                                <label>أزرار</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="section-title"><i class="fas fa-tshirt"></i> نوع الرقبة</div>
                        <div class="radio-group-inline">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="neck_type" value="fitness" checked>
                                <label>لياقه</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="neck_type" value="half_fitness">
                                <label>نص لياقه</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- تحت الرقبة -->
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="section-title"><i class="fas fa-layer-group"></i> تحت الرقبة</div>
                        <div class="radio-group-inline">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="under_neck" value="round" checked>
                                <label>دورات</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="under_neck" value="square">
                                <label>مربع</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="under_neck" value="bevel">
                                <label>مشطوف</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <!-- المالية -->
                <div class="section-title"><i class="fas fa-coins"></i> المالية</div>
                <div class="financial-box">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">الإجمالي</label>
                            <input type="number" class="form-control" name="total_amount" id="totalAmount" value="0" step="0.01" oninput="calculateRemaining()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">المدفوع</label>
                            <input type="number" class="form-control" name="paid" id="paidAmount" value="0" step="0.01" oninput="calculateRemaining()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">المتبقي</label>
                            <input type="number" class="form-control" name="remaining" id="remainingAmount" value="0" step="0.01" readonly style="background:#e2e8f0; font-weight:bold;">
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <!-- حالة العمل -->
                <div class="section-title"><i class="fas fa-tasks"></i> حالة العمل</div>
                <div class="radio-group-inline">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="work_status" value="pending" checked>
                        <label>لم يبدأ</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="work_status" value="started">
                        <label>تم بدأ العمل</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="work_status" value="completed">
                        <label>تم الانتهاء من العمل</label>
                    </div>
                </div>
                
                <!-- ملاحظات -->
                <div class="section-title mt-3"><i class="fas fa-sticky-note"></i> ملاحظات إضافية</div>
                <textarea class="form-control" name="notes" rows="3" placeholder="أدخل أي ملاحظات إضافية..."></textarea>
                
                <hr>
                
                <div class="text-center">
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> حفظ الطلب</button>
                    <a href="customers.php" class="btn btn-secondary">إدارة العملاء</a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr(".datepicker", { dateFormat: "Y-m-d", locale: "ar" });
        
        function calculateRemaining() {
            const total = parseFloat(document.getElementById('totalAmount').value) || 0;
            const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
            const remaining = total - paid;
            document.getElementById('remainingAmount').value = remaining.toFixed(2);
        }
    </script>
</body>
</html>