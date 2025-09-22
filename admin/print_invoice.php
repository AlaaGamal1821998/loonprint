<?php
include "init.php";

$order_id = $_GET['order_id'] ?? null;
if (!$order_id) {
    die("رقم الطلب غير موجود.");
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    die("الطلب غير موجود.");
}

$itemsStmt = $conn->prepare("SELECT * FROM order_items WHERE id = ?");
$itemsStmt->execute([$order_id]);
$items = $itemsStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>فاتورة الطلب</title>
    <style>
        body { font-family: 'Tahoma', sans-serif; padding: 20px; direction: rtl; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #aaa; padding: 8px; text-align: center; }
    </style>
</head>
<body onload="window.print()">

    <h2>فاتورة الطلب رقم <?= $order['id'] ?></h2>
    <p><strong>تاريخ الطلب:</strong> <?= $order['created_at'] ?></p>
    <p><strong>الإيميل:</strong> <?= $order['user_email'] ?></p>
    <p><strong>الهاتف:</strong> <?= $order['user_phone'] ?></p>
    <p><strong>العنوان:</strong> <?= $order['user_address'] ?></p>
    <p><strong>الحالة:</strong> <?= $order['status'] ?></p>

    <table>
        <thead>
            <tr>
                <th>اسم المنتج</th>
                <th>السعر</th>
                <th>الكمية</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            <?php $total = 0; foreach ($items as $item): 
                $subtotal = $item['product_price'] * $item['quantity'];
                $total += $subtotal;
            ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= $item['product_price'] ?> ريال</td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= $subtotal ?> ريال</td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3"><strong>الإجمالي الكلي</strong></td>
                <td><strong><?= $total ?> ريال</strong></td>
            </tr>
        </tbody>
    </table>

</body>
</html>