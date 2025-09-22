<?php
$nonavbar="";

include "init.php";


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<div class='alert alert-danger text-center mt-5'>طلب غير صالح.</div>");
}

$order_id = $_GET['id'];

// جلب تفاصيل المنتجات من جدول order_items
$stmt = $conn->prepare("SELECT * FROM order_items WHERE id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تفاصيل الطلب</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            text-align: center;
        }
        .container {
            margin-top: 50px;
        }
    </style>
</head>
<body>

<div class="container">
    <h3 class="mb-4" style="color:#cf4e00;">تفاصيل الطلب رقم <?= htmlspecialchars($order_id) ?></h3>

    <?php if (empty($items)): ?>
        <div class="alert alert-warning" style="color:#cf4e00;">لا توجد تفاصيل لهذا الطلب.</div>
    <?php else: ?>
        <table class="table table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th>اسم المنتج</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= $item['product_price'] ?> ريال</td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= $item['product_price'] * $item['quantity'] ?> ريال</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="track_orderbyemail.php" class="btn btn-outline-secondary mt-3" >عودة</a>
</div>

</body>
</html>