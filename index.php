<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة المشروع - سنتر السيد الحسيسي</title>
    
    <!-- Bootstrap 5 RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Google Fonts - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .main-container {
            max-width: 1300px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .header h1 {
            color: white;
            font-size: 3rem;
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            margin-bottom: 10px;
        }
        
        .header .subtitle {
            color: rgba(255,255,255,0.9);
            font-size: 1.1rem;
        }
        
        .card-custom {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            border: none;
        }
        
        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 50px rgba(0,0,0,0.15);
        }
        
        .card-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 20px;
        }
        
        .card-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 15px;
        }
        
        .card-description {
            color: #718096;
            line-height: 1.6;
            margin-bottom: 25px;
            font-size: 0.95rem;
        }
        
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .request-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        
        .request-card .card-icon,
        .request-card .card-title,
        .request-card .card-description {
            color: white;
        }
        
        .request-card .btn-custom {
            background: white;
            color: #f5576c;
        }
        
        .request-card .btn-custom:hover {
            background: rgba(255,255,255,0.9);
        }
        
        .inventory-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        
        .inventory-card .card-icon,
        .inventory-card .card-title,
        .inventory-card .card-description {
            color: white;
        }
        
        .inventory-card .btn-custom {
            background: white;
            color: #4facfe;
        }
        
        .clients-card {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }
        
        .clients-card .card-icon,
        .clients-card .card-title,
        .clients-card .card-description {
            color: white;
        }
        
        .clients-card .btn-custom {
            background: white;
            color: #43e97b;
        }
        
        .footer {
            text-align: center;
            margin-top: 50px;
            color: rgba(255,255,255,0.8);
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            
            .card-custom {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Header -->
        <div class="header">
            <h1>
                <i class="fas fa-store"></i> 
                سنتر السيد الحسيسي
            </h1>
            <p class="subtitle">نظام إدارة الأعمال المتكامل</p>
        </div>
        
        <!-- Cards Grid -->
        <div class="row g-4">
            <!-- طلب جديد Card -->
            <div class="col-md-4">
                <div class="card-custom request-card">
                    <div class="text-center">
                        <div class="card-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3 class="card-title">طلب جديد</h3>
                        <p class="card-description">
                            إضافة طلب جديد لعمل (حالي أو جديد)<br>
                            <small>قم بإنشاء طلب جديد بكل سهولة</small>
                        </p>
                        <a href="select_customer_type.php" class="btn-custom">
                            <i class="fas fa-plus-circle"></i> طلب جديد
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- إدارة المخزن Card -->
        <div class="col-md-4">
            <div class="card-custom inventory-card">
                <div class="text-center">
                    <div class="card-icon">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <h3 class="card-title">إدارة المخزن</h3>
                    <p class="card-description">
                        إضافة وتعديل وثيقة الأصناف والكميات<br>
                        <small>تحكم كامل في المخزون والمنتجات</small>
                    </p>
                    <a href="storage.php" class="btn-custom">
                        <i class="fas fa-boxes"></i> الذهاب
                    </a>
                </div>
            </div>
        </div>
            
            <!-- إدارة العملاء Card -->
            <!-- إدارة العملاء Card -->
            <div class="col-md-4">
                <div class="card-custom clients-card">
                    <div class="text-center">
                        <div class="card-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="card-title">إدارة العملاء</h3>
                        <p class="card-description">
                            إضافة وتعديل وبحث عن بيانات العملاء<br>
                            <small>إدارة قاعدة العملاء بذكاء</small>
                        </p>
                        <a href="customers.php" class="btn-custom">
                            <i class="fas fa-user-friends"></i> الذهاب
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>© 2025 سنتر السيد الحسيسي - جميع الحقوق محفوظة</p>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>