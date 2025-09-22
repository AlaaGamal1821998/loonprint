<?php
session_start();
include "init.php"; // اتصال القاعدة

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // جلب بيانات الأدمن من قاعدة البيانات
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        // تسجيل الدخول ناجح
        $_SESSION['is_admin'] = true;
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "اسم المستخدم أو كلمة السر غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>تسجيل دخول</title>
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(to right, #ece9e6, #ffffff);
            margin: 0;
            padding: 0;
        }

        .login-container {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .login-container img {
            height: 90px;
            margin-bottom: 20px;
        }

        h2 {
            margin-bottom: 25px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            box-sizing: border-box;
        }

        input:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            padding: 12px;
            width: 100%;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #0056b3;
        }

        .error {
            color: red;
            margin-top: 10px;
            font-size: 15px;
        }
    </style>
    <!-- يمكن إضافة خط من جوجل فونت لجعل الخط أجمل -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo&display=swap" rel="stylesheet">
</head>
<body>
<div class="login-container">
    <a href="home.php">
    <img src="http://localhost/commerce/admin/uploads/images/logo/8bd80aad-5b78-488e-9fbf-95a088b6871d.jpg" alt="Logo">
    </a>
    <h2>تسجيل دخول</h2>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="اسم المستخدم" required autofocus />
        <input type="password" name="password" placeholder="كلمة السر" required />
        <button type="submit">تسجيل الدخول</button>
    </form>
    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
</div>
</body>
</html>