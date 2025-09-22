<?php 
session_start(); // إذا مش موجود
$session_id = session_id(); // معرف الجلسة الفريد لكل زائر
$title = "Cart Page";
$nonavbar = "";
include "init.php"; // تأكدي إن فيه اتصال بقاعدة البيانات هنا

// ✅ 1. إضافة منتج للسلة
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['addtocart'])) {
    $cart_name     = $_POST['h_name'];
    $cart_price    = $_POST['h_price'];
    $cart_img      = $_POST['h_img'];
    $cart_quantity = $_POST['quantity'];

    // التحقق إذا المنتج مضاف قبل كده
    $stmt = $conn->prepare("SELECT * FROM cart WHERE cart_proname = ? AND cart_session_id = ?");
   $stmt->execute([$cart_name, $session_id]);
    $count = $stmt->rowCount();

if ($count > 0) {
    echo '<div class="alert alert-danger text-center">هذا المنتج مضاف من قبل</div>';
} else {
    $stmt = $conn->prepare("INSERT INTO cart(cart_proname, cart_proprice, cart_proquantaty, cart_proimg, cart_session_id)
                            VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$cart_name, $cart_price, $cart_quantity, $cart_img, $session_id]);

    echo '<div class="alert alert-success text-center">تمت اضافة المنتج بنجاح</div>';
}
}

// ✅ 2. حذف منتج من السلة (مع إعادة التوجيه فورًا)
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['cartid'])) {
    $cart_id = intval($_GET['cartid']);

    $stmt = $conn->prepare("SELECT * FROM cart WHERE cart_id = ?");
    $stmt->execute([$cart_id]);

    if ($stmt->rowCount() > 0) {
        $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ?");
        $stmt->execute([$cart_id]);
    }

    // ✅ رجوع مباشر للصفحة بدون تأخير
    header("Location: cart.php");
    exit();
}

// ✅ 3. عرض المنتجات في السلة
$stmt = $conn->prepare("SELECT * FROM cart WHERE cart_session_id = ? ORDER BY cart_id DESC");
$stmt->execute([$session_id]);
$rows = $stmt->fetchAll();
?>

<!-- ✅ عرض السلة -->
<div class="container mt-4" dir="rtl">
    <h3 class="text-center mb-4">🛒 سلة التسوق</h3>
    <?php if (!empty($rows)): ?>
    <table class="table table-bordered table-striped text-center">
        <thead>
            <tr>
                <th>رقم الطلب</th>
                <th>صورة المنتج</th>
                <th>اسم المنتج</th>
                <th>السعر(ريال)</th>
                <th>الكمية</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($rows as $row): ?>
            <tr>
                <td><?= $row['cart_id'] ?></td>
                <td><img src="http://localhost/commerce/admin/uploads/images/<?= $row['cart_proimg'] ?>" class="img" /></td>
                <td><?= htmlspecialchars($row['cart_proname']) ?></td>
                <td><?= $row['cart_proprice'] ?></td>
                <td><?= $row['cart_proquantaty'] ?></td>
                <td>
                    <a href="cart.php?action=delete&cartid=<?= $row['cart_id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
        <?php endforeach; 
        

$total_price = 0;
foreach($rows as $row) {
    $total_price += floatval($row['cart_proprice']) * intval($row['cart_proquantaty']);
}
?>
<tr>
    <td colspan="3"><strong>الإجمالي الكلي</strong></td>
    <td colspan="3"><strong><?= $total_price ?> SAR</strong></td>
</tr>
?>
<tr>
    <td colspan="3"><strong>الإجمالي الكلي</strong></td>
    <td colspan="3"><strong><?= $total_price ?> SAR</strong></td>
</tr>
        </tbody>
    </table>
    <?php else: ?>
        <div class="alert alert-info text-center">🛒 السلة فارغة</div>
    <?php endif; ?>
</div>
<form method="POST" action="submit_order.php" class="d-flex flex-column align-items-center gap-3" style="max-width: 400px; margin: auto;">
    <input type="email" name="email" placeholder="البريد الإلكتروني" required class="form-control" />
    <input type="tel" name="phone" placeholder="رقم الهاتف" required class="form-control" />
    <textarea name="address" placeholder="العنوان" required class="form-control" rows="3"></textarea>
    <button type="submit" class="btn btn-success w-100">تأكيد الطلب</button>
</form>
<!-- ✅ CSS للصورة -->
<style>
.img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 5px;
}
</style>

<?php include "include/temp/Footer.php"; ?>