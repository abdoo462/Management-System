<?php
// select_order_type.php - اختيار عميل حالي أو جديد للطلب
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختيار نوع العميل - سنتر السيد الحسيسي</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Cairo', sans-serif; }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .choice-container { max-width: 900px; width: 100%; }
        .choice-card {
            background: white;
            border-radius: 30px;
            padding: 50px 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            height: 100%;
            border: 3px solid transparent;
        }
        .choice-card:hover { transform: translateY(-10px); box-shadow: 0 30px 50px rgba(0,0,0,0.2); }
        .choice-card.existing:hover { border-color: #4facfe; }
        .choice-card.new:hover { border-color: #43e97b; }
        .choice-icon { font-size: 4rem; margin-bottom: 20px; }
        .existing-icon { color: #4facfe; }
        .new-icon { color: #43e97b; }
        .choice-title { font-size: 1.8rem; font-weight: 800; margin-bottom: 15px; }
        .choice-description { color: #718096; margin-bottom: 25px; }
        .btn-existing { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border: none; padding: 10px 25px; border-radius: 50px; font-weight: 600; }
        .btn-new { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; border: none; padding: 10px 25px; border-radius: 50px; font-weight: 600; }
        h2 { color: white; text-align: center; margin-bottom: 40px; font-weight: 800; }
    </style>
</head>
<body>
    <div class="choice-container">
        <h2><i class="fas fa-clipboard-list"></i> إضافة طلب جديد</h2>
        
        <div class="row g-4">
            <div class="col-md-6">
                <div class="choice-card existing" onclick="window.location.href='search_customer_order.php'">
                    <div class="choice-icon existing-icon"><i class="fas fa-user-friends"></i></div>
                    <h3 class="choice-title">عميل حالي</h3>
                    <p class="choice-description">اختر عميلاً مسجلاً ثم أضف طلباً له</p>
                    <button class="btn-existing"><i class="fas fa-search"></i> بحث عن عميل</button>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="choice-card new" onclick="window.location.href='new_order_new_customer.php'">
                    <div class="choice-icon new-icon"><i class="fas fa-user-plus"></i></div>
                    <h3 class="choice-title">عميل جديد</h3>
                    <p class="choice-description">إضافة عميل جديد وإنشاء طلب له</p>
                    <button class="btn-new"><i class="fas fa-plus-circle"></i> إضافة عميل وطلب</button>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="orders_list.php" class="btn btn-light btn-lg">رجوع للطلبات</a>
        </div>
    </div>
    
    <script>
        document.querySelectorAll('.choice-card').forEach(card => {
            card.addEventListener('click', function(e) {
                if (e.target.tagName !== 'BUTTON') {
                    window.location.href = this.getAttribute('onclick').match(/'([^']+)'/)[1];
                }
            });
        });
    </script>
</body>
</html>