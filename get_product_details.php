<?php
// get_product_details.php
require_once 'config.php';

header('Content-Type: application/json');

// التحقق من وجود ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['error' => 'لم يتم إرسال معرف المنتج']);
    exit;
}

$id = intval($_GET['id']);

// جلب بيانات المنتج
$sql = "SELECT * FROM storage WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode(['error' => 'خطأ في الاستعلام: ' . mysqli_error($conn)]);
    exit;
}

if (mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);
    echo json_encode($product);
} else {
    echo json_encode(['error' => 'المنتج غير موجود']);
}

mysqli_close($conn);
?>