<?php
session_start();
include "init.php";
$session_id = session_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_email = trim($_POST['email']);
    $user_phone = trim($_POST['phone']);
    $user_address = trim($_POST['address']);

    $errors = [];

    if (empty($user_email)) {
        $errors['email'] = "يرجى إدخال البريد الإلكتروني.";
    } elseif (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "صيغة البريد الإلكتروني غير صحيحة.";
    }

    if (empty($user_phone)) {
        $errors['phone'] = "يرجى إدخال رقم الهاتف.";
    }

    if (empty($user_address)) {
        $errors['address'] = "يرجى إدخال العنوان.";
    }

    // صفحة HTML تبدأ هنا
    ?>
    <!DOCTYPE html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>تأكيد الطلب</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background-color: #f8f9fa;
            }
            .card-centered {
                max-width: 600px;
                margin: 50px auto;
                padding: 20px;
            }
        </style>
    </head>
    <body dir="rtl">
        <div class="container">
            <div class="card card-centered shadow">
                <div class="card-body text-center">
                    <?php
                    // عرض الأخطاء
                    if (!empty($errors)) {
                        echo "<h4 class='text-danger mb-4'>حدثت بعض الأخطاء:</h4>";
                        foreach ($errors as $error_message) {
                            echo "<div class='alert alert-danger'>$error_message</div>";
                        }
                        echo "<a href='cart.php' class='btn btn-secondary mt-3'>العودة إلى السلة</a>";
                        exit;
                    }

                    // فحص السلة
                    $stmt = $conn->prepare("SELECT * FROM cart WHERE cart_session_id = ?");
                    $stmt->execute([$session_id]);
                    $cart_items = $stmt->fetchAll();

                    if (empty($cart_items)) {
                        echo "<div class='alert alert-danger'>السلة فارغة، لا يمكن إتمام الطلب.</div>";
                        echo "<a href='home.php' class='btn btn-secondary mt-3'>العودة للرئيسية</a>";
                        exit;
                    }

                    // حساب الإجمالي
                    $total_price = 0;
                    foreach ($cart_items as $item) {
                        $total_price += floatval($item['cart_proprice']) * intval($item['cart_proquantaty']);
                    }

                    try {
                        $conn->beginTransaction();

                        $insertOrder = $conn->prepare("INSERT INTO orders (user_email, user_phone, user_address, total_price, status) VALUES (?, ?, ?, ?, ?)");
                        $insertOrder->execute([$user_email, $user_phone, $user_address, $total_price, 'قيد المعالجة']);
                        $order_id = $conn->lastInsertId();

                        $insertItem = $conn->prepare("INSERT INTO order_items (id, product_name, product_price, quantity) VALUES (?, ?, ?, ?)");
                        foreach ($cart_items as $item) {
                            $insertItem->execute([
                                $order_id,
                                $item['cart_proname'],
                                $item['cart_proprice'],
                                $item['cart_proquantaty']
                            ]);
                        }

                        $deleteStmt = $conn->prepare("DELETE FROM cart WHERE cart_session_id = ?");
                        $deleteStmt->execute([$session_id]);
                        $conn->commit();

                        echo "<h4 class='text-success'>تم تأكيد الطلب بنجاح!</h4>";
                        echo "<p class='mt-3'>رقم الطلب: <strong>$order_id</strong></p>";
                        echo "<a href='track_orderbyemail.php' class='btn btn-primary mt-3'>تابع طلبك</a> ";
                        echo "<a href='home.php' class='btn btn-outline-primary mt-3'>العودة للرئيسية</a>";

                    } catch (PDOException $e) {
                        $conn->rollBack();
                        echo "<div class='alert alert-danger'>حدث خطأ أثناء تأكيد الطلب: " . $e->getMessage() . "</div>";
                        echo "<a href='cart.php' class='btn btn-secondary mt-3'>العودة إلى السلة</a>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php

} else {
    header("Location: cart.php");
    exit();
}
?>