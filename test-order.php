<?php
require_once 'config/db.php';
session_start();

// اجعل user_id = 3 مؤقتاً للاختبار
$user_id = 3;

// أدخل طلب تجريبي
$stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, phone, payment_method, order_status) VALUES (?, ?, ?, ?, ?, ?)");

$address = '123 Test Street, Cairo';
$phone = '0123456789';
$payment = 'cash';
$total = 150.50;
$status = 'pending';

if ($stmt->execute([$user_id, $total, $address, $phone, $payment, $status])) {
    echo "تم إضافة الطلب بنجاح!";
} else {
    echo "فشل في إضافة الطلب";
}

// اعرض كل طلبات user_id = 3
$stmt2 = $conn->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt2->execute([$user_id]);
$orders = $stmt2->fetchAll();

echo "<h3>طلبات المستخدم $user_id</h3>";
if (count($orders) == 0) {
    echo "<p>لا توجد طلبات</p>";
} else {
    echo "<pre>";
    print_r($orders);
    echo "</pre>";
}
?>