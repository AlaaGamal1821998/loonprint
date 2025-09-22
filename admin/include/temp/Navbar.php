
 <nav class="navbar navbar-expand-lg navbar-light bg-light" dir="rtl">
  <div class="container px-4 px-lg-5">
    <a class="navbar-brand" href="home.php">
      <img src="http://localhost/commerce/admin/uploads/images/logo/8bd80aad-5b78-488e-9fbf-95a088b6871d.jpg" alt="Logo" style="height: 90px;">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <!-- الروابط -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
        <li class="nav-item"><a class="nav-link active" href="home.php">الرئيسية</a></li>
        <li class="nav-item"><a class="nav-link" href="home.php#aboutCarousel">عنا</a></li>
        <li class="nav-item"><a class="nav-link" href="track_orderbyemail.php" style="color:#cf4e00;">تابع طلبك</a></li>
        <li class="nav-item"><a class="nav-link" href="home.php#ourproducts">منتجاتنا</a></li>
        <li class="nav-item"><a class="nav-link" href="home.php#contact">اتصل بنا</a></li>
      </ul>

      <!-- أدوات الجانب الأيمن (السلة + البحث + تسجيل الدخول) -->
      <div class="d-flex align-items-center gap-3">
        <?php
        $cart_count = 0;
        $stmt = $conn->prepare("SELECT SUM(cart_proquantaty) AS total FROM cart");
        $stmt->execute();
        $result = $stmt->fetch();
        if ($result && $result['total']) {
            $cart_count = $result['total'];
        }
        ?>
        <!-- السلة -->
        <form method="POST" action="cart.php">
          <button class="btn btn-outline-dark" type="submit" name="showcart">
            <i class="bi-cart-fill me-1"></i> السلة
          
          </button>
        </form>

        <!-- البحث -->
        <form class="d-flex" role="search" action="search.php" method="get">
          <input class="form-control me-2" type="search" placeholder="Search" name="search">
          <button class="btn btn-light" type="submit" name="btnsearch">بحث</button>
        </form>

        <!-- تسجيل دخول -->
        <a href="login.php" class="btn btn-secondary d-flex align-items-center">
          <i class="bi bi-box-arrow-in-right me-1"></i> تسجيل دخول
        </a>
      </div>
    </div>
  </div>
</nav>
        
       <!-- شريط الأقسام تحت النافبار -->
<div class=" shadow-sm py-2" style="margin-top: -1px;">
  <div class="container">
    <ul class="nav justify-content-center flex-wrap" dir="rtl">
      <?php  
      $stmt = $conn->prepare("SELECT * FROM department ORDER BY dep_id DESC");
      $stmt->execute();
      $rows = $stmt->fetchAll();

      foreach ($rows as $row) {
        echo '
        <li class="nav-item">
          <a class="nav-link text-dark px-3 fw-bold" href="section.php?depname=' . htmlspecialchars($row['dep_name']) . '">
            ' . htmlspecialchars($row['dep_name']) . '
          </a>
        </li>';
      }
      ?>
    </ul>
  </div>
</div>
<style>
.nav .nav-link {
  transition: 0.3s ease-in-out;
  border-radius: 5px;
}
.nav .nav-link:hover {
  background-color: #f2f2f2;
  color: #cf4e00 !important;
}
</style>


