<?php
// new_order_new_customer.php - إضافة عميل جديد وإنشاء طلب
require_once 'config.php';

$customerCode = generateCustomerCode($conn);
$orderCode = 'ORD-' . date('YmdHis') . '-' . rand(10, 99);
$todayDate = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة عميل وطلب - سنتر السيد الحسيسي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        * { font-family: 'Cairo', sans-serif; }
        body { background: #f0f2f5; padding: 30px 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; border-radius: 20px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; padding: 20px; border-radius: 15px; margin-bottom: 25px; }
        .section-title { background: #f8f9fa; padding: 10px 15px; border-radius: 10px; margin-bottom: 20px; color: #43e97b; font-weight: 700; border-right: 4px solid #43e97b; }
        .measurement-input { background: #fef3c7; border-color: #fbbf24; }
        .btn-submit { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border: none; padding: 12px 40px; border-radius: 50px; font-weight: 600; }
        .customer-code-box { background: #e8f0fe; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center; }
        hr { margin: 25px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-user-plus"></i> إضافة عميل جديد وإنشاء طلب</h2>
            <p>أدخل بيانات العميل الجديد والطلب</p>
        </div>
        
        <form action="save_new_customer_order.php" method="POST">
            <div class="customer-code-box">
                <i class="fas fa-barcode"></i> كود العميل: <strong><?php echo $customerCode; ?></strong>
                <input type="hidden" name="customer_code" value="<?php echo $customerCode; ?>">
            </div>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label>الاسم <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="customer_name" required>
                </div>
                <div class="col-md-6">
                    <label>رقم الهاتف</label>
                    <input type="tel" class="form-control" name="phone">
                </div>
            </div>
            
            <hr>
            
            <div class="row g-3">
                <div class="col-md-4">
                    <label>كود الطلب</label>
                    <input type="text" class="form-control" name="order_code" value="<?php echo $orderCode; ?>" readonly style="background:#e2e8f0;">
                </div>
                <div class="col-md-4">
                    <label>تاريخ الطلب</label>
                    <input type="text" class="form-control" name="order_date" value="<?php echo $todayDate; ?>" readonly style="background:#e2e8f0;">
                </div>
                <div class="col-md-4">
                    <label>تاريخ التسليم</label>
                    <input type="text" class="form-control datepicker" name="delivery_date" placeholder="اختر تاريخ التسليم">
                </div>
            </div>
            
            <hr>
            
            <div class="section-title"><i class="fas fa-ruler"></i> المقاسات (سم)</div>
            <div class="row g-3">
                <div class="col-md-3"><label>عدد الأتواب</label><input type="number" class="form-control measurement-input" name="num_garments" value="0"></div>
                <div class="col-md-3"><label>الطول</label><input type="number" class="form-control measurement-input" name="height" value="0" step="0.5"></div>
                <div class="col-md-3"><label>الكتف</label><input type="number" class="form-control measurement-input" name="shoulder" value="0" step="0.5"></div>
                <div class="col-md-3"><label>طول الكم</label><input type="number" class="form-control measurement-input" name="sleeve_length" value="0" step="0.5"></div>
                <div class="col-md-3"><label>وسع الصدر</label><input type="number" class="form-control measurement-input" name="chest_width" value="0" step="0.5"></div>
                <div class="col-md-3"><label>الرقبة</label><input type="number" class="form-control measurement-input" name="neck" value="0" step="0.5"></div>
                <div class="col-md-3"><label>وسع اليد</label><input type="number" class="form-control measurement-input" name="hand_width" value="0" step="0.5"></div>
                <div class="col-md-3"><label>وسع الديل</label><input type="number" class="form-control measurement-input" name="hem_width" value="0" step="0.5"></div>
                <div class="col-md-3"><label>طول الكبك</label><input type="number" class="form-control measurement-input" name="cuff_length" value="0" step="0.5"></div>
                <div class="col-md-3"><label>المفصل</label><input type="number" class="form-control measurement-input" name="joint" value="0" step="0.5"></div>
            </div>
            
            <hr>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="section-title">نوع الإغلاق</div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="closure_type" value="suspend" checked> <label>سوسته</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="closure_type" value="capsule"> <label>كبسوله</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="closure_type" value="buttons"> <label>أزرار</label></div>
                </div>
                <div class="col-md-6">
                    <div class="section-title">نوع الرقبة</div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="neck_type" value="fitness" checked> <label>لياقه</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="neck_type" value="half_fitness"> <label>نص لياقه</label></div>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="section-title">تحت الرقبة</div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="under_neck" value="round" checked> <label>دورات</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="under_neck" value="square"> <label>مربع</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="under_neck" value="bevel"> <label>مشطوف</label></div>
                </div>
            </div>
            
            <hr>
            
            <div class="section-title">المالية</div>
            <div class="row g-3">
                <div class="col-md-4"><label>الإجمالي</label><input type="number" class="form-control" name="total_amount" id="total" value="0" step="0.01" oninput="calcRemaining()"></div>
                <div class="col-md-4"><label>المدفوع</label><input type="number" class="form-control" name="paid" id="paid" value="0" step="0.01" oninput="calcRemaining()"></div>
                <div class="col-md-4"><label>المتبقي</label><input type="number" class="form-control" name="remaining" id="remaining" value="0" step="0.01" readonly style="background:#e2e8f0;"></div>
            </div>
            
            <hr>
            
            <div class="section-title">حالة العمل</div>
            <div class="form-check"><input class="form-check-input" type="radio" name="work_status" value="pending" checked> <label>لم يبدأ</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="work_status" value="started"> <label>تم بدأ العمل</label></div>
            <div class="form-check"><input class="form-check-input" type="radio" name="work_status" value="completed"> <label>تم الانتهاء من العمل</label></div>
            
            <div class="section-title mt-3">ملاحظات إضافية</div>
            <textarea class="form-control" name="notes" rows="3"></textarea>
            
            <hr>
            
            <div class="text-center">
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> إضافة العميل وحفظ الطلب</button>
                <a href="orders_list.php" class="btn btn-secondary">الطلبات</a>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr(".datepicker", { dateFormat: "Y-m-d", locale: "ar" });
        function calcRemaining() {
            let total = parseFloat(document.getElementById('total').value) || 0;
            let paid = parseFloat(document.getElementById('paid').value) || 0;
            document.getElementById('remaining').value = (total - paid).toFixed(2);
        }
    </script>
</body>
</html>