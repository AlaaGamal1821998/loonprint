<?php
$nonavbar="";
include "init.php";



$orders = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "يرجى إدخال بريد إلكتروني صحيح.";
    } elseif (empty($phone)) {
        $error = "يرجى إدخال رقم الهاتف.";
    } else {
        // جلب الطلبات حسب الإيميل ورقم الهاتف
        $stmt = $conn->prepare("SELECT * FROM orders WHERE user_email = ? AND user_phone = ? ORDER BY created_at DESC");
        $stmt->execute([$email, $phone]);
        $orders = $stmt->fetchAll();

        if (empty($orders)) {
            $error = "لا يوجد طلبات مرتبطة بهذا البريد الإلكتروني ورقم الهاتف.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>متابعة الطلبات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <style>
        body {
            min-height: 100vh;
            background-color: #f8f9fa;
            text-align: center;
        }
        .form-container {
            max-width: 500px;
            margin: 50px auto;
        }
        table th, table td {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2 class="mb-4">متابعة الطلبات</h2>

    <form method="POST" action="">
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="أدخل بريدك الإلكتروني" required>
        </div>
        <div class="mb-3">
            <input type="text" name="phone" class="form-control" placeholder="أدخل رقم هاتفك" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">عرض الطلبات</button>
    </form>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger mt-3"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
</div>

<?php if (!empty($orders)): ?>
    <div class="container mt-5">
        <h4 class="mb-3">قائمة الطلبات:</h4>
       <table class="table table-bordered shadow">
    <thead class="table-dark">
        <tr>
            <th>رقم الطلب</th>
            <th>الإجمالي</th>
            <th>الحالة</th>
            <th>تاريخ الطلب</th>
            <th>تفاصيل</th> <!-- عمود جديد -->
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
        <tr>
            <td><?= $order['id'] ?></td>
            <td><?= $order['total_price'] ?> ريال</td>
            <td><?= htmlspecialchars($order['status']) ?></td>
            <td><?= $order['created_at'] ?></td>
            <td>
                <a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary">عرض التفاصيل</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
    </div>
<?php endif; ?>

</body>
</html>