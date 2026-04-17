<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بيانات العميل - سنتر السيد الحسيسي</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        body {
            background: #f0f2f5;
            padding: 30px 20px;
        }
        
        .container-custom {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .customer-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .customer-info h3 {
            margin-bottom: 15px;
        }
        
        .info-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 15px;
        }
        
        .info-item {
            background: rgba(255,255,255,0.2);
            padding: 8px 15px;
            border-radius: 10px;
        }
        
        .form-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        
        .section-title {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: #667eea;
            font-weight: 700;
            border-right: 4px solid #667eea;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 50px;
            font-weight: 600;
        }
        
        .measurement-input {
            background: #fef3c7;
            border-color: #fbbf24;
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <?php
        // Get customer code from URL
        $customerCode = isset($_GET['code']) ? $_GET['code'] : '';
        
        // This is sample data - replace with database query
        $customerData = [
            'code' => $customerCode,
            'name' => 'عمر',
            'phone' => '01025266256',
            'address' => 'الإسكندرية',
            'join_date' => '2022-06-09'
        ];
        ?>
        
        <!-- Customer Information Display -->
        <div class="customer-info">
            <h3><i class="fas fa-user-circle"></i> بيانات العميل</h3>
            <div class="info-row">
                <div class="info-item"><strong>الكود:</strong> <?php echo $customerData['code']; ?></div>
                <div class="info-item"><strong>الاسم:</strong> <?php echo $customerData['name']; ?></div>
                <div class="info-item"><strong>الهاتف:</strong> <?php echo $customerData['phone']; ?></div>
                <div class="info-item"><strong>العنوان:</strong> <?php echo $customerData['address']; ?></div>
                <div class="info-item"><strong>تاريخ التسجيل:</strong> <?php echo $customerData['join_date']; ?></div>
            </div>
        </div>
        
        <!-- Order Form -->
        <div class="form-container">
            <h4 class="mb-4"><i class="fas fa-clipboard-list"></i> إنشاء طلب جديد</h4>
            
            <form action="save_order.php" method="POST">
                <input type="hidden" name="customer_code" value="<?php echo $customerData['code']; ?>">
                <input type="hidden" name="customer_name" value="<?php echo $customerData['name']; ?>">
                
                <!-- القياسات -->
                <div class="section-title">
                    <i class="fas fa-ruler"></i> القياسات (سم)
                </div>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">الرتبة</label>
                        <input type="number" class="form-control measurement-input" name="rank" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الطول</label>
                        <input type="number" class="form-control measurement-input" name="height" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الكتف</label>
                        <input type="number" class="form-control measurement-input" name="shoulder" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الجلد</label>
                        <input type="text" class="form-control" name="skin">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">نوع العضلات</label>
                        <input type="text" class="form-control" name="muscle_type">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الخصل</label>
                        <input type="number" class="form-control measurement-input" name="strand" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">النسجة</label>
                        <input type="number" class="form-control measurement-input" name="tissue" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الوصول</label>
                        <input type="number" class="form-control measurement-input" name="reach" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الموضع</label>
                        <input type="number" class="form-control measurement-input" name="position" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">الخطوط</label>
                        <input type="number" class="form-control measurement-input" name="lines" value="0">
                    </div>
                </div>
                
                <hr>
                
                <!-- نوع الجيب ونوع الإغلاق -->
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="section-title">
                            <i class="fas fa-tshirt"></i> نوع الجيب
                        </div>
                        <div class="checkbox-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pocket_suspend" value="1">
                                <label class="form-check-label">سوسته</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pocket_rotation" value="1">
                                <label class="form-check-label">دوران</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pocket_capsule" value="1">
                                <label class="form-check-label">كيسولة</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pocket_reference" value="1">
                                <label class="form-check-label">مرجع</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pocket_zar" value="1">
                                <label class="form-check-label">زار</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pocket_bevel" value="1">
                                <label class="form-check-label">مشطوف</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="section-title">
                            <i class="fas fa-zipper"></i> نوع الإغلاق
                        </div>
                        <div class="radio-group">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="closure" value="suspend" checked>
                                <label class="form-check-label">سوسته</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="closure" value="rotation">
                                <label class="form-check-label">دوران</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <!-- المالية والتواريخ -->
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="section-title">
                            <i class="fas fa-coins"></i> المالية
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">المدفوع</label>
                            <input type="number" class="form-control" name="paid" value="0">
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="section-title">
                            <i class="fas fa-calendar-alt"></i> التواريخ
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">تاريخ التسليم</label>
                            <input type="text" class="form-control datepicker" name="delivery_date">
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="section-title">
                            <i class="fas fa-tasks"></i> حالة العمل
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="work_started" value="1">
                            <label class="form-check-label">تم بدأ العمل</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="work_completed" value="1">
                            <label class="form-check-label">تم الانتهاء من العمل</label>
                        </div>
                    </div>
                </div>
                
                <!-- ملاحظات -->
                <div class="section-title mt-3">
                    <i class="fas fa-sticky-note"></i> ملاحظات إضافية
                </div>
                <textarea class="form-control" name="notes" rows="3" placeholder="أدخل أي ملاحظات إضافية..."></textarea>
                
                <hr>
                
                <div class="text-center">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> حفظ الطلب
                    </button>
                    <a href="select_customer_type.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr(".datepicker", {
            dateFormat: "Y-m-d",
            locale: "ar"
        });
    </script>
</body>
</html>