<?php 
$title="Home";
$nonavbar="";

include "init.php";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>كروسل تعريفي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .carousel-item {
            height: 500px;
            position: relative;
            background-size: cover;
            background-position: center;
        }

        .carousel-caption {
            background-color: rgba(0, 0, 0, 0.6); /* خلفية شفافة للنص */
            padding: 20px;
            border-radius: 10px;
            bottom: 30px;
        }

        .carousel-caption h5 {
            font-size: 24px;
            font-weight: bold;
            color: #fff;
        }

        @media (max-width: 768px) {
            .carousel-item {
                height: 300px;
            }
            .carousel-caption h5 {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

<div id="aboutCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">

    <div class="carousel-item active" style="background-image: url('http://localhost/commerce/admin/uploads/images/1ق.jpg');">
      <div class="carousel-caption d-none d-md-block">
        <h5>شركة سعودية متخصصة في خدمات الطباعة الاحترافية</h5>
      </div>
    </div>

    <div class="carousel-item" style="background-image: url('http://localhost/commerce/admin/uploads/images/1444 1ث.jpg');">
      <div class="carousel-caption d-none d-md-block">
        <h5>نقدم أحدث تقنيات الطباعة وأفضل الطابعات ومستلزماتها بجودة عالية وأسعار تنافسية</h5>
      </div>
    </div>

    <div class="carousel-item" style="background-image: url('http://localhost/commerce/admin/uploads/images/3ص.jpg');">
      <div class="carousel-caption d-none d-md-block">
        <h5>شركة LOONPRINT هي شركة سعودية رائدة في مجال خدمات الطباعة، نتميز بخبرة واسعة وتقنيات حديثة لتلبية جميع احتياجات عملائنا من الطباعة والتصميم</h5>
      </div>
    </div>

    <div class="carousel-item" style="background-image: url('http://localhost/commerce/admin/uploads/images/2ص.webp');">
      <div class="carousel-caption d-none d-md-block">
        <h5>جودة عالية - نستخدم أحدث التقنيات لضمان أفضل جودة طباعة</h5>
      </div>
    </div>

    <div class="carousel-item" style="background-image: url('http://localhost/commerce/admin/uploads/images/1ث.jpg');">
      <div class="carousel-caption d-none d-md-block">
        <h5>أسعار تنافسية - نقدم أفضل الأسعار في السوق مع ضمان الجودة</h5>
      </div>
    </div>

  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#aboutCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">السابق</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#aboutCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">التالي</span>
  </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// جلب آخر 6 منتجات
$stmt = $conn->prepare("SELECT * FROM prouducts ORDER BY pro_id DESC LIMIT 6");
$stmt->execute();
$latestProducts = $stmt->fetchAll();
?>
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">أحدث المنتجات</h2>

        <div id="latestProductsCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">

                <?php
                // تقسيم المنتجات إلى شرائح (3 منتجات في كل شريحة)
                $chunks = array_chunk($latestProducts, 3);
                foreach ($chunks as $index => $chunk) {
                ?>
                    <div class="carousel-item <?php if ($index == 0) echo 'active'; ?>">
                        <div class="row justify-content-center">
                            <?php foreach ($chunk as $product) { ?>
                                <div class="col-md-4 mb-4">
                                    <a href="prodetails.php?proid=<?php echo $product['pro_id']; ?>" style="text-decoration: none; color: inherit;">
                                        <div class="card h-100">
                                            <img src="http://localhost/commerce/admin/uploads/images/<?php echo $product['pro_img']; ?>" class="card-img-top" alt="<?php echo $product['pro_name']; ?>" style="height: 250px; object-fit: cover;" />
                                            <div class="card-body text-center">
                                                <h5 class="card-title"><?php echo $product['pro_name']; ?></h5>
                                                <p class="card-text text-muted"><?php echo $product['pro_price']; ?> ريال</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>

            </div>

            <!-- الأسهم -->
            <button class="carousel-control-prev" type="button" data-bs-target="#latestProductsCarousel" data-bs-slide="prev"  style="filter: invert(0);">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">السابق</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#latestProductsCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">التالي</span>
            </button>
        </div>
    </div>
</section>



<section class="py-5" id="ourproducts">
<div class="container px-4 px-lg-5 mt-5">
       <h2 class="text-center mb-4"> المنتجات</h2>
    <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
      <?php 
      $stmt=$conn->prepare(" SELECT * FROM prouducts ORDER BY pro_id DESC LIMIT 15");
      $stmt->execute();
      $rows= $stmt->fetchAll();
      
      foreach( $rows as  $row){?>
    <div class="col-lg-3 col-md-6 mb-5">
            <div class="card h-100">
              <a href="prodetails.php?proid=<?php echo $row['pro_id'] ?>" style="text-decoration: none;">
                <!-- Sale badge-->
                <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem"><?php echo $row['pro_unv']?></div>
                <!-- Product image-->
                <img class="card-img-top" src="http://localhost/commerce/admin/uploads/images/<?php echo $row['pro_img']; ?>" alt="..." />
                
                <!-- Sale badge-->
                <div class="badge bg-dark text-white position-absolute" style="bottom: 0.5rem; right: 0.5rem"> 
            <a href="section.php?depname=<?php echo $row['pro_section'] ?>" class="text-light"><?php echo $row['pro_section']?></a></div>
               <!-- Product details-->
                <div class="card-body p-4">
                    <div class="text-center">
                        <!-- Product name-->
                        <h5 class="fw-bolder"><?php echo $row['pro_name']?></h5>
                        <!-- Product price-->
                        <p class="text-muted"><?php echo $row['pro_desc']?></p>
                        <h5 class="text-muted "><?php echo $row['pro_price']?></h5>
                        <p class="text-muted "><?php echo $row['pro_unv'],' ',$row['pro_size']?></p>
                     </div>
                </div>
                </a>
               <!-- Product actions-->
               <form action="prodetails.php?proid=<?php echo $row['pro_id'] ?>" method="POST">
                <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                    <div class="text-center">
              <button class="btn btn-outline-dark mt-auto" type="submit">Add to cart</button>
              <input class="text-muted text-decoration-line-through" type="hidden" name="h_id" value="<?php echo $row['pro_id']?>">
              <input class="text-muted text-decoration-line-through" type="hidden" name="h_img"  value="<?php echo $row['pro_img']?>">
              <input class="text-muted text-decoration-line-through" type="hidden" name="h_name" value="<?php echo $row['pro_name']?>">
              <input class="text-muted text-decoration-line-through" type="hidden" name="h_price" value="<?php echo $row['pro_price']?>">
              <input class="text-muted text-decoration-line-through" type="hidden" name="h_size" value="<?php echo $row['pro_size']?>">
              <input class="text-muted text-decoration-line-through" type="hidden" name="h_section" value="<?php echo $row['pro_section']?>">
                </div></div>
                </form>
            </div>
        </div>
       
 <?php } ?>
    </div>
</div>
</section>


<?php 
include "include/temp/Footer.php";

?>
