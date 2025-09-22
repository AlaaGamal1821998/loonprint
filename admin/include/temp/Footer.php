<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_contact'])) {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);

    // تحقق من المدخلات
    if (!empty($name) && !empty($email) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // الاتصال بقاعدة البيانات
        

        // إدخال البيانات
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);

        echo "<div class='alert alert-success text-center mt-3'>✅ تم إرسال رسالتك بنجاح، سنرد عليك قريبًا.</div>";
    } else {
        echo "<div class='alert alert-danger text-center mt-3'>❌ يرجى ملء جميع الحقول بشكل صحيح.</div>";
    }
}
?>


<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
.social-links {
  gap: 20px;
  padding: 10px 0;
}

.social-links a {
  font-size: 28px;
  color: #555;
  transition: color 0.3s, transform 0.3s;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background-color: #f0f0f0;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.social-links a:hover {
  color: white;
  transform: scale(1.1);
}

.social-links a.facebook:hover {
  background-color: #3b5998;
}

.social-links a.whatsapp:hover {
  background-color: #25d366;
}
</style>

<!-- Footer -->
<footer class="py-5 bg-dark text-white" id="contact">
  <div class="container">
    <div class="row">

      <!-- روابط سريعة -->
      <div class="col-md-3 mb-4">
        <h5>روابط سريعة</h5>
        <ul class="list-unstyled">
          <li><a href="home.php" class="text-white text-decoration-none">الرئيسية</a></li>
          <li><a href="#ourproducts" class="text-white text-decoration-none">منتجاتنا</a></li>
          <li><a href="track_orderbyemail.php" class="text-white text-decoration-none">تتبع الطلب</a></li>
        </ul>
      </div>

      <!-- اتصل بنا -->
      <div class="col-md-3 mb-4">
        <h5>اتصل بنا</h5>
        <ul class="list-unstyled">
          <li><i class="bi bi-telephone-fill me-2"></i> 0501234567</li>
          <li><i class="bi bi-whatsapp me-2"></i> <a href="https://wa.me/966501234567" class="text-white text-decoration-none">واتساب</a></li>
          <li><i class="bi bi-facebook me-2"></i> <a href="https://facebook.com/loonprint" class="text-white text-decoration-none">فيسبوك</a></li>
        </ul>
      </div>

      

      <!-- أيقونات التواصل الاجتماعي -->
      <div class="col-md-3 mb-4 text-center">
        <h5>تابعنا على</h5>
        <div class="social-links d-flex justify-content-center mt-3">
          <a href="https://facebook.com/loonprint" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="https://wa.me/966501234567" class="whatsapp"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>

    </div>
  </div>
</footer>