<?php
session_start();
// تحقق من صلاحيات الأدمن
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
include "init.php";
$search_email = $_GET['email'] ?? '';
$search_order_id = $_GET['order_id'] ?? '';

// فلترة النتائج حسب البحث
$where = [];
$params = [];

if (!empty($search_email)) {
    $where[] = "user_email LIKE ?";
    $params[] = "%$search_email%";
}

if (!empty($search_order_id)) {
    $where[] = "id = ?";
    $params[] = $search_order_id;
}

$whereClause = $where ? "WHERE " . implode(" AND ", $where) : "";

// حذف الطلب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order_id'])) {
    $order_id = intval($_POST['delete_order_id']);

    // حذف العناصر من order_items
    $deleteItems = $conn->prepare("DELETE FROM order_items WHERE id = ?");
    $deleteItems->execute([$order_id]);

    // حذف الطلب من orders
    $deleteOrder = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $deleteOrder->execute([$order_id]);

    header("Location: admin_orders.php");
    exit;
}

// تحديث الحالة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['new_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = trim($_POST['new_status']);
    $update = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $update->execute([$new_status, $order_id]);
     header("Location: admin_orders.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM orders $whereClause ORDER BY created_at DESC");
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم الطلبات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
</head>
<body class="container mt-5">

<h2 class="mb-4 text-center">
  <a href="dashboard.php" class="btn btn-sm btn-outline-secondary me-2" title="رجوع للوحة التحكم">
    <i class="bi bi-arrow-right"></i>
  </a>
  لوحة تحكم الأدمن
</h2>

<!-- نموذج البحث -->
<form method="GET" class="row mb-4">
    <div class="col-md-4">
        <input type="text" name="email" class="form-control" placeholder="بحث بالبريد الإلكتروني" value="<?= htmlspecialchars($search_email) ?>">
    </div>
    <div class="col-md-4">
        <input type="number" name="order_id" class="form-control" placeholder="بحث برقم الطلب" value="<?= htmlspecialchars($search_order_id) ?>">
    </div>
    <div class="col-md-4">
        <button type="submit" class="btn btn-primary">بحث</button>
        <a href="admin_orders.php" class="btn btn-secondary">عرض الكل</a>
    </div>
</form>

<?php foreach ($orders as $order): ?>
    <div class="card mb-4">
        <div class="card-header bg-light d-flex justify-content-between">
            <strong>طلب رقم: <?= $order['id'] ?></strong>
            <small><?= $order['created_at'] ?></small>
        </div>
        <div class="card-body">
            <p><strong>الإيميل:</strong> <?= htmlspecialchars($order['user_email']) ?></p>
            <p><strong>الهاتف:</strong> <?= htmlspecialchars($order['user_phone']) ?></p>
            <p><strong>العنوان:</strong> <?= htmlspecialchars($order['user_address']) ?></p>
            <p><strong>الإجمالي:</strong> <?= $order['total_price'] ?> ريال</p>

            <!-- تحديث الحالة -->
            <form method="POST" class="d-flex align-items-center gap-2 flex-wrap">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <select name="new_status" class="form-select w-auto">
                    <option <?= $order['status'] == 'قيد المعالجة' ? 'selected' : '' ?>>قيد المعالجة</option>
                    <option <?= $order['status'] == 'جاري التوصيل' ? 'selected' : '' ?>>جاري التوصيل</option>
                    <option <?= $order['status'] == 'تم التوصيل' ? 'selected' : '' ?>>تم التوصيل</option>
                    <option <?= $order['status'] == 'تم الإلغاء' ? 'selected' : '' ?>>تم الإلغاء</option>
                </select>
                <button type="submit" class="btn btn-success btn-sm">تحديث الحالة</button>
                <a href="print_invoice.php?order_id=<?= $order['id'] ?>" class="btn btn-outline-primary btn-sm" target="_blank">🖨 طباعة فاتورة</a>
            </form>

            <!-- زر حذف الطلب إذا الحالة تم التوصيل أو تم الإلغاء -->
            <?php if ($order['status'] == 'تم التوصيل' || $order['status'] == 'تم الإلغاء'): ?>
                <form method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الطلب؟');" class="mt-2">
                    <input type="hidden" name="delete_order_id" value="<?= $order['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">🗑 حذف الطلب</button>
                </form>
            <?php endif; ?>

            <!-- المنتجات -->
            <h6 class="mt-4">المنتجات:</h6>
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>اسم المنتج</th>
                        <th>السعر</th>
                        <th>الكمية</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $itemsStmt = $conn->prepare("SELECT * FROM order_items WHERE id = ?");
                    $itemsStmt->execute([$order['id']]);
                    $items = $itemsStmt->fetchAll();
                    foreach ($items as $item):
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= $item['product_price'] ?> ريال</td>
                            <td><?= $item['quantity'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endforeach; ?>

</body>
</html>