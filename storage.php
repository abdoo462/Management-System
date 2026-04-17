<?php
// storage.php - إدارة المخزن مع توليد كود تلقائي
require_once 'config.php';

// دالة لتوليد كود منتج تلقائي
function generateProductCode($conn) {
    // جلب آخر كود مستخدم
    $result = $conn->query("SELECT product_code FROM storage ORDER BY id DESC LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $lastCode = $result->fetch_assoc()['product_code'];
        // استخراج الرقم من الكود (مثال: PRD-001 -> 1)
        if (preg_match('/PRD-(\d+)/', $lastCode, $matches)) {
            $lastNumber = intval($matches[1]);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
    } else {
        $newNumber = 1;
    }
    // تنسيق الرقم إلى 3 أرقام (001, 002, 003...)
    return 'PRD-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
}

// معالجة إضافة منتج يدوي
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_manual_product'])) {
    // توليد كود منتج تلقائي
    $product_code = generateProductCode($conn);
    $customer_name = $_POST['customer_name'] ?? '';
    $customer_code = $_POST['customer_code'] ?? '';
    $note = $_POST['note'] ?? '';
    $measurements = $_POST['measurements'] ?? '';
    
    if (empty($customer_name)) {
        $error = "يرجى إدخال اسم العميل";
    } else {
        $product_code = $conn->real_escape_string($product_code);
        $customer_name = $conn->real_escape_string($customer_name);
        $customer_code = $conn->real_escape_string($customer_code);
        $note = $conn->real_escape_string($note);
        $measurements = $conn->real_escape_string($measurements);
        
        $sql = "INSERT INTO storage (product_code, customer_code, customer_name, date_completed, note, measurements) 
                VALUES ('$product_code', '$customer_code', '$customer_name', CURDATE(), '$note', '$measurements')";
        
        if ($conn->query($sql)) {
            $success = "تم إضافة المنتج بنجاح<br>كود المنتج: " . $product_code;
        } else {
            $error = "حدث خطأ: " . $conn->error;
        }
    }
}

// حذف منتج
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM storage WHERE id = $id")) {
        $success = "تم حذف المنتج بنجاح";
    } else {
        $error = "حدث خطأ أثناء الحذف";
    }
}

// جلب جميع منتجات المخزن
$storage_result = $conn->query("SELECT * FROM storage ORDER BY id DESC");
$products = $storage_result->fetch_all(MYSQLI_ASSOC);

// إحصائيات
$total_products = $conn->query("SELECT COUNT(*) as count FROM storage")->fetch_assoc()['count'];
$this_month = $conn->query("SELECT COUNT(*) as count FROM storage WHERE MONTH(date_completed) = MONTH(CURDATE())")->fetch_assoc()['count'];

