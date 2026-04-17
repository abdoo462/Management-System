<?php
// customers.php - إدارة العملاء (بدون عنوان)
require_once 'config.php';

// معالجة حذف عميل
if (isset($_GET['delete'])) {
    $code = mysqli_real_escape_string($conn, $_GET['delete']);
    
    // التحقق من وجود طلبات لهذا العميل
    $check = $conn->prepare("SELECT id FROM orders WHERE customer_code = ? LIMIT 1");
    $check->bind_param("s", $code);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        $deleteError = "لا يمكن حذف هذا العميل لأنه لديه طلبات مسجلة.";
    } else {
        $stmt = $conn->prepare("DELETE FROM customers WHERE code = ?");
        $stmt->bind_param("s", $code);
        if ($stmt->execute()) {
            $success = "تم حذف العميل بنجاح";
        } else {
            $deleteError = "حدث خطأ أثناء الحذف";
        }
    }
}

// جلب جميع العملاء من قاعدة البيانات
$customers_result = $conn->query("SELECT * FROM customers ORDER BY id DESC");
$customers = $customers_result->fetch_all(MYSQLI_ASSOC);

// معالجة البحث
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $search_result = $conn->query("SELECT * FROM customers WHERE code LIKE '%$search%' OR name LIKE '%$search%' OR phone LIKE '%$search%' ORDER BY id DESC");
    $customers = $search_result->fetch_all(MYSQLI_ASSOC);
}

// معالجة رسائل التنبيه
$success = $_GET['success'] ?? $success ?? null;
$error = $_GET['error'] ?? $deleteError ?? null;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة العملاء - سنتر السيد الحسيسي</title>
    
    <!-- Bootstrap 5 RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        body {
            background: #f0f2f5;
            padding: 30px 20px;
        }
        
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .page-header h2 {
            margin: 0;
            font-weight: 800;
        }
        
        .btn-add {
            background: white;
            color: #667eea;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-add:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: #667eea;
        }
        
        .search-box {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .customers-table {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .table thead th {
            padding: 15px;
            font-weight: 600;
            border: none;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .table tbody td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .btn-edit {
            background: #4facfe;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-edit:hover {
            background: #00c6fb;
            transform: translateY(-2px);
            color: white;
        }
        
        .btn-delete {
            background: #f5576c;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-delete:hover {
            background: #f093fb;
            transform: translateY(-2px);
        }
        
        .btn-order {
            background: #43e97b;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-order:hover {
            background: #38f9d7;
            transform: translateY(-2px);
            color: white;
        }
        
        .customer-code {
            font-weight: 700;
            color: #667eea;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px;
            color: #718096;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        .badge-status {
            background: #e2e8f0;
            color: #4a5568;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
        }
        
        .alert-custom {
            border-radius: 15px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .table-responsive {
                font-size: 0.85rem;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h2>
                <i class="fas fa-users"></i> إدارة العملاء
            </h2>
            <!-- زر إضافة عميل جديد - يفتح الفورم الموحد -->
            <a href="unified_order_form.php?new_customer=1&mode=add" class="btn-add">
                <i class="fas fa-user-plus"></i> إضافة عميل جديد
            </a>
        </div>
        
        <!-- Search Box -->
        <div class="search-box">
            <form method="GET" action="" id="searchForm">
                <div class="row g-3">
                    <div class="col-md-7">
                        <input type="text" class="form-control form-control-lg" name="search" 
                               placeholder="بحث بالاسم أو الكود أو رقم الهاتف..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-search"></i> بحث
                        </button>
                    </div>
                    <div class="col-md-2">
                        <a href="customers.php" class="btn btn-secondary btn-lg w-100">
                            <i class="fas fa-sync-alt"></i> عرض الكل
                        </a>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Alert Messages -->
        <?php if ($success): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Customers Table -->
        <div class="customers-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th><i class="fas fa-barcode"></i> الكود</th>
                            <th><i class="fas fa-user"></i> الاسم</th>
                            <th><i class="fas fa-phone"></i> رقم الهاتف</th>
                            <th><i class="fas fa-calendar"></i> تاريخ التسجيل</th>
                            <th><i class="fas fa-chart-line"></i> عدد الطلبات</th>
                            <th><i class="fas fa-cogs"></i> الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($customers) > 0): ?>
                            <?php $counter = 1; ?>
                            <?php foreach ($customers as $customer): ?>
                                <tr>
                                    <td><?php echo $counter++; ?></td>
                                    <td class="customer-code"><?php echo htmlspecialchars($customer['code']); ?></td>
                                    <td><strong><?php echo htmlspecialchars($customer['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($customer['phone'] ?? '—'); ?></td>
                                    <td><?php echo $customer['join_date']; ?></td>
                                    <td>
                                        <span class="badge-status">
                                            <i class="fas fa-shopping-cart"></i> <?php echo $customer['orders_count'] ?? 0; ?> طلب
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <!-- طلب جديد - يودي على new_order.php -->
                                            <a href="new_order_customer.php?code=<?php echo urlencode($customer['code']); ?>" class="btn-order">
                                                <i class="fas fa-clipboard-list"></i> طلب
                                            </a>

                                            <!-- تعديل عميل - يودي على unified_order_form.php -->
                                            <a href="unified_order_form.php?mode=edit&code=<?php echo urlencode($customer['code']); ?>" class="btn-edit">
                                                <i class="fas fa-edit"></i> تعديل
                                            </a>
                                            <!-- حذف عميل -->
                                            <button class="btn-delete" onclick="deleteCustomer('<?php echo $customer['code']; ?>', '<?php echo addslashes($customer['name']); ?>')" title="حذف">
                                                <i class="fas fa-trash"></i> حذف
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="fas fa-users-slash"></i>
                                        <h4>لا توجد عملاء</h4>
                                        <p>لم يتم العثور على أي عملاء</p>
                                        <a href="unified_order_form.php?new_customer=1&mode=add" class="btn btn-primary">
                                            <i class="fas fa-user-plus"></i> إضافة عميل جديد
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-home"></i> العودة للرئيسية
            </a>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // دالة حذف العميل
        function deleteCustomer(code, name) {
            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: `هل تريد حذف العميل "${name}" (${code})؟`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `customers.php?delete=${encodeURIComponent(code)}`;
                }
            });
        }
    </script>
</body>
</html>