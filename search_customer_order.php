<?php
// search_customer_order.php - بحث عن عميل لإنشاء طلب
require_once 'config.php';

$searchResult = null;
$searchTerm = '';

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchTerm = clean($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM customers WHERE code LIKE ? OR name LIKE ? OR phone LIKE ?");
    $likeTerm = "%$searchTerm%";
    $stmt->bind_param("sss", $likeTerm, $likeTerm, $likeTerm);
    $stmt->execute();
    $searchResult = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بحث عن عميل - سنتر السيد الحسيسي</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Cairo', sans-serif; }
        body { background: #f0f2f5; padding: 40px 20px; }
        .search-container { max-width: 800px; margin: 0 auto; background: white; border-radius: 20px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .search-header { text-align: center; margin-bottom: 30px; }
        .search-header h2 { color: #667eea; font-weight: 800; }
        .search-box { background: #f8f9fa; padding: 20px; border-radius: 15px; margin-bottom: 30px; }
        .result-card { background: white; border: 1px solid #e2e8f0; border-radius: 15px; padding: 20px; margin-bottom: 15px; transition: all 0.3s ease; }
        .result-card:hover { background: #f8f9fa; transform: translateX(-5px); }
        .customer-code { color: #667eea; font-weight: 700; }
        .customer-name { font-size: 1.2rem; font-weight: 700; }
        .btn-select { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 8px 25px; border-radius: 50px; text-decoration: none; display: inline-block; }
        .no-results { text-align: center; padding: 40px; color: #718096; }
    </style>
</head>
<body>
    <div class="search-container">
        <div class="search-header">
            <h2><i class="fas fa-search"></i> بحث عن عميل</h2>
            <p>ابحث بالاسم أو الكود أو رقم الهاتف</p>
        </div>
        
        <div class="search-box">
            <form method="GET" action="">
                <div class="input-group">
                    <input type="text" class="form-control form-control-lg" name="search" placeholder="أدخل الاسم أو الكود أو رقم الهاتف..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                    <button class="btn btn-primary btn-lg" type="submit"><i class="fas fa-search"></i> بحث</button>
                </div>
            </form>
        </div>
        
        <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
            <?php if ($searchResult && count($searchResult) > 0): ?>
                <?php foreach ($searchResult as $customer): ?>
                    <div class="result-card">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="customer-code"><?php echo $customer['code']; ?></div>
                                <div class="customer-name"><?php echo htmlspecialchars($customer['name']); ?></div>
                                <div class="text-muted"><i class="fas fa-phone"></i> <?php echo $customer['phone'] ?? 'لا يوجد'; ?></div>
                            </div>
                            <div class="col-md-4 text-md-end text-center mt-3 mt-md-0">
                                <a href="new_order_customer.php?code=<?php echo $customer['code']; ?>" class="btn-select">
                                    <i class="fas fa-clipboard-list"></i> إنشاء طلب
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-user-slash fa-3x mb-3"></i>
                    <h4>لا توجد نتائج</h4>
                    <a href="new_order_new_customer.php" class="btn btn-success">إضافة عميل جديد</a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="no-results">
                <i class="fas fa-search fa-3x mb-3"></i>
                <h4>ابحث عن عميل</h4>
            </div>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="select_customer_type.php" class="btn btn-secondary">رجوع</a>
        </div>
    </div>
</body>
</html>