<?php
$title = "Order Page";
include "init.php";

// جلب محتويات السلة من قاعدة البيانات
$stmt = $conn->prepare("SELECT * FROM cart ORDER BY cart_id DESC");
$stmt->execute();
$rows = $stmt->fetchAll();

// حساب الإجمالي
$total_price = 0;
foreach ($rows as $row) {
    $total_price += floatval($row['cart_proprice']) * intval($row['cart_proquantaty']);
}
?>

<div class="container mt-4">
    <h3 class="text-center mb-4">مراجعة الطلب</h3>

    <?php if (!empty($rows)): ?>
        <table class="table table-bordered table-striped text-center">
            <thead>
                <tr>
                    <th>الصورة</th>
                    <th>الاسم</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>الإجمالي</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr>
                    <td><img src="http://localhost/commerce/admin/uploads/images/<?= $row['cart_proimg'] ?>" style="width: 60px; height:60px; object-fit:cover; border-radius:5px;"></td>
                    <td><?= htmlspecialchars($row['cart_proname']) ?></td>
                    <td><?= $row['cart_proprice'] ?> EGP</td>
                    <td><?= $row['cart_proquantaty'] ?></td>
                    <td><?= floatval($row['cart_proprice']) * intval($row['cart_proquantaty']) ?> EGP</td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="4"><strong>الإجمالي الكلي</strong></td>
                    <td><strong><?= $total_price ?> EGP</strong></td>
                </tr>
            </tbody>
        </table>

        <!-- هنا ممكن تضيفي فورم لإتمام الطلب، أو زر إرسال -->
        <div class="text-center mt-4">
            <form method="post" action="submit_order.php">
                <button type="submit" class="btn btn-primary btn-lg">تأكيد الطلب</button>
            </form>
        </div>

    <?php else: ?>
        <div class="alert alert-info text-center">السلة فارغة</div>
    <?php endif; ?>
</div>

<?php include "include/temp/Footer.php"; ?>