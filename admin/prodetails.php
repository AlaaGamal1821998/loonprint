<?php 
$title = "Details";
$nonavbar = "";
include "init.php";

// جلب بيانات المنتج
@$proid = $_GET['proid'];
if (isset($_GET['proid'])) {
  $stmt = $conn->prepare("SELECT * FROM prouducts WHERE pro_id = ?");
  $stmt->execute([$proid]);
  $result = $stmt->fetch();
}
?>

<!-- كود JavaScript للتحكم في كمية المنتج -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const decreaseBtn = document.getElementById('decrease');
    const increaseBtn = document.getElementById('increase');
    const quantityInput = document.getElementById('quantity');

    decreaseBtn.addEventListener('click', function () {
      let currentValue = parseInt(quantityInput.value);
      if (currentValue > 1) {
        quantityInput.value = currentValue - 1;
      }
    });

    increaseBtn.addEventListener('click', function () {
      let currentValue = parseInt(quantityInput.value);
      if (currentValue < 9) {
        quantityInput.value = currentValue + 1;
      }
    });
  });
</script>

<!-- عرض تفاصيل المنتج -->
<div class="card mb-3 container">
  <div class="row g-0">
    <div class="col-md-4">
      <img class="img-fluid rounded-start" src="http://localhost/commerce/admin/uploads/images/<?php echo @$result['pro_img']; ?>" alt="..." />
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h4 class="card-title"><?php echo $result['pro_id'] ?></h4>
        <h4 class="card-title"><?php echo $result['pro_price'] ?></h4>
        <h5 class="card-title"><?php echo $result['pro_name'] ?></h5>
        <p class="card-text"><?php echo $result['pro_desc'] ?></p>
        <p class="card-text">
          <small class="text-body-secondary"><?php echo $result['pro_unv'] . ' ' . @$result['pro_size'] ?></small>
        </p>

        <!-- نموذج إضافة المنتج للسلة -->
        <form method="POST" action="cart.php?proid=<?php echo $result['pro_id'] ?>">
          <div class="quantity-container">
            <button type="button" class="quantity-btn" id="decrease">-</button>
            <input type="number" id="quantity" value="1" min="1" max="9" readonly name="quantity">
            <button type="button" class="quantity-btn" id="increase">+</button>
          </div>
          <div class="container pt-2">
            <button class="btn btn-outline-dark mt-auto" type="submit" name="addtocart">اضف للسلة</button>
          </div>

          <!-- بيانات المنتج كحقول مخفية -->
          <input type="hidden" name="h_id" value="<?php echo $result['pro_id'] ?>">
          <input type="hidden" name="h_img" value="<?php echo $result['pro_img'] ?>">
          <input type="hidden" name="h_name" value="<?php echo $result['pro_name'] ?>">
          <input type="hidden" name="h_price" value="<?php echo $result['pro_price'] ?>">
          <input type="hidden" name="h_size" value="<?php echo $result['pro_size'] ?>">
          <input type="hidden" name="h_section" value="<?php echo $result['pro_section'] ?>">
        </form>
      </div>
    </div>
  </div>
</div>

<!-- زر إضافة تعليق -->
<form class="mx-auto container" method="POST" action="comment.php?proid=<?php echo $result['pro_id'] ?>">
  <input class="btn btn-primary" value="addComment" type="submit" name="addcomment" style="background-color:#0190f0;">
</form>

<!-- عرض التعليقات -->
<div class="container">
  <?php
  $commentproid = $_GET['proid'];

  // جلب التعليقات مع الترتيب من الأحدث إلى الأقدم
  $stmt = $conn->prepare("SELECT * FROM comments WHERE comment_proid = ? ORDER BY comment_date DESC");
  $stmt->execute([$commentproid]);
  $rows = $stmt->fetchAll();
  ?>

  <div class="card card-body container">
    <h5 class="text-center">كل التعليقات على هذا المنتج</h5>

    <?php foreach ($rows as $row) { ?>
      <div class="col-12 m-1" style="border-style: none none solid none;">
        <h6><span style="color:#345678;">الايميل:</span> <?php echo $row['user_email'] ?></h6>
        <p><span style="color:#876543;">التعليق:</span> <?php echo $row['user_comment'] ?></p>
        <p><span style="color:#876543; float:right">تم التعليق منذ: <?php echo $row['comment_date'] ?></span></p>
      </div>
    <?php } ?>
  </div>
</div>

<?php include "include/temp/Footer.php"; ?>