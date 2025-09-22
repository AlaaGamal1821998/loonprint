<?php
session_start();
// تحقق من صلاحيات الأدمن
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
include 'init.php';

// معالجة البيانات عند إرسال الفورم
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $password_confirm = trim($_POST['password_confirm']);

    // تحقق من صحة البيانات
    if (empty($username) || empty($password) || empty($password_confirm)) {
        $message = "يرجى ملء جميع الحقول.";
    } elseif ($password !== $password_confirm) {
        $message = "كلمتا المرور غير متطابقتين.";
    } else {
        // تشفير كلمة المرور
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // تأكد من عدم تكرار اسم المستخدم
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->rowCount() > 0) {
            $message = "اسم المستخدم موجود بالفعل.";
        } else {
            // إدخال الأدمن الجديد في قاعدة البيانات
            $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
            if ($stmt->execute([$username, $hashed_password])) {
                $message = "تم إنشاء الأدمن الجديد بنجاح.";
            } else {
                $message = "حدث خطأ أثناء إضافة الأدمن.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إنشاء أدمن جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="container py-5">

<h2 class="mb-4 text-center"><a href="dashboard.php" class="btn btn-sm btn-outline-secondary me-2" title="رجوع للوحة التحكم">
    <i class="bi bi-arrow-right"></i>
  </a>إنشاء أدمن جديد</h2>

<?php if ($message): ?>
    <div class="alert alert-info text-center"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST" class="mx-auto" style="max-width: 400px;">
    <div class="mb-3">
        <label for="username" class="form-label">اسم المستخدم</label>
        <input type="text" id="username" name="username" class="form-control" required autofocus>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">كلمة المرور</label>
        <input type="password" id="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label for="password_confirm" class="form-label">تأكيد كلمة المرور</label>
        <input type="password" id="password_confirm" name="password_confirm" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">إنشاء الأدمن</button>
</form>

</body>
</html>