<?php
session_start();
// تحقق من صلاحيات الأدمن
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}
include "init.php";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>لوحة تحكم الأدمن</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .navbar-brand img {
      height: 60px;
    }
    .nav-link {
      font-weight: 500;
    }
    .nav-link:hover {
      color: #0d6efd !important;
    }
    .nav-link.active {
      background-color: #0d6efd;
      color: white !important;
      border-radius: 5px;
    }
    .content {
      padding: 40px 20px;
    }
  </style>
</head>
<body>

<!-- نافبار علوي -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm" dir="rtl">
  <div class="container-fluid px-4">

    <!-- اللوجو -->
    <a class="navbar-brand" href="home.php">
      <img src="http://localhost/commerce/admin/uploads/images/logo/8bd80aad-5b78-488e-9fbf-95a088b6871d.jpg" alt="Logo">
    </a>

    <!-- زر إظهار/إخفاء عند تصغير الشاشة -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar"
      aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- عناصر القائمة -->
    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        

        <li class="nav-item">
          <a class="nav-link" href="add_admin.php"><i class="bi bi-person-plus-fill me-1"></i>إضافة أدمن جديد</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="department.php"><i class="bi bi-columns-gap me-1"></i>الأقسام</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="product.php"><i class="bi bi-bag-fill me-1"></i>المنتجات</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="admin_orders.php"><i class="bi bi-card-list me-1"></i>الطلبات</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="commentadmin.php"><i class="bi bi-chat-left-text-fill me-1"></i>التعليقات</a>
        </li>

      </ul>

      <!-- تسجيل الخروج -->
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i>تسجيل خروج</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- محتوى الصفحة -->
<div class="container text-center content">
  <h1 class="mb-4">مرحبًا بك في لوحة تحكم الأدمن</h1>
  <p class="lead">استخدم القائمة أعلاه للتنقل بين أقسام الإدارة.</p>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>