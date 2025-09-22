<?php 

$title="Details";
$nonavbar="";

include "init.php";

$depname=$_GET['depname'];
$stmt=$conn->prepare(" SELECT * FROM prouducts WHERE pro_section='$depname' ");
    $stmt->execute();
    $rows= $stmt->fetchAll();
    $count=$stmt->rowCount();
    if($count>0){
        ?>
    <section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
          <?php 
        foreach( $rows as  $row){?>
        <div class="col-lg-3 col-md-6 mb-5">
                <div class="card h-100">
                    <a href="prodetails.php?proid=<?php echo $row['pro_id'] ?>" style="text-decoration: none;">
                    
                    <!-- Sale badge-->
                    <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem"><?php echo $row['pro_unv']?></div>
                    <!-- Product image-->
                    <img class="card-img-top" src="http://localhost/commerce/admin/uploads/images/<?php echo $row['pro_img']; ?>" alt="..." />
                    
                    <!-- Sale badge-->
                    <div class="badge bg-dark text-white position-absolute" style="bottom: 0.5rem; right: 0.5rem"><?php echo $row['pro_section']?></div>
                    <!-- Product details-->
                    <div class="card-body p-4">
                        <div class="text-center">
                            <!-- Product name-->
                            <h5 class="fw-bolder"><?php echo $row['pro_name']?></h5>
                            <!-- Product price-->
                            <p class="text-muted text-decoration-line-through"><?php echo $row['pro_desc']?></p>
                            <h5 class="text-muted text-decoration-line-through"><?php echo $row['pro_price']?></h5>
                            <p class="text-muted text-decoration-line-through"><?php echo $row['pro_unv'],' ',$row['pro_size']?></p>
                         </div>
                    </div>
                    </a>
                   <!-- Product actions-->
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="prodetails.php?proid=<?php echo $row['pro_id'] ?>">Add to cart</a></div>
                    </div>
                </div>
            </div>
           
     <?php } ?>
        </div>
    </div>
    </section>

<?php }else{
  echo '<div class="alert alert-danger text-center" role="alert">
    this section not found
   </div>';
}



    



















include "include/temp/Footer.php";

?>