// توليد كود للمنتج الجديد (للعرض فقط)
$newProductCode = generateProductCode($conn);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المخزن - سنتر السيد الحسيسي</title>
    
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
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
        .btn-add {
            background: white;
            color: #4facfe;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-add:hover { transform: scale(1.05); }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .stat-number { font-size: 2rem; font-weight: 800; color: #4facfe; }
        .stat-label { color: #718096; margin-top: 5px; }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 25px;
        }
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.15); }
        .product-header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .product-code { font-weight: 800; font-size: 1rem; }
        .product-date { font-size: 0.8rem; opacity: 0.9; }
        .product-body { padding: 20px; }
        .product-customer {
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        .product-note {
            background: #fef3c7;
            padding: 12px;
            border-radius: 10px;
            margin: 10px 0;
            font-size: 0.9rem;
            border-right: 3px solid #f59e0b;
            max-height: 100px;
            overflow-y: auto;
        }
        .product-note-title {
            font-weight: 700;
            color: #d97706;
            margin-bottom: 5px;
        }
        .product-footer {
            padding: 15px 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 10px;
            justify-content: space-between;
        }
        .btn-details {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 10px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }
        .btn-details:hover { background: #5a67d8; transform: translateY(-2px); }
        .btn-delete {
            background: #f5576c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 10px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }
        .btn-delete:hover { background: #e53e3e; transform: translateY(-2px); }
        .empty-state { text-align: center; padding: 60px; background: white; border-radius: 20px; color: #718096; }
        
        /* Modal styles */
        .modal-details { max-width: 800px; }
        .details-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px 15px 0 0;
        }
        .details-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .details-section-title {
            font-weight: 700;
            color: #667eea;
            margin-bottom: 10px;
            border-right: 3px solid #667eea;
            padding-right: 10px;
        }
        .auto-code-box {
            background: #e8f0fe;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 15px;
        }
        .auto-code-box span {
            font-size: 1.1rem;
            font-weight: bold;
            color: #4facfe;
        }
        @media (max-width: 768px) {
            .products-grid { grid-template-columns: 1fr; }
            .product-footer { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="page-header">
            <h2><i class="fas fa-warehouse"></i> المخزن</h2>
            <button class="btn-add" onclick="openAddModal()">
                <i class="fas fa-plus-circle"></i> إضافة منتج يدوي
            </button>
            <a href="index.php" class="btn btn-light me-2">
                <i class="fas fa-home"></i> الرئيسية
            </a>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- إحصائيات -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_products; ?></div>
                <div class="stat-label">إجمالي المنتجات</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $this_month; ?></div>
                <div class="stat-label">هذا الشهر</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_unique(array_column($products, 'customer_code'))); ?></div>
                <div class="stat-label">عدد العملاء</div>
            </div>
        </div>
        
        <!-- عرض المنتجات -->
        <div class="products-grid">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-header">
                            <span class="product-code"><i class="fas fa-box"></i> <?php echo htmlspecialchars($product['product_code']); ?></span>
                            <span class="product-date"><i class="fas fa-calendar"></i> <?php echo $product['date_completed']; ?></span>
                        </div>
                        <div class="product-body">
                            <div class="product-customer">
                                <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($product['customer_name']); ?>
                                <small class="text-muted">(<?php echo htmlspecialchars($product['customer_code']); ?>)</small>
                            </div>
                            <?php if ($product['order_code']): ?>
                                <div class="mb-2">
                                    <span class="badge bg-info"><i class="fas fa-hashtag"></i> طلب رقم: <?php echo htmlspecialchars($product['order_code']); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <!-- عرض الملاحظة -->
                            <div class="product-note">
                                <div class="product-note-title">
                                    <i class="fas fa-sticky-note"></i> ملاحظة:
                                </div>
                                <?php 
                                $note = htmlspecialchars($product['note']);
                                echo !empty($note) ? nl2br($note) : '<span class="text-muted">لا توجد ملاحظات</span>';
                                ?>
                            </div>
                        </div>
                        <div class="product-footer">
                            <button class="btn-details" onclick="showDetails(<?php echo $product['id']; ?>)">
                                <i class="fas fa-eye"></i> عرض التفاصيل
                            </button>
                            <button class="btn-delete" onclick="deleteProduct(<?php echo $product['id']; ?>, '<?php echo addslashes($product['product_code']); ?>')">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-box-open fa-4x mb-3" style="color: #cbd5e0;"></i>
                    <h4>المخزن فارغ</h4>
                    <p>لا توجد منتجات في المخزن حالياً</p>
                    <button class="btn btn-primary mt-3" onclick="openAddModal()"><i class="fas fa-plus-circle"></i> إضافة منتج يدوي</button>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Modal إضافة منتج يدوي -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                    <h5 class="modal-title"><i class="fas fa-plus-circle"></i> إضافة منتج يدوي</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="add_manual_product" value="1">
                        
                        <!-- كود المنتج (يتولد تلقائياً) -->
                        <div class="auto-code-box">
                            <i class="fas fa-barcode"></i> كود المنتج: <span><?php echo $newProductCode; ?></span>
                            <input type="hidden" name="product_code" value="<?php echo $newProductCode; ?>">
                            <div class="small text-muted mt-1">يتولد تلقائياً - PRD-001, PRD-002, ...</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">كود العميل</label>
                            <input type="text" class="form-control" name="customer_code" placeholder="مثال: C-001">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">اسم العميل <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="customer_name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">المقاسات (اختياري)</label>
                            <input type="text" class="form-control" name="measurements" placeholder="مثال: الطول:175, الكتف:45">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">ملاحظة <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="note" rows="4" required placeholder="أدخل ملاحظة عن المنتج..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> إضافة المنتج</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Modal عرض التفاصيل -->
    <div class="modal fade" id="detailsModal" tabindex="-1">
        <div class="modal-dialog modal-details modal-dialog-centered">
            <div class="modal-content">
                <div class="details-header">
                    <h5 class="modal-title"><i class="fas fa-file-alt"></i> تفاصيل المنتج</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailsContent">
                    <div class="text-center p-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p>جاري تحميل البيانات...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let addModal;
        let detailsModal;
        
        document.addEventListener('DOMContentLoaded', function() {
            addModal = new bootstrap.Modal(document.getElementById('addModal'));
            detailsModal = new bootstrap.Modal(document.getElementById('detailsModal'));
        });
        
        function openAddModal() {
            addModal.show();
        }
        
        function showDetails(productId) {
            fetch('get_product_details.php?id=' + productId)
                .then(function(response) {
                    return response.json();
                })
                .then(function(data) {
                    if (data.error) {
                        Swal.fire('خطأ', data.error, 'error');
                        return;
                    }
                    
                    var message = '📦 كود المنتج: ' + data.product_code + '\n';
                    message += '📅 تاريخ الإكمال: ' + data.date_completed + '\n';
                    message += '👤 اسم العميل: ' + data.customer_name + '\n';
                    message += '🆔 كود العميل: ' + (data.customer_code || '—') + '\n';
                    message += '\n📝 ملاحظة التسليم:\n' + (data.note || 'لا توجد ملاحظات');
                    
                    Swal.fire({
                        title: 'تفاصيل المنتج',
                        text: message,
                        icon: 'info',
                        confirmButtonText: 'إغلاق'
                    });
                })
                .catch(function(error) {
                    Swal.fire('خطأ', 'فشل تحميل البيانات: ' + error, 'error');
                });
        }
        
        function displayDetails(data) {
            let measurements = '';
            if (data.measurements) {
                measurements = `<div class="details-section">
                    <div class="details-section-title"><i class="fas fa-ruler"></i> المقاسات</div>
                    <p>${data.measurements}</p>
                </div>`;
            }
            
            const html = `
                <div class="details-section">
                    <div class="details-section-title"><i class="fas fa-tag"></i> معلومات المنتج</div>
                    <p><strong>كود المنتج:</strong> ${data.product_code}</p>
                    <p><strong>تاريخ الإكمال:</strong> ${data.date_completed}</p>
                    ${data.order_code ? `<p><strong>رقم الطلب الأصلي:</strong> ${data.order_code}</p>` : ''}
                </div>
                
                <div class="details-section">
                    <div class="details-section-title"><i class="fas fa-user"></i> بيانات العميل</div>
                    <p><strong>الكود:</strong> ${data.customer_code || '—'}</p>
                    <p><strong>الاسم:</strong> ${data.customer_name}</p>
                </div>
                
                ${measurements}
                
                <div class="details-section">
                    <div class="details-section-title"><i class="fas fa-sticky-note"></i> ملاحظة</div>
                    <p class="bg-light p-2 rounded" style="white-space: pre-wrap;">${data.note ? data.note.replace(/\n/g, '<br>') : 'لا توجد ملاحظات'}</p>
                </div>
            `;
            
            document.getElementById('detailsContent').innerHTML = html;
        }
        
        function deleteProduct(id, code) {
            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: `هل تريد حذف المنتج "${code}"؟`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `storage.php?delete=${id}`;
                }
            });
        }
    </script>
    
</body>
</html>