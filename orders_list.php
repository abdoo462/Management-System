<?php
// orders_list.php - عرض جميع الطلبات مع أزرار بدء العمل وإنهاء العمل
require_once 'config.php';

// معالجة بدء العمل
if (isset($_GET['start_work']) && isset($_GET['id'])) {
    $order_id = intval($_GET['id']);
    $update = $conn->prepare("UPDATE orders SET work_status = 'started' WHERE id = ?");
    $update->bind_param("i", $order_id);
    if ($update->execute()) {
        $success = "تم بدء العمل على الطلب بنجاح";
    } else {
        $error = "حدث خطأ أثناء بدء العمل";
    }
}

// معالجة نقل الطلب للمخزن
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['move_to_storage'])) {
    $order_id = intval($_POST['order_id']);
    $note = $_POST['note'] ?? '';
    
    if (empty($note)) {
        $error = "يرجى كتابة ملاحظة قبل نقل المنتج للمخزن";
    } else {
        // جلب بيانات الطلب
        $result = $conn->query("SELECT * FROM orders WHERE id = $order_id");
        $order = $result->fetch_assoc();
        
        if ($order) {
            // توليد كود منتج للمخزن
            $product_code = 'PRD-' . date('YmdHis') . '-' . rand(10, 99);
            
            // تجهيز القياسات كنص
            $measurements = json_encode([
                'عدد الأتواب' => $order['num_garments'],
                'الطول' => $order['height_measure'],
                'الكتف' => $order['shoulder_measure'],
                'طول الكم' => $order['sleeve_length'],
                'وسع الصدر' => $order['chest_width'],
                'الرقبة' => $order['neck_measure'],
                'وسع اليد' => $order['hand_width'],
                'وسع الديل' => $order['hem_width'],
                'طول الكبك' => $order['cuff_length'],
                'المفصل' => $order['joint_measure']
            ], JSON_UNESCAPED_UNICODE);
            
            // إضافة المنتج إلى جدول storage
            $stmt = $conn->prepare("INSERT INTO storage (product_code, order_id, order_code, customer_code, customer_name, date_completed, note, measurements) 
                                    VALUES (?, ?, ?, ?, ?, CURDATE(), ?, ?)");
            $stmt->bind_param("sisssss", $product_code, $order_id, $order['order_code'], $order['customer_code'], $order['customer_name'], $note, $measurements);
            
            if ($stmt->execute()) {
                // حذف الطلب من جدول orders
                $conn->query("DELETE FROM orders WHERE id = $order_id");
                $success = "تم نقل المنتج إلى المخزن بنجاح";
            } else {
                $error = "حدث خطأ أثناء النقل: " . $conn->error;
            }
        } else {
            $error = "الطلب غير موجود";
        }
    }
}

// جلب جميع الطلبات
$orders = getAllOrders($conn);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلبات - سنتر السيد الحسيسي</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * { font-family: 'Cairo', sans-serif; }
        body { background: #f0f2f5; padding: 30px 20px; }
        .main-container { max-width: 1400px; margin: 0 auto; }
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
        .page-header h2 { margin: 0; font-weight: 800; }
        .btn-add-order {
            background: white;
            color: #667eea;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        .btn-add-order:hover { transform: scale(1.05); color: #667eea; }
        .orders-table { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .table thead { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .table thead th { padding: 15px; border: none; }
        .table tbody tr:hover { background: #f8f9fa; }
        .table tbody td { padding: 12px 15px; vertical-align: middle; }
        .status-pending { background: #6c757d; color: white; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; display: inline-block; }
        .status-started { background: #ffc107; color: #856404; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; display: inline-block; }
        .status-completed { background: #28a745; color: white; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; display: inline-block; }
        .btn-start {
            background: #4facfe;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .btn-start:hover { background: #00c6fb; transform: translateY(-2px); }
        .btn-complete {
            background: #28a745;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            transition: all 0.3s ease;
        }
        .btn-complete:hover { background: #1e7e34; transform: translateY(-2px); }
        .empty-state { text-align: center; padding: 60px; color: #718096; }
        .alert-custom { border-radius: 15px; margin-bottom: 20px; }
        .action-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="page-header">
            <h2><i class="fas fa-clipboard-list"></i> جميع الطلبات</h2>
            <a href="select_order_type.php" class="btn-add-order">
                <i class="fas fa-plus-circle"></i> إضافة طلب جديد
            </a>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="orders-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>رقم الطلب</th>
                            <th>كود العميل</th>
                            <th>اسم العميل</th>
                            <th>تاريخ الطلب</th>
                            <th>تاريخ التسليم</th>
                            <th>الحالة</th>
                            <th>الإجمالي</th>
                            <th>المدفوع</th>
                            <th>المتبقي</th>
                            <th>الإجراءات</th>
                        </thead>
                    <tbody>
                        <?php if (count($orders) > 0): ?>
                            <?php $counter = 1; ?>
                            <?php foreach ($orders as $order): ?>
                                <?php
                                $statusClass = '';
                                $statusText = '';
                                if ($order['work_status'] == 'pending') {
                                    $statusClass = 'status-pending';
                                    $statusText = 'لم يبدأ';
                                } elseif ($order['work_status'] == 'started') {
                                    $statusClass = 'status-started';
                                    $statusText = 'قيد التنفيذ';
                                } else {
                                    $statusClass = 'status-completed';
                                    $statusText = 'مكتمل';
                                }
                                ?>
                                <tr>
                                    <td><?php echo $counter++; ?></td>
                                    <td><?php echo $order['order_code']; ?></td>
                                    <td><?php echo $order['customer_code']; ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td><?php echo $order['order_date']; ?></td>
                                    <td><?php echo $order['delivery_date'] ?? '—'; ?></td>
                                    <td><span class="<?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                                    <td><?php echo number_format($order['total_amount'], 2); ?> ج.م</td>
                                    <td><?php echo number_format($order['paid'], 2); ?> ج.م</td>
                                    <td><?php echo number_format($order['remaining'], 2); ?> ج.م</td>
                                    <td class="action-buttons">
                                        <?php if ($order['work_status'] == 'pending'): ?>
                                            <a href="?start_work=1&id=<?php echo $order['id']; ?>" class="btn-start" onclick="return confirm('هل تريد بدء العمل على هذا الطلب؟')">
                                                <i class="fas fa-play"></i> بدء العمل
                                            </a>
                                        <?php elseif ($order['work_status'] == 'started'): ?>
                                            <button class="btn-complete" onclick="completeOrder(<?php echo $order['id']; ?>, '<?php echo $order['order_code']; ?>')">
                                                <i class="fas fa-check-circle"></i> إنهاء ونقل للمخزن
                                            </button>
                                        <?php else: ?>
                                            <button class="btn-complete" onclick="completeOrder(<?php echo $order['id']; ?>, '<?php echo $order['order_code']; ?>')">
                                                <i class="fas fa-warehouse"></i> نقل للمخزن
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="11"><div class="empty-state"><i class="fas fa-inbox fa-3x mb-3"></i><h4>لا توجد طلبات</h4><a href="select_order_type.php" class="btn btn-primary">إضافة طلب جديد</a></div></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-outline-secondary"><i class="fas fa-home"></i> الرئيسية</a>
            <a href="customers.php" class="btn btn-outline-primary"><i class="fas fa-users"></i> العملاء</a>
            <a href="storage.php" class="btn btn-outline-success"><i class="fas fa-warehouse"></i> المخزن</a>
        </div>
    </div>
    
    <!-- Modal نقل للمخزن مع ملاحظة -->
    <div class="modal fade" id="storageModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); color: white;">
                    <h5 class="modal-title"><i class="fas fa-warehouse"></i> نقل المنتج إلى المخزن</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="move_to_storage" value="1">
                        <input type="hidden" name="order_id" id="moveOrderId">
                        
                        <div class="mb-3">
                            <label class="form-label">رقم الطلب</label>
                            <input type="text" class="form-control" id="moveOrderCode" readonly style="background:#e2e8f0;">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">ملاحظة قبل النقل <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="note" id="moveNote" rows="4" required 
                                      placeholder="اكتب ملاحظة حول المنتج النهائي، القياسات، أو أي تفاصيل مهمة..."></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="qualityCheck" required>
                                <label class="form-check-label">تم فحص المنتج والتأكد من جودته</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success" id="submitMoveBtn" disabled>
                            <i class="fas fa-check-circle"></i> تأكيد النقل للمخزن
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let storageModal;
        
        document.addEventListener('DOMContentLoaded', function() {
            storageModal = new bootstrap.Modal(document.getElementById('storageModal'));
            
            const moveNote = document.getElementById('moveNote');
            const qualityCheck = document.getElementById('qualityCheck');
            const submitBtn = document.getElementById('submitMoveBtn');
            
            function checkForm() {
                submitBtn.disabled = !(moveNote.value.trim() !== '' && qualityCheck.checked);
            }
            
            if (moveNote) moveNote.addEventListener('input', checkForm);
            if (qualityCheck) qualityCheck.addEventListener('change', checkForm);
        });
        
        function completeOrder(orderId, orderCode) {
            document.getElementById('moveOrderId').value = orderId;
            document.getElementById('moveOrderCode').value = orderCode;
            document.getElementById('moveNote').value = '';
            document.getElementById('qualityCheck').checked = false;
            document.getElementById('submitMoveBtn').disabled = true;
            storageModal.show();
        }
    </script>
</body>
</html>